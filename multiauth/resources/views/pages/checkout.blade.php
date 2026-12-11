@extends('layouts.app')
@section('title', 'Checkout')

@php
    // Pre-fill the address form: old input (after a validation error) → last used address → empty
    $last = $savedAddresses->first();
    $val  = fn ($f, $default = '') => old($f, $last->{$f} ?? $default);
    $selectedStore = old('store_id', $stores->count() === 1 ? $stores->first()->id : null);
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › <a href="{{ route('cart') }}">Cart</a> › Checkout</div>
        <h1>Checkout</h1>
        <p>Signed in as {{ $user->name }}</p>
    </div>
</div>

<section class="mb-sec mb-co" style="padding-top:18px">
    <div class="mb-wrap">
        @if ($errors->any())
            <div class="mb-card" role="alert" style="border-color:var(--mb-red);background:var(--mb-red-soft);margin-bottom:20px;padding:16px 20px">
                <b style="color:var(--mb-red-2)">Please check the highlighted details:</b>
                <ul style="margin:6px 0 0;padding-left:20px;color:var(--mb-red-2)">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('checkoutsubmit') }}" method="POST" class="mb-cart mb-form" id="checkout-form">
            @csrf
            <div>
                {{-- ===== 1. Store ===== --}}
                <div class="mb-card" id="step-store">
                    <h3><b>1</b> Choose your store</h3>
                    <p class="hint">Your order is cut, packed and delivered from this store. They'll call you to confirm.</p>
                    @if ($stores->isEmpty())
                        <p style="color:var(--mb-red-2);margin:0">No stores are available right now. Please call us to order.</p>
                    @else
                        <div class="mb-opts">
                            @foreach ($stores as $s)
                                <label class="mb-opt">
                                    <input type="radio" name="store_id" value="{{ $s->id }}" required @checked((string) $selectedStore === (string) $s->id)>
                                    <span class="box">
                                        <span class="pin" aria-hidden="true">📍</span>
                                        <span><b>{{ $s->name }} store</b><small>{{ $s->full_address }}</small><small>📞 {{ $s->phone }}</small></span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('store_id')<span class="err">{{ $message }}</span>@enderror
                </div>

                {{-- ===== 2. Delivery address ===== --}}
                <div class="mb-card" id="step-address">
                    <h3><b>2</b> Delivery address</h3>
                    <p class="hint">Where should we bring your order?</p>

                    @if ($savedAddresses->isNotEmpty())
                        <div class="mb-opts mb-saved" style="margin-bottom:16px">
                            @foreach ($savedAddresses as $i => $a)
                                <label class="mb-opt">
                                    <input type="radio" name="address_pick" value="{{ $i }}" @checked($i === 0 && !old('address1'))
                                           data-address1="{{ $a->address1 }}" data-address2="{{ $a->address2 }}" data-city="{{ $a->city }}"
                                           data-state="{{ $a->state }}" data-zip="{{ $a->zip }}" data-phone="{{ $a->phone }}">
                                    <span class="box"><span class="pin" aria-hidden="true">🏠</span><span><b>{{ $a->address1 }}@if ($a->address2), {{ $a->address2 }}@endif</b><small>{{ $a->city }}, {{ $a->state }} {{ $a->zip }}</small></span></span>
                                </label>
                            @endforeach
                            <label class="mb-opt">
                                <input type="radio" name="address_pick" value="new" @checked((bool) old('address1'))>
                                <span class="box"><span class="pin" aria-hidden="true">➕</span><span><b>Use a new address</b><small>Type it below</small></span></span>
                            </label>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="lbl" for="address1">Street address *</label>
                            <input type="text" id="address1" name="address1" class="form-control @error('address1') is-invalid @enderror" value="{{ $val('address1') }}" required maxlength="191" autocomplete="address-line1" placeholder="1234 Main St">
                            @error('address1')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="lbl" for="address2">Apt / suite</label>
                            <input type="text" id="address2" name="address2" class="form-control" value="{{ $val('address2') }}" maxlength="191" autocomplete="address-line2" placeholder="Apt 4B">
                        </div>
                        <div class="col-md-5">
                            <label class="lbl" for="city">City *</label>
                            <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ $val('city') }}" required maxlength="80" autocomplete="address-level2">
                            @error('city')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-5 col-md-3">
                            <label class="lbl" for="state">State *</label>
                            <input type="text" id="state" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ $val('state', 'TX') }}" required maxlength="40" autocomplete="address-level1">
                        </div>
                        <div class="col-7 col-md-4">
                            <label class="lbl" for="zip">ZIP code *</label>
                            <input type="text" id="zip" name="zip" class="form-control @error('zip') is-invalid @enderror" value="{{ $val('zip') }}" required inputmode="numeric" pattern="\d{5}(-\d{4})?" maxlength="10" autocomplete="postal-code" placeholder="75063">
                            @error('zip')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="lbl" for="phone">Phone number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $last->phone ?? $user->phone) }}" required maxlength="30" autocomplete="tel" inputmode="tel" placeholder="469-555-0123">
                            @error('phone')<span class="err">{{ $message }}</span>@enderror
                            <small style="color:var(--mb-muted);display:block;margin-top:4px">The store will call this number to confirm your order.</small>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <label class="mb-check"><input type="checkbox" name="save_address" value="1" @checked(old('save_address', true))> Save as my default address</label>
                        </div>
                    </div>
                </div>

                {{-- ===== 3. Time slot ===== --}}
                <div class="mb-card">
                    <h3><b>3</b> Pick a time slot</h3>
                    <p class="hint">Delivery runs 6 PM – 9 PM.</p>
                    <div class="mb-slots">
                        @foreach ($slots as $s)
                            <label class="mb-opt">
                                <input type="radio" name="time" value="{{ $s }}" required @checked(old('time', '6 PM - 9 PM') === $s)>
                                <span class="box">{{ $s === '6 PM - 9 PM' ? '🚚 ' : '' }}{{ $s }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('time')<span class="err">{{ $message }}</span>@enderror
                </div>

                {{-- ===== 4. Notes ===== --}}
                <div class="mb-card">
                    <h3><b>4</b> Notes to the butcher</h3>
                    <p class="hint">Curry cut, boneless, skin on or off… tell us how you want it.</p>
                    <textarea rows="4" class="form-control" name="note" maxlength="1000" placeholder="e.g. Mutton leg, curry cut, medium pieces">{{ old('note') }}</textarea>
                </div>
            </div>

            <aside class="mb-card mb-sum">
                <h3>Order summary</h3>
                <ul>
                    <li>Items <span>{{ $prodquan }}</span></li>
                    <li>Subtotal <span>${{ number_format($subtotal, 2) }}</span></li>
                    <li>Discount <span>${{ number_format((float) $discount, 2) }}</span></li>
                    <li>Delivery <span>{{ empty($shippingcharge) ? 'Free' : '$' . number_format((float) $shippingcharge, 2) }}</span></li>
                    <li>Taxes <span>${{ number_format((float) $tax, 2) }}</span></li>
                    <li class="tot">Total <span>${{ number_format((float) $totalamount, 2) }}</span></li>
                </ul>
                <button type="submit" class="mb-btn block" @disabled($stores->isEmpty())>Place order →</button>
                <div class="mb-note">⏰ Orders placed by <b>8 PM</b> are processed the same day.<br>🔪 Special cuts: please order by <b>7 PM</b>.</div>
            </aside>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
(function () {
    var fields = ['address1', 'address2', 'city', 'state', 'zip', 'phone'];
    // Picking a saved address fills the form; "new address" clears it
    document.querySelectorAll('input[name="address_pick"]').forEach(function (r) {
        r.addEventListener('change', function () {
            if (r.value === 'new') {
                fields.forEach(function (f) { if (f !== 'phone' && f !== 'state') document.getElementById(f).value = ''; });
                document.getElementById('address1').focus();
            } else {
                fields.forEach(function (f) { if (r.dataset[f] !== undefined && (r.dataset[f] || f !== 'phone')) document.getElementById(f).value = r.dataset[f]; });
            }
        });
    });
    // Typing in the address switches the choice to "new address"
    ['address1', 'address2', 'city', 'zip'].forEach(function (f) {
        document.getElementById(f).addEventListener('input', function () {
            var n = document.querySelector('input[name="address_pick"][value="new"]'); if (n) n.checked = true;
        });
    });
    // Prevent double submit
    var form = document.getElementById('checkout-form');
    form.addEventListener('submit', function () { var b = form.querySelector('button[type=submit]'); b.disabled = true; b.textContent = 'Placing order…'; });
})();
</script>
@endsection
