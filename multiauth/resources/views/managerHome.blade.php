@extends('layouts.managerapp')
@section('title', 'Manager Dashboard')
@section('content')
<div class="container">
<div class="page-inner">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px">
        <div>
            <h2 class="fw-bold mb-0">Welcome {{ Auth::user()->name }}</h2>
            <span class="text-muted">{{ $store ? $store->name . ' store · ' . $store->full_address : 'No store assigned yet' }}</span>
        </div>
        @if ($store)
            <a href="{{ route('manager.store-orders.create') }}" class="btn btn-success btn-lg"><i class="fas fa-cash-register mr-1"></i> New walk-in order</a>
        @endif
    </div>

    @if ($store)
        <div class="row">
            @foreach ([
                ['Store purchases today', $today['store_orders'], 'fas fa-store', 'secondary'],
                ['Online orders today', $today['online_orders'], 'fas fa-globe', 'primary'],
                ['Sales today', '$' . number_format($today['sales'], 2), 'fas fa-dollar-sign', 'success'],
                ['Pending orders', $today['pending'], 'fas fa-clock', 'warning'],
            ] as [$label, $value, $icon, $color])
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon"><div class="icon-big text-center icon-{{ $color }} bubble-shadow-small"><i class="{{ $icon }}"></i></div></div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers"><p class="card-category">{{ $label }}</p><h4 class="card-title">{{ $value }}</h4></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <a href="{{ route('manager.store-orders.index') }}" class="btn btn-primary"><i class="fas fa-list mr-1"></i> View all {{ $store->name }} orders</a>
    @else
        <div class="card"><div class="card-body text-center py-5">
            <h4 class="font-weight-bold">Your account is not linked to a store yet</h4>
            <p class="text-muted mb-0">Ask the admin to assign your account to a store (Admin → Users → your account → Store). Then you can take walk-in orders here.</p>
        </div></div>
    @endif
</div>
</div>
@endsection
