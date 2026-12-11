@extends('layouts.adminapp')
@section('title', $store->exists ? 'Edit store' : 'Add store')

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        <div class="mb-3"><a href="{{ route('admin.stores.index') }}" class="btn btn-light btn-sm">&larr; All stores</a></div>

        <div class="card">
            <div class="card-header"><h4 class="card-title">{{ $store->exists ? 'Edit store: ' . $store->name : 'Add a store' }}</h4></div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ $store->exists ? route('admin.stores.update', $store) : route('admin.stores.store') }}">
                    @csrf
                    @if ($store->exists) @method('PUT') @endif
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="name">Store name *</label>
                            <input id="name" name="name" class="form-control" value="{{ old('name', $store->name) }}" required maxlength="120" placeholder="e.g. Irving">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="phone">Store phone number *</label>
                            <input id="phone" name="phone" type="tel" class="form-control" value="{{ old('phone', $store->phone) }}" required maxlength="30" placeholder="469-996-9396">
                            <small class="form-text text-muted">Shown to customers on the order confirmation page.</small>
                        </div>
                        <div class="col-md-8 form-group">
                            <label for="address_line1">Street address *</label>
                            <input id="address_line1" name="address_line1" class="form-control" value="{{ old('address_line1', $store->address_line1) }}" required maxlength="191" placeholder="7979 N MacArthur Blvd">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="address_line2">Suite / unit</label>
                            <input id="address_line2" name="address_line2" class="form-control" value="{{ old('address_line2', $store->address_line2) }}" maxlength="191" placeholder="#130">
                        </div>
                        <div class="col-md-5 form-group">
                            <label for="city">City *</label>
                            <input id="city" name="city" class="form-control" value="{{ old('city', $store->city) }}" required maxlength="80">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="state">State *</label>
                            <input id="state" name="state" class="form-control" value="{{ old('state', $store->state) }}" required maxlength="40">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="zip">ZIP code *</label>
                            <input id="zip" name="zip" class="form-control" value="{{ old('zip', $store->zip) }}" required inputmode="numeric" maxlength="10" placeholder="75063">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="email">Store email</label>
                            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $store->email) }}" maxlength="191">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="sort_order">Display order</label>
                            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" class="form-control" value="{{ old('sort_order', $store->sort_order) }}">
                        </div>
                        <div class="col-md-3 form-group d-flex align-items-end">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $store->is_active ?? true))>
                                <label class="custom-control-label" for="is_active">Show at checkout</label>
                            </div>
                        </div>
                        <div class="col-12 form-group">
                            <label for="hours">Opening hours</label>
                            <textarea id="hours" name="hours" rows="4" class="form-control" maxlength="1000" placeholder="Mon–Thu 10:30 am – 9 pm&#10;Fri 10:30 am – 10 pm">{{ old('hours', $store->hours) }}</textarea>
                        </div>
                    </div>
                    <div class="px-2">
                        <button type="submit" class="btn btn-primary">{{ $store->exists ? 'Save changes' : 'Add store' }}</button>
                        <a href="{{ route('admin.stores.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
