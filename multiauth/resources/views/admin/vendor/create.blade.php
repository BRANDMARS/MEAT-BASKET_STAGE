@extends('layouts.adminapp')
@section('title', 'Add vendor')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('vendor.index') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-arrow-left"></i></button>
@stop
@section('content')
@if ($message = Session::get('success'))
	<div class="alert alert-success text-center">
		{{ $message }}
	</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


               <div class="container">
					
					<div class="panel-header bg-primary-gradient">
						<div class="page-inner py-4">
							
						</div>
					</div>
<div class="page-inner mt--5">
                        <!-- start page title -->
                        <div class="row justify-content-center">
							<div class="col-md-6 col-lg-6 col-sm-12 col-12">
								 <div class="card rounded-3">
									<div class="card-body">
									
										
									<form class="form-horizontal mt-2" action="{{ route('vendor.index') }}" method="POST"   enctype="multipart/form-data">
									 @csrf
									 
									<div class="row mb-3">
										<label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

										<div class="col-md-6">
											<input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

											@error('name')
												<span class="invalid-feedback" role="alert">
													<strong>{{ $message }}</strong>
												</span>
											@enderror
										</div>
									</div>

									<div class="row mb-3">
										<label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

										<div class="col-md-6">
											<input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

											@error('email')
												<span class="invalid-feedback" role="alert">
													<strong>{{ $message }}</strong>
												</span>
											@enderror
										</div>
									</div>

									<div class="row mb-3">
										<label for="phone" class="col-md-4 col-form-label text-md-end">{{ __('Phone') }}</label>

										<div class="col-md-6">
											<input id="phone" type="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone">

											@error('phone')
												<span class="invalid-feedback" role="alert">
													<strong>{{ $message }}</strong>
												</span>
											@enderror
										</div>
									</div>

									<div class="row mb-3">
										<label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

										<div class="col-md-6">
											<input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

											@error('password')
												<span class="invalid-feedback" role="alert">
													<strong>{{ $message }}</strong>
												</span>
											@enderror
										</div>
									</div>

									<div class="row mb-3">
										<label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

										<div class="col-md-6">
											<input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
										</div>
									</div>

										<div class="row">
											<div class="mt-2 col-md-12">
												<button type="submit" class="btn btn-primary  float-end"> Create Store </button>
											</div>
										</div>

										
										
									</div>
								</div>
							</div>
						
							
							
						</div>
						</div>
					</div>
@stop
@section('morescripts')

@stop