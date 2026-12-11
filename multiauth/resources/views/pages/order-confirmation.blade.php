@extends('layouts.app')
@section('title', 'Order placed')

@php
    $phoneDigits = $storeInfo['phone'] ? preg_replace('/[^0-9+]/', '', $storeInfo['phone']) : null;
    $placed = $order->bookingtime ? \Carbon\Carbon::parse($order->bookingtime) : $order->created_at;
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › Order confirmation</div>
    </div>
</div>

<section class="mb-sec" style="padding-top:14px">
    <div class="mb-wrap mb-confirm">
        <div>
            {{-- ===== Confirmation message ===== --}}
            <div class="mb-card mb-confirm-hero" role="status">
                <div class="tick" aria-hidden="true">✓</div>
                <h1>Your order is placed!</h1>
                <p>Thank you, {{ \Illuminate\Support\Str::of($order->name)->before(' ') ?: 'there' }}. Our {{ $storeInfo['name'] ? $storeInfo['name'] . ' ' : '' }}team will call you immediately to confirm your order and delivery time.</p>
                <div class="ord">Order #MBI{{ $order->id }}</div>

                <div class="mb-callout">
                    <i aria-hidden="true">📞</i>
                    <div>
                        <b>We'll call you at {{ $order->phone ?: 'your phone number' }}</b>
                        <span>Please keep your phone nearby. If you miss our call, call the store using the number on this page.</span>
                    </div>
                </div>
            </div>

            {{-- ===== Order details ===== --}}
            <div class="mb-card" style="margin-top:20px">
                <h3 style="font-size:18px;font-weight:800;margin:0 0 12px">Order details</h3>
                <dl class="mb-kv" style="margin-bottom:16px">
                    <dt>Placed</dt><dd>{{ $placed?->format('D, d M Y · g:i A') }}</dd>
                    <dt>Time slot</dt><dd>{{ $order->timing ?: '—' }}</dd>
                    <dt>Deliver to</dt><dd>{{ $order->delivery_address ?: '—' }}</dd>
                    <dt>Phone</dt><dd>{{ $order->phone ?: '—' }}</dd>
                    @if ($order->note)<dt>Butcher note</dt><dd>{{ $order->note }}</dd>@endif
                    @if ($order->coupon_code)<dt>Coupon number</dt><dd><b>{{ $order->coupon_code }}</b></dd>@endif
                </dl>

                <ul class="mb-lines">
                    @foreach ($items as $it)
                        <li><span>{{ $productNames[$it->pid] ?? ('Item #' . $it->pid) }} × {{ $it->count }}</span><span>${{ number_format((float) $it->totalamount, 2) }}</span></li>
                    @endforeach
                    <li><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></li>
                    @if ((float) $order->discount > 0)
                        <li><span>Discount{{ $order->coupon_code ? ' (coupon ' . $order->coupon_code . ')' : '' }}</span><span>−${{ number_format((float) $order->discount, 2) }}</span></li>
                    @endif
                    <li><span>Delivery</span><span>{{ (float) $order->shippingcharge ? '$' . number_format((float) $order->shippingcharge, 2) : 'Free' }}</span></li>
                    <li style="font-size:18px"><span><b>Total</b></span><span>${{ number_format((float) $order->amount, 2) }}</span></li>
                </ul>
            </div>
        </div>

        {{-- ===== Selected store: questions / support ===== --}}
        <aside>
            <div class="mb-store-card">
                <div class="lbl">Questions about your order?</div>
                <h3 style="margin-top:6px">{{ $storeInfo['name'] ? $storeInfo['name'] . ' store' : 'Meat Basket' }}</h3>
                @if ($storeInfo['address'])<p>📍 {{ $storeInfo['address'] }}</p>@endif
                @if ($phoneDigits)
                    <a class="call" href="tel:{{ $phoneDigits }}">📞 {{ $storeInfo['phone'] }}</a>
                    <small>Call the store directly for changes to your order or special cuts.</small>
                @endif
                @if ($storeInfo['hours'])<p style="margin-top:14px"><b style="color:#fff">Opening hours</b>
{{ $storeInfo['hours'] }}</p>@endif
            </div>

            <div style="display:grid;gap:10px;margin-top:16px">
                @if (Auth::user()->type === 'user')
                    <a href="{{ route('user.singleallorder', $order->id) }}" class="mb-btn block">View my order</a>
                @endif
                <a href="{{ url('/') }}" class="mb-btn ghost block">Continue shopping</a>
            </div>
        </aside>
    </div>
</section>
@endsection
