@extends('layouts.adminapp')
@section('title', 'Add Agents')
@section('headscripts')


@stop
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
							<div class="card-header d-flex justify-content-between">
								<div class="card-title">Fill Member Details</div>
								<a type="button" href="{{ route('agents.index') }}" class="btn btn-primary float-right" ><i class="fa fa-arrow-left mr-2"></i>Back</a>
							</div>
							<div class="card-body">
							
							<form class="form-horizontal" action="{{ route('agents.store') }}" method="POST"   enctype="multipart/form-data">
						 @csrf
							
								<div class="row">
									<div class="form-group col-lg-3 pl-5">
										<div class="input-file input-file-image">
											<img class="img-upload-preview" width="150" height="150" src="http://placehold.it/100x100" alt="preview">
											<input type="file" class="form-control form-control-file" id="profilepic" name="s_image" accept="image/*" required>
											<label for="profilepic" class=" label-input-file btn btn-primary">Upload a Image</label>
										</div>
									</div>
									<div class="col-lg-9">
										<div class="row">
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Firstname</label> 
													<input id="firstname" type="text" name="firstname" class="form-control" placeholder="John"  value="{{ old('firstname') }}">
													@error('firstname')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
								
												</div>
											</div>

											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Lastname</label>
													<input id="lastname" type="text" name="lastname" class="form-control" placeholder="Miller"  value="{{ old('lastname') }}">
													 @error('lastname')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Company</label>
													<input id="company" type="text" name="company" class="form-control" placeholder="Realty++"  value="{{ old('company') }}">
													 @error('company')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Email</label>
													<input id="email" type="text" name="email" class="form-control" placeholder="support@realtyplusplus.com"  value="{{ old('email') }}">
													 @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Phone</label>
													<input id="phone" type="text" name="phone" class="form-control" placeholder="8886099966"  value="{{ old('phone') }}">
													 @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
												</div>
											</div>
											
											
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>State</label>
													<input id="state" name="state" type="text" class="form-control" placeholder="California"  value="{{ old('state') }}">
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>City</label>
													<input id="city" name="city" type="text" class="form-control" placeholder="BayArea"  value="{{ old('city') }}">
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group form-group-default">
													<label>Zip</label>
													<input id="zip" name="zip" type="text" class="form-control" placeholder="97513"  value="{{ old('zip') }}">
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-lg-12">
												<h2>Social Links</h2>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text"><i class="fa fa-facebook"></i></span>
														</div>
														<input type="text" name="facebook" id="facebook"  value="{{ old('facebook') }}" class="form-control" placeholder="Facebook" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text" id="basic-addon1"><i class="fa fa-twitter"></i></span>
														</div>
														<input type="text" name="twitter" id="twitter"  value="{{ old('twitter') }}" class="form-control" placeholder="Twitter" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text" id="basic-addon1"><i class="fa fa-instagram"></i></span>
														</div>
														<input type="text" name="instagram" id="instagram"  value="{{ old('instagram') }}" class="form-control" placeholder="Instagram" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text" id="basic-addon1"><i class="fa fa-linkedin"></i></span>
														</div>
														<input type="text" name="linkedin" id="linkedin"  value="{{ old('linkedin') }}" class="form-control" placeholder="Linkedin" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text" id="basic-addon1"><i class="fa fa-youtube"></i></span>
														</div>
														<input type="text" name="youtube" id="youtube"  value="{{ old('youtube') }}" class="form-control" placeholder="Youtube" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
											<div class="col-lg-4">
												<div class="form-group">
													<div class="input-group mb-3">
														<div class="input-group-prepend">
															<span class="input-group-text" id="basic-addon1"><i class="fa fa-question-circle"></i></span>
														</div>
														<input type="text" name="other_social"  value="{{ old('other_social') }}" id="other_social" class="form-control" placeholder="Others" aria-label="Username" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-12">
										<div class="card">
											<div class="card-header">
												<div class="card-title">Overview</div>
											</div>
											<div class="card-body">
												<textarea name="description" id="description" cols="50" rows="10" > {{ old('description') }} </textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-action">
								<input class="btn btn-success pull-right" type="submit" value=" Add Agent">
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
	
	
@stop
@section('morescripts')
	<script>
		$('#description').summernote({
			fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New'],
			tabsize: 2,
			height: 300
		});
	</script>
@stop