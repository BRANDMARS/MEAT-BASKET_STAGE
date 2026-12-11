@extends('layouts.managerapp')
@section('title', 'No store assigned')

@section('content')
<div class="container">
<div class="page-inner">
    <div class="card">
        <div class="card-body text-center py-5">
            <h3 class="font-weight-bold">Your account is not linked to a store yet</h3>
            <p class="text-muted mb-0">Store orders are saved under the store you work at. Please ask the admin to assign your account to a store<br>(Admin → Users → open your account → <b>Store</b>).</p>
        </div>
    </div>
</div>
</div>
@endsection
