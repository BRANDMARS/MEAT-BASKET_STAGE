@extends('layouts.adminapp')
@section('title', 'Edit vendor')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('vendor.index') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-arrow-left"></i></button>	
@stop
@if(!empty($sliderow))
	<?php
	
	$name=$sliderow['title'];
	
	?> 
 @endif	
@section('content')


   
                    <div class="container">
					
					<div class="panel-header bg-primary-gradient">
						<div class="page-inner py-4">
							
						</div>
					</div>
					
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
<div class="page-inner mt--5">
  <div class="row justify-content-center">
							<div class="col-md-6 col-lg-6 col-sm-12 col-12">
								 <div class="card rounded-3">
									<div class="card-body">
<form class="form-horizontal" action="{{ route('vendor.update',$id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')
  

										 
										<div class="row">
                                            <div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">User Name</label>
                                                <input type="text" class="form-control" name="name" value="{{$sliderow->name}}" autocomplete="off" placeholder="Enter Name">
                                            </div>
											
											
                                            <div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">User Phone</label>
                                                <input type="text" class="form-control" name="phone" value="{{$sliderow->phone}}" autocomplete="off" placeholder="Enter phone">
                                            </div>
											
											
                                            <div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">User Email</label>
                                                <input type="text" class="form-control" name="email" value="{{$sliderow->email}}" autocomplete="off" placeholder="Enter Email">
                                            </div>
											
											
                                            <!--<div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">User Status</label>
                                                <select name="status" id="status" class="form-control">
												  <option value="{{$sliderow->status}}">@if($sliderow->status == 0)Deactive @else Active @endif</option>
												  <option value="">---- Select Status ----</option>
												  <option value="1">Active</option>
												  <option value="0">Deactive</option>
												</select>
                                            </div>-->
											
											
										
										</div>
									
   <div class="row clearfix">
		<div class="col-sm-7 offset-sm-5">
			<input type="submit" name="editslider" value="Update vendor" class="btn btn-raised btn-primary btn-round waves-effect">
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
  
@stop