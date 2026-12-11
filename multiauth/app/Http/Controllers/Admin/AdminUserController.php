<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\orderslist;
use App\Models\products;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Admin → Users: list every account, see a user's orders, reset a user's password.
 * Routes are inside the auth + user-access:admin group.
 */
class AdminUserController extends Controller
{
    public const TYPES = ['all' => 'All', 'user' => 'Customers', 'manager' => 'Managers', 'admin' => 'Admins'];

    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q', ''));
        $type = array_key_exists($request->query('type'), self::TYPES) ? $request->query('type') : 'all';

        $users = User::query()->with('store')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->when($type !== 'all', fn ($w) => $w->where('type', array_search($type, ['user', 'admin', 'manager'], true)))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        // Order counts for this page of users in one query (orders.uid is stored as text)
        $orderCounts = orders::whereIn('uid', $users->pluck('id')->map(fn ($id) => (string) $id))
            ->selectRaw('uid, COUNT(*) as n, MAX(created_at) as last_at')
            ->groupBy('uid')->get()->keyBy('uid');

        return view('admin.users.index', [
            'users' => $users, 'orderCounts' => $orderCounts, 'q' => $q, 'type' => $type, 'types' => self::TYPES,
        ]);
    }

    public function show(User $user)
    {
        $orders = orders::where('uid', (string) $user->id)->orderByDesc('id')->get();
        $items  = orderslist::whereIn('oid', $orders->pluck('id')->map(fn ($id) => (string) $id))->get()->groupBy('oid');
        $productNames = products::whereIn('id', $items->flatten()->pluck('pid')->unique())->pluck('name', 'id');

        // Store orders this account created (store managers)
        $createdOrders = $user->type === 'manager'
            ? orders::where('created_by', $user->id)->orderByDesc('id')->limit(20)->get()
            : collect();

        return view('admin.users.show', [
            'user' => $user, 'orders' => $orders, 'items' => $items, 'productNames' => $productNames,
            'stores' => Store::orderBy('sort_order')->orderBy('id')->get(), 'createdOrders' => $createdOrders,
            'totalSpent' => $orders->sum(fn ($o) => (float) $o->amount),
        ]);
    }

    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->forceFill([
            'password'       => Hash::make($data['password']),   // bcrypt
            'remember_token' => Str::random(60),                 // signs out "remember me" on other devices
        ])->save();

        Log::info('Admin reset a user password', ['admin_id' => Auth::id(), 'user_id' => $user->id]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Password updated for ' . $user->name . '. Share the new password with them securely.');
    }

    /** Form: add a store manager account */
    public function createManager()
    {
        return view('admin.users.create-manager', ['stores' => Store::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function storeManager(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:191',
            'email'    => 'required|email|max:191|unique:users,email',
            'phone'    => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{7,30}$/'],
            'store_id' => ['required', 'integer', Rule::exists('stores', 'id')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], ['store_id.required' => 'Choose the store this manager works at.']);

        $user = new User;
        $user->forceFill([
            'name'          => $data['name'],
            'email'         => strtolower($data['email']),
            'phone'         => $data['phone'] ?? null,
            'password'      => Hash::make($data['password']),
            'type'          => 2,              // manager
            'store_id'      => (int) $data['store_id'],
            'signup_source' => 'online',
        ])->save();

        Log::info('Admin created a store manager', ['admin_id' => Auth::id(), 'user_id' => $user->id, 'store_id' => $user->store_id]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Store manager ' . $user->name . ' created for the ' . $user->store?->name . ' store. They sign in at /login with this email.');
    }

    /** Change which store a manager account works at */
    public function updateStore(Request $request, User $user)
    {
        abort_unless($user->type === 'manager', 422, 'Only manager accounts are linked to a store.');

        $data = $request->validate([
            'store_id' => ['nullable', 'integer', Rule::exists('stores', 'id')],
        ]);

        $user->forceFill(['store_id' => $data['store_id'] ?? null])->save();
        Log::info('Admin changed a manager store', ['admin_id' => Auth::id(), 'user_id' => $user->id, 'store_id' => $user->store_id]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', $user->store_id ? $user->name . ' now works at the ' . $user->fresh()->store->name . ' store.' : $user->name . ' is no longer linked to a store.');
    }
}
