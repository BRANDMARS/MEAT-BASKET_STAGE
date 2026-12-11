@extends('layouts.adminapp')
@section('title', 'Store Contact Details')

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        @if ($message = Session::get('success'))<div class="alert alert-success">{{ $message }}</div>@endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:12px">
                    <div>
                        <h4 class="card-title mb-0">Store Contact Details</h4>
                        <small class="text-muted">Active stores appear at checkout, on order confirmations and in the website header, footer and contact page.</small>
                    </div>
                    <a href="{{ route('admin.stores.create') }}" class="btn btn-primary"><i class="fa fa-plus mr-1"></i> Add store</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm mb-admin-table">
                        <thead class="table-light">
                            <tr><th>Order</th><th>Store</th><th>Address</th><th>Phone</th><th>Email</th><th>Orders</th><th>Status</th><th class="text-right">Actions</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($stores as $s)
                                <tr>
                                    <td>{{ $s->sort_order }}</td>
                                    <td><a href="{{ route('admin.stores.show', $s) }}" class="font-weight-bold">{{ $s->name }}</a></td>
                                    <td>{{ $s->full_address }}</td>
                                    <td class="text-nowrap"><a href="tel:{{ $s->phone_digits }}">{{ $s->phone }}</a></td>
                                    <td>{{ $s->email ?: '—' }}</td>
                                    <td>{{ $s->orders_count }}</td>
                                    <td>@if ($s->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Hidden</span>@endif</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.stores.show', $s) }}" class="btn btn-sm btn-light">View</a>
                                        <a href="{{ route('admin.stores.edit', $s) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.stores.destroy', $s) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('{{ $s->orders_count ? 'This store has orders, so it will be hidden from checkout (not deleted). Continue?' : 'Delete this store?' }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">{{ $s->orders_count ? 'Hide' : 'Delete' }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted py-4">No stores yet. Add your first store.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('morescripts')
<style>.mb-admin-table th,.mb-admin-table td{padding:10px 12px!important;height:auto!important;vertical-align:middle}</style>
@endsection
