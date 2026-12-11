@extends('layouts.adminapp')
@section('title', 'Store: ' . $store->name)

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        <div class="mb-3 d-flex" style="gap:8px">
            <a href="{{ route('admin.stores.index') }}" class="btn btn-light btn-sm">&larr; All stores</a>
            <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-primary btn-sm">Edit store</a>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="font-weight-bold mb-1">{{ $store->name }}</h4>
                        @if ($store->is_active)<span class="badge badge-success">Active at checkout</span>@else<span class="badge badge-secondary">Hidden from checkout</span>@endif
                        <dl class="mt-3 mb-0">
                            <dt>Address</dt><dd>{{ $store->full_address }}</dd>
                            <dt>Phone</dt><dd><a href="tel:{{ $store->phone_digits }}">{{ $store->phone }}</a></dd>
                            <dt>Email</dt><dd>{{ $store->email ?: '—' }}</dd>
                            <dt>Opening hours</dt><dd style="white-space:pre-line">{{ $store->hours ?: '—' }}</dd>
                            <dt>Orders</dt><dd>{{ $store->orders_count }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Latest orders for this store</h4></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th></th></tr></thead>
                                <tbody>
                                    @forelse ($recentOrders as $o)
                                        <tr>
                                            <td>#MBI{{ $o->id }}</td>
                                            <td>{{ $o->name }}</td>
                                            <td>{{ $o->phone ?: '—' }}</td>
                                            <td>${{ number_format((float) $o->amount, 2) }}</td>
                                            <td>{{ $o->status_label }}</td>
                                            <td><a href="{{ route('orders.edit', $o->id) }}" class="btn btn-sm btn-light">Open</a></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-muted">No orders for this store yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
