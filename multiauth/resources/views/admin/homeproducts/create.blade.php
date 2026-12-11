@extends('layouts.adminapp')
@section('title', 'Add Home Product')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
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
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex justify-content-between">
							<h4 class="card-title">Add Products</h4>
							<a type="button" href="{{ route('homeproducts.index') }}" class="btn btn-primary" ><i class="fa fa-arrow-left  mr-2"></i>Back</a>
							</div>
						</div>
						<div class="card-body">
		
<form class="form-horizontal" action="{{ route('homeproducts.store') }}" method="POST"   enctype="multipart/form-data">
 @csrf

	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Select Product</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
					<select name="pid" class="form-control js-example-basic-single" required>
				  <option value="">Select Product</option>
				 
					@foreach ($products as $row)
						<option value="{{$row->id}}">{{$row->name}} - ({{$row->id}})</option>
					@endforeach
				
				</select>
			</div>
		</div>
	</div>
	


	<div class="row clearfix">
		<div class="col-sm-7 offset-sm-5">
			<input type="submit"  value="Add Product" class="btn btn-raised btn-primary rounded waves-effect pull-right">
		
		</div>
	</div>
</form>	
</div>
</div>
</div>
</div>
</div>
</div>
@stop
@section('morescripts')
<script src="{{ asset('adminassets/assets/plugins/dropify/js/dropify.min.js') }}"></script>
<script src="{{ asset('adminassets/assets/js/pages/forms/dropify.js') }}"></script>
@stop