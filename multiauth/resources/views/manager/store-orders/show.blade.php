@extends('layouts.managerapp')
@section('title', 'Order #MBI' . $order->id)

@php
    $statusBadge = [1 => 'warning', 2 => 'info', 3 => 'success', 0 => 'danger'];
    $placed = $order->bookingtime ? \Carbon\Carbon::parse($order->bookingtime) : $order->created_at;
@endphp

@section('content')
<div class="container">
<div class="page-inner">
    @if ($message = Session::get('success'))<div class="alert alert-success no-print">{{ $message }}</div>@endif

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 no-print" style="gap:10px">
        <a href="{{ route('manager.store-orders.index') }}" class="btn btn-light btn-sm">&larr; Store orders</a>
        <div class="d-flex" style="gap:8px">
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()"><i class="fa fa-print mr-1"></i> Print receipt</button>
            <a href="{{ route('manager.store-orders.create') }}" class="btn btn-success btn-sm"><i class="fa fa-plus mr-1"></i> New walk-in order</a>
        </div>
    </div>

    <div class="row">
        {{-- ===== Receipt ===== --}}
        <div class="col-lg-7">
            <div class="card receipt">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ asset('assets/img/logo') }}/{{ $Siteinfo->logo }}" alt="{{ $Siteinfo->name }}" style="height:56px">
                        <h4 class="mb-0 mt-2 font-weight-bold">{{ $Siteinfo->name }} · {{ $order->store_name ?: $store->name }}</h4>
                        <div class="small text-muted">{{ $order->store_address }}@if ($order->store_phone) · {{ $order->store_phone }}@endif</div>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap border-top border-bottom py-2 mb-3" style="gap:6px">
                        <div><b>Order #MBI{{ $order->id }}</b><br><span class="small">{{ $placed?->format('d M Y, g:i A') }}</span></div>
                        <div class="text-right">
                            <span class="badge badge-{{ $order->is_store_order ? 'dark' : 'primary' }}">{{ $order->source_label }}</span>
                            <span class="badge badge-{{ $statusBadge[(int) $order->status] ?? 'secondary' }}">{{ $order->status_label }}</span>
                        </div>
                    </div>

                    <dl class="rc-kv mb-3">
                        <dt>Customer</dt><dd>{{ $order->name }}</dd>
                        <dt>Phone</dt><dd>{{ $order->phone ?: '—' }}</dd>
                        @if ($order->is_store_order)
                            <dt>Served by</dt><dd>{{ $order->created_by_name ?: '—' }}</dd>
                        @else
                            <dt>Deliver to</dt><dd>{{ $order->delivery_address ?: '—' }}</dd>
                            <dt>Time slot</dt><dd>{{ $order->timing ?: '—' }}</dd>
                        @endif
                        @if ($order->coupon_code)
                            <dt>Coupon number</dt><dd><b class="coupon">{{ $order->coupon_code }}</b></dd>
                        @endif
                    </dl>

                    <table class="table table-sm rc-lines">
                        <thead><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Total</th></tr></thead>
                        <tbody>
                            @foreach ($items as $it)
                                <tr>
                                    <td>{{ $productNames[$it->pid] ?? ('Item #' . $it->pid) }}</td>
                                    <td class="text-right">{{ rtrim(rtrim(number_format((float) $it->count, 2, '.', ''), '0'), '.') }}</td>
                                    <td class="text-right">${{ number_format((float) $it->amount, 2) }}</td>
                                    <td class="text-right">${{ number_format((float) $it->totalamount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-right">Subtotal</td><td class="text-right">${{ number_format((float) $order->subtotal, 2) }}</td></tr>
                            @if ((float) $order->discount > 0 || $order->coupon_code)
                                <tr><td colspan="3" class="text-right">Discount @if ($order->coupon_code)(coupon {{ $order->coupon_code }})@endif</td><td class="text-right">−${{ number_format((float) $order->discount, 2) }}</td></tr>
                            @endif
                            @if ((float) $order->shippingcharge > 0)
                                <tr><td colspan="3" class="text-right">Delivery</td><td class="text-right">${{ number_format((float) $order->shippingcharge, 2) }}</td></tr>
                            @endif
                            <tr class="h5"><td colspan="3" class="text-right"><b>Total</b></td><td class="text-right"><b>${{ number_format((float) $order->amount, 2) }}</b></td></tr>
                        </tfoot>
                    </table>
                    @if ($order->note)<p class="small mb-2"><b>Note:</b> {{ $order->note }}</p>@endif
                    <p class="text-center small text-muted mb-0">Thank you for shopping at {{ $Siteinfo->name }}!</p>
                </div>
            </div>
        </div>

        {{-- ===== Status ===== --}}
        <div class="col-lg-5 no-print">
            <div class="card">
                <div class="card-header"><h4 class="card-title">Update status</h4></div>
                <div class="card-body">
                    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                    <form method="POST" action="{{ route('manager.store-orders.status', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group px-0">
                            <select name="status" id="status" class="form-control">
                                @foreach (\App\Models\orders::STATUSES as $code => $label)
                                    <option value="{{ $code }}" @selected((int) $order->status === $code)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group px-0" id="cancel-note" style="display:none">
                            <label for="canclenote">Reason for cancelling</label>
                            <textarea name="canclenote" id="canclenote" rows="2" class="form-control" maxlength="1000">{{ $order->canclenote }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Save status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@section('morescripts')
<style>
    .rc-kv{display:grid;grid-template-columns:130px 1fr;gap:4px 12px}
    .rc-kv dt{color:#6b7280;font-weight:600}.rc-kv dd{margin:0}
    .rc-lines td,.rc-lines th{padding:6px 8px!important;height:auto!important}
    .coupon{letter-spacing:.04em;border:1px dashed #6b7280;padding:1px 8px;border-radius:4px}
    @media print{
        .main-header,.sidebar,.footer,.no-print{display:none!important}
        .main-panel{width:100%!important;float:none!important}
        .page-inner,.container{padding:0!important;margin:0!important;max-width:none!important}
        .receipt{box-shadow:none!important;border:0!important}
        .col-lg-7{flex:0 0 100%;max-width:100%}
        body{background:#fff!important}
    }
</style>
<script>
(function () {
    var s = document.getElementById('status'), n = document.getElementById('cancel-note');
    function t() { n.style.display = s.value === '0' ? '' : 'none'; }
    s.addEventListener('change', t); t();
})();
</script>
@endsection
