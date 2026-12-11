@extends('layouts.app')
@section('title', 'Your Cart')

@php
    $cart     = (array) session('cart');
    $subtotal = 0;
    foreach ($cart as $d) { $subtotal += $d['price'] * $d['quantity']; }
    $ok = fn ($v) => filled($v) && strtoupper(trim($v)) !== 'NA';
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › Cart</div>
        <h1>Your cart</h1>
        @if (count($cart))<p>{{ count($cart) }} {{ \Illuminate\Support\Str::plural('item', count($cart)) }} · delivery 6 PM – 9 PM or store pickup</p>@endif
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        @if (!count($cart))
            <div class="mb-empty">
                <div style="font-size:44px;margin-bottom:8px">🛒</div>
                <b>Your cart is empty</b>
                Add some fresh cuts and they'll show up here.
                <div style="margin-top:18px"><a class="mb-btn" href="{{ url('/') }}#bestsellers">Start shopping</a></div>
            </div>
        @else
            <div class="mb-cart">
                <div class="mb-card">
                    @foreach ($cart as $id => $d)
                        @php $prod = !empty($d['prodid']) ? $products->find($d['prodid']) : null; @endphp
                        <div class="mb-ci" data-id="{{ $id }}">
                            <a href="{{ url('singleproducts', $id) }}"><img src="{{ asset('assets/img/products/' . $d['image']) }}" alt="{{ $d['name'] }}" width="84" height="84"></a>
                            <div>
                                <h4><a href="{{ url('singleproducts', $id) }}" style="color:inherit">{{ $d['name'] }}</a></h4>
                                @if ($prod)
                                    <div class="u">{{ collect([$ok($prod->weight) ? $prod->weight : null, $ok($prod->pieces) ? $prod->pieces . ' pcs' : null, $ok($prod->serve) ? 'Serves ' . $prod->serve : null])->filter()->join(' · ') }}</div>
                                @endif
                                <div class="each">${{ $d['price'] }} each</div>
                            </div>
                            <div class="rt">
                                <span class="sub">${{ number_format($d['price'] * $d['quantity'], 2) }}</span>
                                <div class="mb-step">
                                    <button type="button" class="js-dec" aria-label="Decrease quantity">−</button>
                                    <input type="number" class="quantity" value="{{ $d['quantity'] }}" min="1" max="99" aria-label="Quantity">
                                    <button type="button" class="js-inc" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="mb-rm js-rm">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="mb-card mb-sum">
                    <h3>Order summary</h3>
                    <ul>
                        <li>Subtotal <span>${{ number_format($subtotal, 2) }}</span></li>
                        <li>Discount <span>$0.00</span></li>
                        <li>Delivery <span>At checkout</span></li>
                        <li>Taxes <span>$0.00</span></li>
                        <li class="tot">Total <span>${{ number_format($subtotal, 2) }}</span></li>
                    </ul>
                    <a href="{{ route('checkout') }}" class="mb-btn block">Checkout →</a>
                    <a href="{{ url('/') }}#bestsellers" class="mb-btn ghost block" style="margin-top:10px">Continue shopping</a>
                    <div class="mb-note">⏰ Orders placed by <b>8 PM</b> are processed the same day.<br>🔪 Special cuts: please order by <b>7 PM</b>.</div>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection

@section('scripts')
<script>
(function () {
    var token = '{{ csrf_token() }}';
    function send(method, url, data) {
        data._token = token;
        return $.ajax({ url: url, method: method, data: data }).always(function () { window.location.reload(); });
    }
    function update(row, qty) {
        qty = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
        row.querySelector('.quantity').value = qty;
        send('PATCH', '{{ route('update.cart') }}', { id: row.dataset.id, quantity: qty });
    }
    document.querySelectorAll('.mb-ci').forEach(function (row) {
        var input = row.querySelector('.quantity');
        row.querySelector('.js-inc').addEventListener('click', function () { update(row, +input.value + 1); });
        row.querySelector('.js-dec').addEventListener('click', function () {
            if (+input.value <= 1) { send('DELETE', '{{ route('remove.from.cart') }}', { id: row.dataset.id }); }
            else { update(row, +input.value - 1); }
        });
        input.addEventListener('change', function () { update(row, input.value); });
        row.querySelector('.js-rm').addEventListener('click', function () {
            row.style.opacity = .4;
            send('DELETE', '{{ route('remove.from.cart') }}', { id: row.dataset.id });
        });
    });
})();
</script>
@endsection
