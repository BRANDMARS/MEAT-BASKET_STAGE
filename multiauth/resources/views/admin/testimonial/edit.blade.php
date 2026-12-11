@extends('layouts.adminapp')
@section('title', 'Edit testimonial details')
@section('headscripts')

@stop

@section('content')
 <div class="main-panel">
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
							<h4 class="card-title">Testimonials</h4>
							<a type="button" href="{{ route('testimonial.index') }}" class="btn btn-primary" ><i class="bi bi-arrow-left mr-2"></i>Back</a>
							</div>
						</div>
						
						  <div class="card-body">
															
<form class="form-horizontal" action="{{ route('testimonial.update',$sliderow->id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')
							
							
							<div class="row clearfix mb-1">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label for="category">Profeshan</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group ">
												
												<div class="select2-input p-0 m-0">
													<select id="basic" name="agentID" class="form-control  p-0 m-0">
													
														<option value="{{$sliderow->agentID}}" >{{$agents->find($sliderow->agentID)->firstname}} {{$agents->find($sliderow->agentID)->lastname}}</option>
														<option value="">Select Agent</option>
														
														@foreach ($agents as $row)
														<option value="{{$row->id}}">{{$row->firstname}} {{$row->lastname}}</option>
														@endforeach
														
													</select>
												</div>
											</div>
								</div>
							</div>
							<div class="row clearfix mb-4">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label>Name</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group">
										<input class="form-control" type="text" name="name" value="{{$sliderow->name}}" autocomplete="off" placeholder="Enter Name">
									</div>
								</div>
							</div>
						
							<div class="row clearfix mb-4">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label>Designation</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group">
										<input class="form-control" type="text" name="category" value="{{$sliderow->category}}" autocomplete="off" placeholder="Enter Designation">
									</div>
								</div>
							</div>
						
							
							<div class="row clearfix mb-4">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label>Description</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group">
										
										 <textarea rows="5" name="desc" id="description" class="form-control" placeholder="Please Enter desc Content.." >{!!$sliderow->desc!!}</textarea>
									</div>
								</div>
							</div>
							 <script>
								CKEDITOR.replace( 'desc' );
							  </script>
							<div class="row clearfix">
								<div class="col-sm-7 offset-sm-5">
									<input type="submit"  value="Update  testimonial" class="btn btn-raised btn-primary btn-round waves-effect">
								
								</div>
							</div>
						</form>	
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