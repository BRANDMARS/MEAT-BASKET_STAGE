@extends('layouts.agentapp')
@section('title', 'Add Property detail')
@section('headscripts')
 
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('agentbusinesslist.index') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-arrow-left"></i></button>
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

                                        <form class="form-horizontal" action="{{ route('agentbusinesslist.store') }}" method="POST"   enctype="multipart/form-data">
 @csrf
 

                                            <div class="row">
                                            
                                            
                                            </div>


                                            <div class="row">
                                                <div class="col-md-6">
                                                    
													<div class="mb-3">
														<label for="formrow-firstname-input" class="form-label">Title</label>
														<input type="text" class="form-control" placeholder="Enter Your Property Title" required value="<?php echo isset($title) ? $title : '' ?>" name="title">
													</div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Select Agent</label>
                                                        
														
														<select class="form-control select2" required name="aid">
															<option value="{{$agents->id}}" > {{$agents->firstname}} {{$agents->lastname}}</option>
															
														</select>
														
												
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Property Price</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" required placeholder="Enter Property Price"   name="price">
                                                    </div>
                                                </div>
                                                
                                               
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Size</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" required placeholder="Enter Property size" value="<?php echo isset($size) ? $size : '' ?>" name="size">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Office Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property office Rooms" value="<?php echo isset($office) ? $office : '' ?>" name="office">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Bed Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property Bed Rooms" value="<?php echo isset($bed) ? $bed : '' ?>" name="bed">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Bath Rooms</label>
                                                        <input type="number" class="form-control" id="formrow-email-input" required placeholder="Enter Property Bath Rooms" value="<?php echo isset($bath) ? $bath : '' ?>" name="bath">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Garages</label>
                                                        <input type="number" class="form-control"  placeholder="Enter Number Of Garage" required value="<?php echo isset($garage) ? $garage : '' ?>" name="garage">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Property Type</label>
                                                       
														<select class="form-control select2" name="type">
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
                                                        <input type="text" class="form-control" required placeholder="Enter Property Built Year" value="<?php echo isset($builtyear) ? $builtyear : '' ?>" name="builtyear">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Enter Floor Type</label>
                                                        <input type="text" class="form-control"  required placeholder="Enter Property Floor Type" value="<?php echo isset($floor) ? $floor : '' ?>" name="floor">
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
												
												<textarea class="form-control" id="comment" rows="5" name="address" placeholder="Enter Property Address" > 
												</textarea>
												
											
                                            </div>

                                            <div class="row">
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Area</label>
                                                        <input type="text" class="form-control" required placeholder="Enter Property Area" value="<?php echo isset($area) ? $area : '' ?>" name="area">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-password-input" class="form-label">Buldine Name</label>
                                                        <input type="text" class="form-control"  placeholder="Enter Property Buldine Name" value="<?php echo isset($buldinename) ? $buldinename : '' ?>" name="buldinename">
                                                    </div>
                                                </div>
                                            </div>

                                           
                                            

                                            <div class="row">
											
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputZip" class="form-label">Pincode</label>
                                                        <input type="text" class="form-control"  placeholder="Enter Property Pincode Code" value="<?php echo isset($zip) ? $zip : '' ?>" id="zip"  name="pincode">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputCity" class="form-label">District</label>
                                                        <input type="text" class="form-control" placeholder="Enter Property district" value="<?php echo isset($district) ? $district : '' ?>" name="district" id="city">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-inputState" class="form-label">State</label>
                                                        <input type="text" id="state" class="form-control"  placeholder="Enter Property State" value="<?php echo isset($state) ? $state : '' ?>" name="state">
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
										 <textarea required="" class="form-control" rows="5" spellcheck="false" name="desc"></textarea>
											
                                        </div>
										
										<h4 class="card-title mb-2">Description 2</h4>
										 <div class="row">
										 <textarea required="" class="form-control" rows="5" spellcheck="false" name="other"></textarea>
											
                                        </div>

                                        <h4 class="card-title mb-4">Description 3</h4>
										<div class="row">
										 <textarea required="" id="summernote" class="form-control" rows="5" spellcheck="false" name="othertwo"></textarea>
											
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
										
										 <div class="fallback card mb-4">
													<label for="formrow-firstname-input" class="form-label">Feauters</label>
												  <input type="text" id="tagsinput" name="feature"  class="form-control card" value="Air Conditioning,Barbeque,Dryer,Laundry,Microwave,Outdoor Shower,Refrigerator,Swimming Pool,Quiet Neighbourhood,TV Cable & WIFI,Window Coverings" data-role="tagsinput">
											</div>
										
                                      
										 <div class="fallback mb-4">
													<label for="formrow-firstname-input" class="form-label">Enter Video Link</label>
												  <textarea required="" id="summernote" class="form-control" rows="3" spellcheck="false" name="video"></textarea>
											</div>
										
                                      
										 <div class="fallback mb-4">
													<label for="formrow-firstname-input" class="form-label">Enter Map Location</label>
												  <textarea required="" id="summernote" class="form-control" rows="3" spellcheck="false" name="map"></textarea>
											</div>
										
										

                                      
                                    </div>
                                    <!-- end card body -->
                                </div>   
								</div>
							</div>
								
							
							<div class="col-md-12 col-lg-12 col-sm-12 col-12">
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
                                    <!-- end card body -->
                                </div>   
								</div>
							</div>
							
							<div class="row">
											<div class="mt-2 col-md-12">
												<button type="submit" class="btn btn-primary  float-end"> Create Property </button>
											</div>
										</div>
		
							
							
						</div>
						</div>
						</div>
					</div>
					
@stop
@section('morescripts')
<!-- Summernote -->
	<script src="{{ asset('adminassets/js/plugin/summernote/summernote-bs4.min.js') }}"></script>
<script>
		$('#summernote').summernote({
			placeholder: 'Atlantis',
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>

						{{-- Removed: dead ZIP/PIN-code lookup scripts (external services no longer used) --}}


@stop