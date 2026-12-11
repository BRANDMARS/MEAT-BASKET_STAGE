<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\orderslist;
use App\Models\products;
use App\Models\Store;
use App\Models\User;
use App\Services\WalkInOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Manager → walk-in (in-store) orders and this store's order list.
 * Routes are inside the auth + user-access:manager group. Every query is limited to the
 * store the signed-in manager is assigned to (users.store_id), so a manager never sees
 * or changes another store's orders.
 */
class StoreOrderController extends Controller
{
    /** The signed-in manager's store; a friendly page if none is assigned */
    private function managerStore(): Store
    {
        $store = Auth::user()->store_id ? Store::find(Auth::user()->store_id) : null;
        if (!$store || !$store->is_active) {
            abort(response()->view('manager.store-orders.no-store', [], 403));
        }
        return $store;
    }

    /** An order of this manager's store, or 404 */
    private function storeOrder(Store $store, $id): orders
    {
        return orders::where('id', $id)->where('store_id', $store->id)->firstOrFail();
    }

    public function index(Request $request)
    {
        $store  = $this->managerStore();
        $q      = trim((string) $request->query('q', ''));
        $source = in_array($request->query('source'), ['online', 'store'], true) ? $request->query('source') : 'all';
        $orderNo = ltrim(preg_replace('/^#?MBI/i', '', $q), '#');   // "MBI135", "#135" or "135"

        $orders = orders::where('store_id', $store->id)
            ->when($source !== 'all', fn ($w) => $w->where('order_source', $source))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('coupon_code', 'like', "%{$q}%")
                ->when(ctype_digit($orderNo), fn ($y) => $y->orWhere('id', (int) $orderNo))))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('manager.store-orders.index', compact('store', 'orders', 'q', 'source'));
    }

    public function create()
    {
        $store = $this->managerStore();

        $products = products::where('status', 1)->orderBy('name')->get(['id', 'name', 'price', 'disprice', 'weight'])
            ->map(fn ($p) => [
                'id' => $p->id, 'name' => $p->name, 'unit' => $p->weight ?: '',
                'price' => round(WalkInOrderService::unitPrice($p), 2),
            ])->values();

        return view('manager.store-orders.create', compact('store', 'products'));
    }

    public function store(Request $request, WalkInOrderService $service)
    {
        $store = $this->managerStore();

        $data = $request->validate([
            'customer_name'      => 'required|string|max:191',
            'customer_phone'     => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{7,30}$/'],
            'customer_email'     => 'nullable|email|max:191',
            'items'              => 'required|array|min:1|max:100',
            'items.*.product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('status', 1)],
            'items.*.quantity'   => ['required', 'numeric', 'min:0.01', 'max:999', 'regex:/^\d+(\.\d{1,2})?$/'],
            'coupon_code'        => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-_\/#. ]+$/'],
            'discount_type'      => ['required', Rule::in(['amount', 'percent'])],
            'discount_value'     => 'nullable|numeric|min:0|max:100000' . ($request->input('discount_type') === 'percent' ? '|max:100' : ''),
            'status'             => ['required', Rule::in(['completed', 'pending'])],
            'note'               => 'nullable|string|max:1000',
        ], [
            'customer_name.required'  => 'Enter the customer\'s name.',
            'customer_phone.required' => 'Enter the customer\'s phone number.',
            'customer_phone.regex'    => 'Enter a valid phone number.',
            'items.required'          => 'Add at least one product.',
            'items.*.quantity.regex'  => 'Quantity can have at most 2 decimals (e.g. 1.5).',
            'coupon_code.regex'       => 'Coupon number can contain letters, numbers, spaces and - _ / # .',
            'discount_value.max'      => 'A percentage discount can be at most 100%.',
        ]);

        $result = $service->create(Auth::user(), $store, $data);
        $order  = $result['order'];

        if ($request->expectsJson()) {
            return response()->json([
                'order_id'         => $order->id,
                'order_number'     => 'MBI' . $order->id,
                'customer_id'      => $result['customer']->id,
                'customer_created' => $result['customer_created'],
                'amount'           => (float) $order->amount,
                'coupon_code'      => $order->coupon_code,
                'receipt_url'      => route('manager.store-orders.show', $order->id),
            ], 201);
        }

        $msg = 'Order #MBI' . $order->id . ' saved.'
            . ($result['customer_created'] ? ' New customer account created for ' . $result['customer']->name . '.' : '');

        return redirect()->route('manager.store-orders.show', $order->id)->with('success', $msg);
    }

    /** Order details + printable receipt */
    public function show($id)
    {
        $store = $this->managerStore();
        $order = $this->storeOrder($store, $id);

        $items = orderslist::where('oid', (string) $order->id)->get();
        $productNames = products::whereIn('id', $items->pluck('pid'))->pluck('name', 'id');

        return view('manager.store-orders.show', compact('store', 'order', 'items', 'productNames'));
    }

    /** Pending → Order Ready → Completed (or Cancelled), for this store's orders only */
    public function updateStatus(Request $request, $id)
    {
        $store = $this->managerStore();
        $order = $this->storeOrder($store, $id);

        $data = $request->validate([
            'status'     => ['required', Rule::in(array_map('strval', array_keys(orders::STATUSES)))],
            'canclenote' => 'nullable|string|max:1000',
        ]);

        $status = (int) $data['status'];
        $order->status = $status;
        if ($status === 2) { $order->orderreadytime = date('Y-m-d H:i:s'); }
        if ($status === 3) { $order->complatedtime  = date('Y-m-d H:i:s'); }
        if ($status === 0) { $order->canclenote     = $data['canclenote'] ?? null; }
        $order->save();

        return back()->with('success', 'Order #MBI' . $order->id . ' is now ' . $order->status_label . '.');
    }

    /** JSON: is there a customer with this phone? Used by the walk-in form while typing. */
    public function lookupCustomer(Request $request)
    {
        $this->managerStore();
        $request->validate(['phone' => 'required|string|max:30']);

        $customer = WalkInOrderService::findCustomerByPhone($request->query('phone'));
        if (!$customer) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'    => true,
            'customer' => [
                'id'        => $customer->id,
                'name'      => $customer->name,
                'phone'     => $customer->phone,
                'has_email' => !empty($customer->email),
                'orders'    => orders::where('uid', (string) $customer->id)->count(),
                'since'     => $customer->created_at?->format('M Y'),
            ],
        ]);
    }
}
