@extends('layouts.agentapp')
@section('title', 'Edit property details')
@section('headscripts')
<link rel="stylesheet" href="{{ asset('adminassets/assets/plugins/dropify/css/dropify.min.css') }}">
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('agentbusinesslist.index') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-arrow-left"></i></button>	
@stop
@if(!empty($sliderow))
	<?php
	
	$name=$sliderow['name'];
	
	?> 
 @endif	
@section('content')


   <div class="page-content">
                    <div class="container-fluid">
					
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



 <div class="main-panel">
               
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
									
                                <div class="">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Property Details</h4>

                                        <form class="form-horizontal" action="{{ route('agentbusinesslist.update',$id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
 @method('PUT')
 
 <input type="hidden" name="aid" value="{{$sliderow->aid}}">
                                            <div class="row">
                                            
                                            
                                            </div>
											<div class="row">
                                                <div class="col-md-6">
                                                    
													<div class="mb-3">
														<label for="formrow-firstname-input" class="form-label">Title</label>
														<input type="text" class="form-control" placeholder="Enter Your Property Title" required value="{{$sliderow->title}}" name="title">
													</div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Select Agent</label>
                                                        
														<select class="form-control select2" name="aid">
															
															<option value="{{$agents->id}}" > {{$agents->firstname}} {{$agents->lastname}}</option>
															
															<option>Select Agent</option>
															
															@foreach ($agentslist as $row)
															<option value="{{$row->id}}" >{{$row->firstname}} {{$row->lastname}}</option>
															@endforeach
															
															
														</select>
														
												
                                                    </div>
                                                </div>
                                                
                                            </div>
											
											
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Property Price</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" required placeholder="Enter Property Price" value="{{$sliderow->price}}"  name="price">
                                                    </div>
                                                </div>
                                                
                                               
                                            </div>


                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Size</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" required placeholder="Enter Property size" value="{{$sliderow->size}}" name="size">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Office Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property office Rooms" value="{{$sliderow->office}}" name="office">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Bed Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property Bed Rooms" value="{{$sliderow->bed}}" name="bed">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Bath Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property Bath Rooms" value="{{$sliderow->bath}}" name="bath">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Garages</label>
                                                        <input type="number" class="form-control"  placeholder="Enter Number Of Garage" required value="{{$sliderow->garage}}" name="garage">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Property Type</label>
                                                       
														<select class="form-control select2" name="type">
													<option value="{{$sliderow->type}}">{{$sliderow->type}}</option>
													<option>Select Property Type</option>
													<option value="Rental" >Rental</option>
													<option value="House" >House</option>
													<option value="Land" >Land</option>
													<option value="Flat" >Flat</option>
													<option value="Other" >Other</option>
													
													
												</select>
												
												
                                                    </div>
                                                </div>
                                                
                                            </div>
                                       
                                            <div class="row">
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Built Year</label>
                                                        <input type="text" class="form-control" required placeholder="Enter Property Built Year" value="{{$sliderow->builtyear}}" name="builtyear">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Enter Floor Type</label>
                                                        <input type="text" class="form-control"  required placeholder="Enter Property Floor Type" value="{{$sliderow->floor}}" name="floor">
                                                    </div>
                                                </div>
                                                
                                            </div>
                                       
                                    </div>
                                    <!-- end card body -->
                                </div> </div>
							</div>
							
							<div class="col-md-6 col-lg-6 col-sm-12 col-12">
								 <div class="card rounded-3">
								
                                <div class="">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Business Address</h4>

                                            <div class="mb-3">
                                                <label for="formrow-firstname-input" class="form-label">Address</label>
												
												<textarea class="form-control" id="comment" rows="5" name="address" placeholder="Enter Property Address" > {{$sliderow->address}}
												</textarea>
												
											
                                            </div>

                                            <div class="row">
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Area</label>
                                                        <input type="text" class="form-control" required placeholder="Enter Property Area" value="{{$sliderow->area}}" name="area">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Buldine Name</label>
                                                        <input type="text" class="form-control"  placeholder="Enter Property Buldine Name" value="{{$sliderow->buldinename}}" name="buldinename">
                                                    </div>
                                                </div>
                                            </div>

                                           
                                            

                                            <div class="row">
											
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputZip" class="form-label">Pincode</label>
                                                        <input type="text" class="form-control"  placeholder="Enter Property Pincode Code" value="{{$sliderow->pincode}}" id="pincode"  name="pincode">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputCity" class="form-label">District</label>
                                                        <input type="text" class="form-control" placeholder="Enter Property district" value="{{$sliderow->district}}" name="district" id="district">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputState" class="form-label">State</label>
                                                        <input type="text" id="state" class="form-control"  placeholder="Enter Property State" value="{{$sliderow->state}}" name="state">
                                                    </div>
                                                </div>
                                                
                                            </div>
											
											
                                      
                                    </div>
                                    <!-- end card body -->
                                </div>   
								</div>
							</div>
						
								
							<div class="col-md-6 col-lg-6 col-sm-12 col-12">
								 <div class="card rounded-3">
								
                                <div class="">
                                    <div class="card-body">
                                        <h4 class="card-title mb-2">Description</h4>
										 <div class="row mb-4">
										 <textarea required="" class="form-control" rows="5" spellcheck="false" name="desc">{{$sliderow->desc}}</textarea>
											
                                        </div>
										
										<h4 class="card-title mb-2">Description 2</h4>
										 <div class="row">
										 <textarea required="" class="form-control" rows="5" spellcheck="false" name="other">{{$sliderow->other}}</textarea>
											
                                        </div>

                                        <h4 class="card-title mb-4">Description 3</h4>
										<div class="row">
										 <textarea required="" id="summernote" class="form-control" rows="5" spellcheck="false" name="othertwo">{{$sliderow->othertwo}}</textarea>
											
                                        </div>    
                                      
                                    </div>
                                    <!-- end card body -->
                                </div>   
								</div>
							</div>
							
									
							
							<div class="col-md-6 col-lg-6 col-sm-12 col-12">
								 <div class="card rounded-3">
								
                                <div class="">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Others</h4>
										
										 <div class="fallback  mb-4">
													<label for="formrow-firstname-input" class="form-label">Feauters</label>
												  <input type="text" id="tagsinput" class="form-control card" name="feature" value="{{$sliderow->feature}}" data-role="tagsinput">
											</div>
										
                                      
										 <div class="fallback mb-4">
													<label for="formrow-firstname-input" class="form-label">Enter Video Link</label>
												  <textarea required="" id="summernote" class="form-control" rows="3" spellcheck="false" name="video">{{$sliderow->video}}</textarea>
											</div>
										
                                      
										 <div class="fallback mb-4">
													<label for="formrow-firstname-input" class="form-label">Enter Map Location</label>
												  <textarea required="" id="summernote" class="form-control" rows="3" spellcheck="false" name="map">{{$sliderow->map}}</textarea>
											</div>
										
										

                                      
                                    </div>
                                    <!-- end card body -->
                                </div>   
								</div>
							</div>
								
							
							<!--<div class="col-md-12 col-lg-12 col-sm-12 col-12">
								 <div class="card rounded-3">
								
                                <div class="">
                                    <div class="card-body">
                                        <div class="fallback mb-2 ">
													<label for="formrow-firstname-input" class="form-label">Gallery Images (you can upload multipul Images)</label>
												 <input   type="file"   name="images[]"  id="inputImage" multiple  class="form-control @error('images') is-invalid @enderror " style="height:80px">
  
												@error('images')
													<span class="text-danger">{{ $message }}</span>
												@enderror
											</div>
										
										

                                      
                                    </div>
                                    <!-- end card body 
                                </div>   
								</div>
							</div>-->
							
							<div class="row">
											<div class="mt-2 col-md-12">
												<button type="submit" class="btn btn-primary  float-end"> Edit Property </button>
											</div>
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