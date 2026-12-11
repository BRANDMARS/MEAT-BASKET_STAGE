@extends('layouts.managerapp')
@section('title', 'Edit Profile')
@section('headscripts')
@stop

@if(!empty($sliderow))
	<?php
	$id=$sliderow['id'];
	$name=$sliderow['name'];
	$phone=$sliderow['phone'];
	$instagram=$sliderow['instagram'];
	$email=$sliderow['email'];
	$gstnum=$sliderow['gstnum'];
	$business=$sliderow['business'];
	$businessdname=$sliderow['businessdname'];
	$doornum=$sliderow['doornum'];
	$area=$sliderow['area'];
	$buldingnam=$sliderow['buldingnam'];
	$city=$sliderow['city'];
	$state=$sliderow['state'];
	$zip=$sliderow['pincode'];
	$p110r=$sliderow['p110r'];
	$r100p=$sliderow['r100p'];
	$pfeedback=$sliderow['pfeedback'];
	$district=$sliderow['district'];
	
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
							<h4 class="card-title">Edit Profile</h4>
							
							</div>
						</div>
                                    <div class="card-body">
                                      
                                        <form class="form-horizontal row" action="{{ route('manager.updatesiteinfo') }}" method="POST"   enctype="multipart/form-data">
 @csrf
 
								<div class="form-group col-lg-3 pl-5">
										<div class="input-file input-file-image">
											<img class="img-upload-preview" width="150" height="150" src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt="preview">
											<input type="file" class="form-control form-control-file" id="profilepic" name="s_image" accept="image/*" >
											<label for="profilepic" class=" label-input-file btn btn-primary">Upload a Image</label>
										</div>
									</div>
									<div class="col-lg-9">
										
                                            <div class="row">
                                           
                                              
                                            <div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">Business Full Name</label>
                                                <input type="text" class="form-control" placeholder="Enter Your Business Name" value="<?php echo isset($name) ? $name : '' ?>" name="name">
                                            </div>
                                            </div>

                                          
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-phone-input" class="form-label">Phone</label>
                                                        <input type="text" class="form-control" id="formrow-phone-input" placeholder="Enter Your Phone Number" value="<?php echo isset($phone) ? $phone : '' ?>" name="phone">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Email</label>
                                                        <input type="email" class="form-control" id="formrow-email-input" placeholder="Enter Your Email ID" value="<?php echo isset($email) ? $email : '' ?>" name="email">
                                                    </div>
                                                </div>
                                                
                                            </div>
											<div class="col-sm-12 justify-content-end">
											   
												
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
           
            <!-- end main content-->
			
               
			   
			   
@stop
@section('morescripts')


@stop