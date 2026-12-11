<?php

namespace App\Http\Controllers;

use App\Models\orders;
use App\Models\orderslist;
use App\Models\products;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Cart → checkout (store + delivery address + time slot) → order confirmation.
 */
class CheckoutController extends Controller
{
    /** Time slots offered at checkout */
    public const SLOTS = ['11 AM - 12 PM', '12 PM - 2 PM', '2 PM - 6 PM', '6 PM - 9 PM'];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Totals for the current session cart */
    private function cartTotals(array $cart): array
    {
        $subtotal = 0; $prodid = []; $prodquan = 0;
        foreach ($cart as $details) {
            $subtotal += $details['price'] * $details['quantity'];
            $prodid[]  = $details['prodid'];
            $prodquan += $details['quantity'];
        }
        $shippingcharge = 0; $discount = 0; $tax = 0;
        return [
            'subtotal' => $subtotal, 'prodid' => $prodid, 'prodquan' => $prodquan,
            'shippingcharge' => $shippingcharge, 'discount' => $discount, 'tax' => $tax,
            'totalamount' => $shippingcharge + $discount + $tax + $subtotal,
        ];
    }

    /** Addresses this customer used on earlier orders (newest first, no duplicates) */
    private function savedAddresses(User $user)
    {
        return orders::where('uid', (string) $user->id)
            ->whereNotNull('address1')->where('address1', '!=', '')
            ->orderByDesc('id')->limit(30)
            ->get(['id', 'address1', 'address2', 'city', 'state', 'zip', 'phone'])
            ->unique(fn ($o) => strtolower(trim($o->address1 . '|' . $o->address2 . '|' . $o->zip)))
            ->take(4)->values();
    }

    public function index()
    {
        $cart = session()->get('cart');
        if (empty($cart)) {
            return redirect()->route('cart');
        }

        $user   = Auth::user();
        $stores = Store::active()->get();
        $saved  = $this->savedAddresses($user);

        return view('pages.checkout', array_merge($this->cartTotals($cart), [
            'user' => $user, 'cart' => $cart, 'stores' => $stores, 'savedAddresses' => $saved, 'slots' => self::SLOTS,
        ]));
    }

    public function checkoutsubmit(Request $request)
    {
        $cart = session()->get('cart');
        if (empty($cart)) {
            return redirect()->route('cart');
        }

        $data = $request->validate([
            'store_id' => ['required', 'integer', Rule::exists('stores', 'id')->where('is_active', 1)],
            'address1' => 'required|string|max:191',
            'address2' => 'nullable|string|max:191',
            'city'     => 'required|string|max:80',
            'state'    => 'required|string|max:40',
            'zip'      => ['required', 'regex:/^\d{5}(-\d{4})?$/'],
            'phone'    => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{7,30}$/'],
            'time'     => ['required', Rule::in(self::SLOTS)],
            'note'     => 'nullable|string|max:1000',
        ], [
            'store_id.required' => 'Please choose the store you want to order from.',
            'store_id.exists'   => 'That store is not available. Please choose another store.',
            'address1.required' => 'Please enter your street address.',
            'zip.regex'         => 'Please enter a 5-digit ZIP code.',
            'phone.regex'       => 'Please enter a valid phone number so the store can call you.',
            'time.required'     => 'Please pick a time slot.',
        ]);

        $user   = Auth::user();
        $store  = Store::findOrFail($data['store_id']);
        $totals = $this->cartTotals($cart);
        $now    = date('Y-m-d H:i:s');

        $order = DB::transaction(function () use ($data, $user, $store, $totals, $cart, $now, $request) {
            $order = new orders;
            $order->uid            = $user->id;
            $order->vid            = null;               // legacy column (manager account); stores now live in `stores`
            $order->store_id       = $store->id;
            $order->store_name     = $store->name;       // copy, so the order stays correct if the store is edited later
            $order->store_phone    = $store->phone;
            $order->store_address  = $store->full_address;
            $order->order_source   = orders::SOURCE_ONLINE;
            $order->name           = $user->name;
            $order->email          = $user->email;
            $order->phone          = $data['phone'];
            $order->address1       = $data['address1'];
            $order->address2       = $data['address2'] ?? null;
            $order->city           = $data['city'];
            $order->state          = $data['state'];
            $order->zip            = $data['zip'];
            $order->country        = 'US';
            $order->pids           = json_encode($totals['prodid']);
            $order->timing         = $data['time'];
            $order->orderpicdate   = $now;
            $order->subtotal       = $totals['subtotal'];
            $order->shippingcharge = $totals['shippingcharge'];
            $order->discount       = $totals['discount'];
            $order->tax            = $totals['tax'];
            $order->bookingtime    = $now;
            $order->note           = $data['note'] ?? null;
            $order->amount         = $totals['totalamount'];
            $order->save();

            foreach ($cart as $item) {
                $line = new orderslist;
                $line->uid         = $user->id;
                $line->vid         = $store->id;
                $line->oid         = $order->id;
                $line->pid         = $item['prodid'];
                $line->count       = $item['quantity'];
                $line->amount      = $item['price'];
                $line->totalamount = $item['price'] * $item['quantity'];
                $line->save();
            }

            // Remember phone / address for next time
            $updates = [];
            if (empty($user->phone)) {
                $updates['phone'] = $data['phone'];
            }
            if ($request->boolean('save_address')) {
                $updates['address'] = $order->delivery_address;
            }
            if ($updates) {
                $user->forceFill($updates)->save();
            }

            return $order;
        });

        session()->forget('cart');

        // Redirect (not render) so refreshing the confirmation page can't place the order twice
        return redirect()->route('order.confirmation', $order->id);
    }

    /** "Order placed" page. Only the customer who placed the order (or an admin) can see it. */
    public function confirmation(orders $order)
    {
        $user = Auth::user();
        if ((string) $order->uid !== (string) $user->id && $user->type !== 'admin') {
            abort(404);
        }

        $items = orderslist::where('oid', (string) $order->id)->get();
        $productNames = products::whereIn('id', $items->pluck('pid'))->pluck('name', 'id');

        // Store details saved on the order; fall back to the live store record for older orders
        $store = $order->store_id ? Store::find($order->store_id) : null;
        $storeInfo = [
            'name'    => $order->store_name ?: ($store->name ?? null),
            'phone'   => $order->store_phone ?: ($store->phone ?? null),
            'address' => $order->store_address ?: ($store->full_address ?? null),
            'hours'   => $store->hours ?? null,
        ];

        return view('pages.order-confirmation', compact('order', 'items', 'productNames', 'storeInfo'));
    }
}
