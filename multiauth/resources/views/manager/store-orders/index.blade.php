@extends('layouts.managerapp')
@section('title', 'Store orders')

@php $statusBadge = [1 => 'warning', 2 => 'info', 3 => 'success', 0 => 'danger']; @endphp

@section('content')
<div class="container">
<div class="page-inner">
    @if ($message = Session::get('success'))<div class="alert alert-success">{{ $message }}</div>@endif

    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:12px">
                <h4 class="card-title mb-0">{{ $store->name }} store orders <small class="text-muted">({{ $orders->total() }})</small></h4>
                <a href="{{ route('manager.store-orders.create') }}" class="btn btn-success"><i class="fa fa-plus mr-1"></i> New walk-in order</a>
            </div>
            <form method="get" action="{{ route('manager.store-orders.index') }}" class="d-flex flex-wrap align-items-center mt-3" style="gap:8px">
                <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Order #, name, phone or coupon" style="flex:1;min-width:200px;width:auto">
                <select name="source" class="form-control" style="width:auto;flex:none">
                    <option value="all" @selected($source === 'all')>All orders</option>
                    <option value="store" @selected($source === 'store')>Store Purchase</option>
                    <option value="online" @selected($source === 'online')>Online Purchase</option>
                </select>
                <button class="btn btn-primary" type="submit"><i class="fa fa-search mr-1"></i> Search</button>
                @if ($q !== '' || $source !== 'all')<a href="{{ route('manager.store-orders.index') }}" class="btn btn-light">Clear</a>@endif
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm so-table" style="white-space:nowrap">
                    <thead><tr><th>Order</th><th>Date</th><th>Source</th><th>Customer</th><th>Phone</th><th>Coupon</th><th class="text-right">Total</th><th>Status</th><th>Created by</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr>
                                <td><a href="{{ route('manager.store-orders.show', $o->id) }}" class="font-weight-bold">#MBI{{ $o->id }}</a></td>
                                <td>{{ $o->bookingtime ? \Carbon\Carbon::parse($o->bookingtime)->format('d M Y, g:i A') : '—' }}</td>
                                <td><span class="badge badge-{{ $o->is_store_order ? 'dark' : 'primary' }}">{{ $o->source_label }}</span></td>
                                <td>{{ $o->name }}</td>
                                <td>{{ $o->phone ?: '—' }}</td>
                                <td>{{ $o->coupon_code ?: '—' }}</td>
                                <td class="text-right">${{ number_format((float) $o->amount, 2) }}</td>
                                <td><span class="badge badge-{{ $statusBadge[(int) $o->status] ?? 'secondary' }}">{{ $o->status_label }}</span></td>
                                <td>{{ $o->is_store_order ? ($o->created_by_name ?: '—') : 'Customer (online)' }}</td>
                                <td class="text-right"><a href="{{ route('manager.store-orders.show', $o->id) }}" class="btn btn-sm btn-primary">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted py-4">No orders found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">{{ $orders->links('pagination::bootstrap-4') }}</div>
        </div>
    </div>
</div>
</div>
@endsection

@section('morescripts')
<style>.so-table th,.so-table td{padding:10px 12px!important;height:auto!important;vertical-align:middle}</style>
@endsection
