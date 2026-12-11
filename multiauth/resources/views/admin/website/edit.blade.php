@extends('layouts.adminapp')
@section('title', 'Edit Siteinfo')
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
							<h4 class="card-title">Edit Website Details	</h4>
							
							</div>
						</div>
                                    <div class="card-body">
                                       
                                        <form class="form-horizontal" action="{{ route('admin.updatewebsite') }}" method="POST"   enctype="multipart/form-data">
 @csrf
                                            <div class="row">
                                            
                                            <div class="mb-3 col-md-12">
                                                <label for="formrow-firstname-input" class="form-label">Business Full Name</label>
                                                <input type="text" class="form-control" placeholder="Enter Your Business Name" value="<?php echo isset($name) ? $name : '' ?>" name="name">
                                            </div>
											 
                                               
                                            </div>


                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Phone</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" placeholder="Enter Your Phone Number" value="<?php echo isset($phone) ? $phone : '' ?>" name="phone">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Email</label>
                                                        <input type="email" class="form-control" id="formrow-email-input" placeholder="Enter Your Email ID" value="<?php echo isset($email) ? $email : '' ?>" name="email">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Facebook Link</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" placeholder="Enter Your Facebook Link" value="<?php echo isset($sliderow->fb) ? $sliderow->fb : '' ?>" name="fb">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Instragram Page</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" placeholder="Enter Your Instragram Page" value="<?php echo isset($sliderow->instra) ? $sliderow->instra : '' ?>" name="instra">
                                                    </div>
                                                </div>
                                                
                                            </div>
											
											
                                            <div class="row">
                                                
                                               
                                                
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">Youtube Page</label>
                                                        <input type="text" class="form-control" id="formrow-email-input" placeholder="Enter Your Youtube Page" value="<?php echo isset($sliderow->pintrest) ? $sliderow->pintrest : '' ?>" name="pintrest">
                                                    </div>
                                                </div>
                                                
                                            </div>

                                    </div>
                                    <!-- end card body -->
                                </div>                               
                            </div>


                            <div class="col-lg-12">

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4 row">Address Details</h4>
										
										<div class="row d-flex">

                                            <div class="mb-3 col-md-6 col-12">
                                                <label for="formrow-firstname-input" class="form-label">Address 1</label>
                                               
												
												<textarea required="" id="description" class="form-control" rows="2" spellcheck="false" name="address"> <?php echo isset($sliderow->address) ? $sliderow->address : '' ?></textarea>
											</div>

                                           
                                                    <div class="mb-3 col-md-6 col-12">
                                                        <label for="formrow-password-input" class="form-label">Map Point</label>
                                                       
												<textarea required="" id="descriptionb" class="form-control" rows="2" spellcheck="false" name="map"> <?php echo isset($sliderow->map) ? $sliderow->map : '' ?></textarea>
                                                    </div>
                                    <!-- end card body -->
                                </div>                               
                                </div>                               
                            </div>
                            </div>
							

                            <div class="col-lg-12">

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4 row">Logo Details</h4>
										
										<div class="row d-flex">

                                    <div class="form-group col-lg-6 col-12">
										<div class="input-file input-file-image">
											<img class="img-upload-preview" width="550" height="100" src='{{ asset("assets/img/logo/$sliderow->logo") }}' alt="preview">
											<input type="file" class="form-control form-control-file" id="profilepic" name="s_image" accept="image/*" >
											<label for="profilepic" class=" label-input-file btn btn-primary w-100">Upload a Image</label>
										</div>
									</div>
                                    <div class="form-group col-lg-6 col-12">
										<div class="input-file input-file-image">
											<img class="img-upload-preview" width="550" height="100" src='{{ asset("assets/img/logo/$sliderow->fav") }}' alt="preview">
											<input type="file" class="form-control form-control-file" id="profilepica" name="s_image1" accept="image/*" >
											<label for="profilepica" class=" label-input-file btn btn-primary w-100">Upload a Image</label>
										</div>
									</div>
                                </div>                               
                                </div>                               
                            </div>
                            </div>
							
                            <div class="col-lg-6">

                                <div class="card">
                                    <div class="card-body">
									
									 <div class="mb-3">
										<label for="formrow-email-input" class="form-label">About Title</label>
										<input type="text" class="form-control" id="formrow-email-input" placeholder="Enter Your abouttitle Page" value="<?php echo isset($sliderow->abouttitle) ? $sliderow->abouttitle : '' ?>" name="abouttitle">
									</div>
													
													
                                        <h4 class="card-title mb-4">About Images</h4>
										
										<div class="form-group col-lg-12 ">
										<div class="input-file input-file-image">
											<img class="img-upload-preview" width="550" height="500" src='{{ asset("assets/img/about/$sliderow->aboutimg") }}' alt="preview">
											<input type="file" class="form-control form-control-file" id="Aboutprofilepic" name="s_image2" accept="image/*" >
											<label for="Aboutprofilepic" class=" label-input-file btn btn-primary w-100">Upload a Image</label>
										</div>
									</div>
										
										
										</div>
										

									</div>                               
								</div>
								
                            <div class="col-lg-6">

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">About Us Content</h4>

                                            <div class="mb-3">
                                                <label for="formrow-firstname-input" class="form-label">About Content 1</label>
                                               
												
												<textarea required="" class="form-control" id="descriptionc" rows="2" spellcheck="false" name="aboutcontent"> <?php echo isset($sliderow->aboutcontent) ? $sliderow->aboutcontent : '' ?></textarea>
											</div>

                                            <div class="row">
                                                
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="formrow-email-input" class="form-label">About Content 2</label>
                                                       
												<textarea required="" class="form-control" id="descriptiond" rows="11" spellcheck="false" name="aboutcontent2"> <?php echo isset($sliderow->aboutcontent2) ? $sliderow->aboutcontent2 : '' ?></textarea>
                                                </div>
                                                
                                            
                                            </div>

                                           
                                      
                                    </div>
                                    <!-- end card body -->
                                </div>                               
                            </div>
                            </div>
                            </div>
							

							

							<div class="col-lg-12">

								<div class="card">
									<div class="card-body">
										<div class="form-group row " style="text-align:right;">
											<div class="col-sm-12 justify-content-end">
											   
												
													<button type="submit" class="btn btn-primary w-md ">Submit</button>
													
											</div>
                                          </div>

                                          </form> 
									</div> 
								</div> 
							</div>


					

            </div>
            </div>
           
            <!-- end main content-->
			
               
			   
			   
@stop
@section('morescripts')


<script>
		$('#description').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>
	
	
	<script>
		$('#descriptionb').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>
	
	
	<script>
		$('#descriptionc').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 200
		});
	</script>
	
	
	<script>
		$('#descriptiond').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 200
		});
	</script>	
	
						
						{{-- Removed: dead ZIP/PIN-code lookup scripts (external services no longer used) --}}

	

@stop