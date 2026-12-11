<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

/**
 * Admin → Store Contact Details: add / edit / view the shop locations customers choose at checkout.
 * Routes are inside the auth + user-access:admin group.
 */
class AdminStoreController extends Controller
{
    public function index()
    {
        $stores = Store::orderBy('sort_order')->orderBy('id')->withCount('orders')->get();
        return view('admin.stores-contact.index', compact('stores'));
    }

    public function create()
    {
        $store = new Store(['state' => 'TX', 'is_active' => true, 'sort_order' => (Store::max('sort_order') ?? 0) + 1]);
        return view('admin.stores-contact.form', compact('store'));
    }

    public function store(Request $request)
    {
        $store = Store::create($this->validated($request));
        return redirect()->route('admin.stores.index')->with('success', "Store \"{$store->name}\" added.");
    }

    public function show(Store $store)
    {
        $store->loadCount('orders');
        $recentOrders = $store->orders()->orderByDesc('id')->limit(10)->get();
        return view('admin.stores-contact.show', compact('store', 'recentOrders'));
    }

    public function edit(Store $store)
    {
        return view('admin.stores-contact.form', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $store->update($this->validated($request));
        return redirect()->route('admin.stores.index')->with('success', "Store \"{$store->name}\" updated.");
    }

    /** Stores with orders are only hidden (orders keep pointing at them); unused stores are deleted. */
    public function destroy(Store $store)
    {
        if ($store->orders()->exists()) {
            $store->update(['is_active' => false]);
            return redirect()->route('admin.stores.index')
                ->with('success', "\"{$store->name}\" has orders, so it was hidden from checkout instead of deleted.");
        }
        $name = $store->name;
        $store->delete();
        return redirect()->route('admin.stores.index')->with('success', "Store \"{$name}\" deleted.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'          => 'required|string|max:120',
            'address_line1' => 'required|string|max:191',
            'address_line2' => 'nullable|string|max:191',
            'city'          => 'required|string|max:80',
            'state'         => 'required|string|max:40',
            'zip'           => ['required', 'regex:/^\d{5}(-\d{4})?$/'],
            'phone'         => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{7,30}$/'],
            'email'         => 'nullable|email|max:191',
            'hours'         => 'nullable|string|max:1000',
            'sort_order'    => 'nullable|integer|min:0|max:9999',
        ], [
            'zip.regex'   => 'Enter a 5-digit ZIP code (e.g. 75063).',
            'phone.regex' => 'Enter a valid phone number (e.g. 469-996-9396).',
        ]);
        $data['is_active']  = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        return $data;
    }
}
