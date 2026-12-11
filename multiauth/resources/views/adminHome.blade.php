@extends('layouts.adminapp')
  @section('title', 'Admin Dashboard')
@section('content')
<div class="container">
<div class="page-inner">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Admin Dashboard') }}</div>
  
                <div class="card-body text-center">
				<div class="row">
					<div class="col-12" style="background-image:url({{ asset('assets/img/logo') }}/{{$Siteinfo->logo}});background-size:contain;background-repeat:no-repeat;background-position-x: center;">
						<div class="h-100">
<br>
<br>
<br>
<br>
<br>
						</div>
					</div>
				</div>
				<br>
                    <h2><b>Welcome {{ Auth::user()->name }}.</b></h2>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection