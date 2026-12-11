@extends('layouts.managerapp')
@section('title', 'Edit Product details')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
@stop

@if(!empty($sliderow))
	<?php
	
	$name=$sliderow['name'];
	
	?> 
 @endif	
@section('content')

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
							<h4 class="card-title">Sub Categorys</h4>
							<a type="button" href="{{ route('managerproducts.index') }}" class="btn btn-primary" ><i class="fa fa-arrow-left  mr-2"></i>Back</a>
							</div>
						</div>
						<div class="card-body">
		
<form class="form-horizontal" action="{{ route('managerproducts.update',$id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')
	<input type="hidden" name="vid" value="{{Auth::user()->id}}">
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Name</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="name" value="{{$sliderow->name}}" autocomplete="off" placeholder="Enter Name">
			</div>
		</div>
	</div>
	
	<!--	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Pandit Designation</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				
				 <textarea rows="5" name="content" class="form-control" placeholder="Please Enter Designation.." >{{$sliderow->content}}</textarea>
			</div>
		</div>
	</div>-->
	
	
		<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label for="s_image">Icon </label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
			<img src='{{ asset("assets/img/category/$sliderow->icon") }}' style="width:50px;">
				<input type="file"  name="s_image" class="dropify form-control"  id="dropify-event"  data-allowed-file-extensions="jpeg jpg png" data-max-file-size="300M">
			</div>
		</div>
	</div>

	<div class="row clearfix">
		<div class="col-sm-7 offset-sm-5">
			<input type="submit"  value="Update Sub category" class="btn btn-raised btn-primary rounded waves-effect pull-right">
		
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