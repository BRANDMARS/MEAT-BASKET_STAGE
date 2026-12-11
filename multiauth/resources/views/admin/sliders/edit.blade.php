@extends('layouts.adminapp')
@section('title', 'Edit Slider')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('sliders.index') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-arrow-left"></i></button>
@stop
@if(!empty($sliderow))
	<?php
	$simage=$sliderow['simage'];
	$name=$sliderow['name'];
	$desc=$sliderow['desc'];
	$pdf=$sliderow['pdf'];
	$icon=$sliderow['icon'];
	?> 
 @endif	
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
							<h4 class="card-title">Donations</h4>
							<a type="button" href="{{ route('sliders.index') }}" class="btn btn-primary" ><i class="bi bi-plus-square-dotted mr-2"></i>Back</a>
							</div>
						</div>
						<div class="card-body">
<form class="form-horizontal" action="{{ route('sliders.update',$id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')
  
  	
	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label for="s_image">Slider Image </label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
		<img src='{{ asset("assets/img/sliders/$simage") }}' style="width:100px;">
			<div class="form-group">
				<input type="file"  name="s_image" class="dropify form-control"  id="dropify-event" data-default-file='{{ asset("assets/img/sliders/$simage") }}' data-allowed-file-extensions="jpeg jpg png pdf" data-max-file-size="300M">
			</div>
		</div>
	</div>
	
		
	
	
	
   <div class="row clearfix">
		<div class="col-sm-7 offset-sm-5">
			<input type="submit" name="editslider" value="Update  sliders" class="btn btn-raised btn-primary btn-round waves-effect">
		</div>
	</div>
</form>	

</div>

</div></div></div></div></div>
@stop
@section('morescripts')
<script src="{{ asset('adminassets/assets/plugins/dropify/js/dropify.min.js') }}"></script>
<script src="{{ asset('adminassets/assets/js/pages/forms/dropify.js') }}"></script>
@stop