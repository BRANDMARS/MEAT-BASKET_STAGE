@extends('layouts.userapp')
@section('title', 'Edit Profile')
@section('headscripts')
@stop

@if(!empty($sliderow))
	<?php
	$id=$sliderow['id'];
	$name=$sliderow['name'];
	$phone=$sliderow['phone'];
	$address=$sliderow['address'];
	$email=$sliderow['email'];

	
	?> 
 @endif	
@section('content')

	  <div class="site-breadcrumb">
<div class="site-breadcrumb-bg" style="background: url({{ asset('assets/img/breadcrumb/01.jpg') }})"></div>
<div class="container">
<div class="site-breadcrumb-wrap text-center">
<h4 class="breadcrumb-title text-white">Edit Profile</h4>
<ul class="breadcrumb-menu">
<li class="text-white"><a href="{{ url('/') }}" class="text-white"><i class="far fa-home text-white"></i> Home</a></li>
<li class="active text-white">Edit Profile</li>
</ul>
</div>
</div>
</div>


	
<div class="user-area bg py-100">
  <div class="container">
    <div class="row">
      <div class="col-lg-3">
        <div class="sidebar">
          <div class="sidebar-top">
            <div class="sidebar-profile-img">
              <img src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt>
             
            </div>
            <h5>{{Auth::user()->name}}</h5>
            <p>
              <a  class="__cf_email__" >{{Auth::user()->email}}</a>
            </p>
          </div>
          <ul class="sidebar-list">
            <li>
              <a  href="{{ route('home') }}">
                <i class="far fa-gauge-high"></i> Dashboard </a>
            </li>
            
             <li>
              <a href="{{ route('user.allorders') }}">
                <i class="far fa-shopping-bag"></i> My Order List 
              </a>
            </li>
            
            
            <li>
              <a class="active" href="{{ route('user.editsiteinfo') }}">
                <i class="far fa-user"></i> My Profile </a>
            </li>
           
           
           
            <li>
              <a href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();" >
                <i class="far fa-sign-out"></i> Logout </a>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" >
                                        @csrf
										</form>
										
										
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-9">
        
			<div class="card">
	  <div class="card-header">
	    <div class="d-flex justify-content-between">
	      <h4 class="card-title">Edit Profile</h4>
	    </div>
	  </div>
	  <div class="card-body">
	    <form class="form-horizontal row" action="{{ route('user.updatesiteinfo') }}" method="POST" enctype="multipart/form-data"> @csrf <div class="form-group col-lg-3 pl-5">
	        <div class="input-file input-file-image">
	          <img class="img-upload-preview" width="150" height="150" src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt="preview">
	          <input type="file" class="form-control form-control-file d-none" id="profilepic" name="s_image" accept="image/*">
	          <label for="profilepic" class=" label-input-file btn btn-primary mt-3 w-75">Upload a Image</label>
	        </div>
	      </div>
	      <div class="col-lg-9">
	        <div class="row">
	          <div class="mb-3 col-md-12">
	            <label for="formrow-firstname-input" class="form-label">Customer Full Name</label>
	            <input type="text" class="form-control" placeholder="Enter Your Business Name" value="<?php echo isset($name) ? $name : '' ?>" name="name">
	          </div>
	        </div>
	        <div class="row">
	          <div class="col-md-6">
	            <div class="mb-3">
	              <label for="formrow-Phone-input" class="form-label">Phone</label>
	              <input type="text" class="form-control" id="formrow-Phone-input" placeholder="Enter Your Phone Number" value="<?php echo isset($phone) ? $phone : '' ?>" name="phone">
	            </div>
	          </div>
	          <div class="col-md-6">
	            <div class="mb-3">
	              <label for="formrow-email-input" class="form-label">Email</label>
	              <input type="email" class="form-control" id="formrow-email-input" placeholder="Enter Your Email ID" value="<?php echo isset($email) ? $email : '' ?>" name="email">
	            </div>
	          </div>
			  
			  <div class="col-md-12">
				<div class="form-group">
					<label>Address</label>
					<input type="text" class="form-control" value="<?php echo isset($address) ? $address : '' ?>" placeholder="Address" name="address">
				</div>
			</div>


	        </div>
	        <div class="col-sm-12 justify-content-end mt-3">
	          <button type="submit" class="btn btn-primary w-md ">Submit</button>
	        </div>
	      </div>
	      <!-- end card body -->
	  </div>
	</div>
		
		
      </div>
    </div>
  </div>
</div>
	   
			   
@stop
@section('morescripts')


@stop