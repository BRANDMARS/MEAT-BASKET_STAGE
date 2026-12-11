@extends('layouts.adminapp')
@section('title', 'Edit Sub category details')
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
							<h4 class="card-title">Edit Product</h4>
							<a type="button" href="{{ route('products.index') }}" class="btn btn-primary" ><i class="fa fa-arrow-left  mr-2"></i>Back</a>
							</div>
						</div>
						<div class="card-body">
		
<form class="form-horizontal" action="{{ route('products.update',$id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')



	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Select Stores</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<select name="vid" class="form-control js-example-basic-single" required>
				
				  
				  <option value="{{$sliderow->vid}}">{{$stores->find($sliderow->vid)->name}} - (Store ID: {{$stores->find($sliderow->vid)->id}})</option>
				    <option value="">---- Or Select Store ----</option>
				 
					@foreach ($stores as $row)
						<option value="{{$row->id}}">{{$row->name}} - (Store ID: {{$row->id}})</option>
					@endforeach
				
				</select>
			</div>
		</div>
	</div>
		
		<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Select Category</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<select name="cid" class="form-control js-example-basic-single" required>
				    
				     <option value="{{$sliderow->cid}}">{{$category->find($sliderow->cid)->name}}</option>
				    <option value="">---- Or Select Category ----</option>
				    
				  
					@foreach ($category as $row)
						<option value="{{$row->id}}">{{$row->name}}</option>
					@endforeach
				
				</select>
			</div>
		</div>
	</div>
		
	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Select Sub Category</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<select name="scid" class="form-control js-example-basic-single" required>
				   <option value="{{$sliderow->scid}}">{{$subcategory->find($sliderow->scid)->name}}</option>
				    <option value="">---- Or Sub Select Category ----</option>
				    
				 
					@foreach ($subcategory as $row)
						<option value="{{$row->id}}">{{$row->name}}</option>
					@endforeach
				
				</select>
			</div>
		</div>
	</div>
	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Name</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="name" value="{{$sliderow->name}}" autocomplete="off" placeholder="Enter Name" required>
			</div>
		</div>
	</div>
		
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Price</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="price" value="{{$sliderow->price}}" autocomplete="off" placeholder="Enter Price" required>
			</div>
		</div>
	</div>
	
	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Offer Price</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="disprice" value="{{$sliderow->disprice}}" autocomplete="off" placeholder="Enter Offer Price">
			</div>
		</div>
	</div>
		
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Weight</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="weight" value="{{$sliderow->weight}}" autocomplete="off" placeholder="Enter Weight" required>
			</div>
		</div>
	</div>
		
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>How Many Persons Serves </label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="serve" value="{{$sliderow->serve}}" autocomplete="off" placeholder="How Many Persons Serves " required>
			</div>
		</div>
	</div>
		
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Number Pieces</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				<input class="form-control" type="text" name="pieces" value="{{$sliderow->pieces}}" autocomplete="off" placeholder="Enter Number Pieces" required>
			</div>
		</div>
	</div>
	
		<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Short Discription</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				
				 <textarea rows="5" id="description2" name="shortdesc" class="form-control" placeholder="Please Enter Short Discription.." >{{$sliderow->shortdesc}}</textarea>
			</div>
		</div>
	</div>
	
	
	
	
	<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label>Discription</label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
				
				 <textarea rows="5" id="description" name="content" class="form-control" placeholder="Please Enter Discription.." >{{$sliderow->content}}</textarea>
			</div>
		</div>
	</div>
	
	
	
		<div class="row clearfix">
		<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
			<label for="s_image">Icon </label>
		</div>
		<div class="col-lg-9 col-md-9 col-sm-8">
			<div class="form-group">
			<img src='{{ asset("assets/img/products/$sliderow->simage") }}' style="width:50px;">
				<input type="file"  name="s_image" class="dropify form-control"  id="dropify-event"  data-allowed-file-extensions="jpeg jpg png" data-max-file-size="300M">
			</div>
		</div>
	</div>

	<div class="row clearfix">
		<div class="col-sm-7 offset-sm-5">
			<input type="submit"  value="Update Pproduct" class="btn btn-raised btn-primary rounded waves-effect pull-right">
		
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

<script>
		$('#description').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>
	
	<script>
		$('#description2').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>
	
	
	
@stop