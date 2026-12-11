@extends('layouts.adminapp')
@section('title', 'Stores')

@section('content')
<div class="container">
		
	<div class="panel-header bg-primary-gradient">
			<div class="page-inner py-4">
				
			</div>
		</div>
		<div class="page-inner mt--5">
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

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex justify-content-between">
							<h4 class="card-title">Stores</h4>
							<a type="button" href="{{ route('vendor.create') }}" class="btn btn-primary" ><i class="fa fa-plus-square-dotted mr-2"></i>Add Stores</a>
							</div>
						</div>
						<div class="card-body">
							 <div class="table-responsive">
                                            <table  id="example" class="table table-striped" style="width:100%">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="align-middle">#</th>
                                                       
                                                        <th class="align-middle"> Name</th>
                                                        <th class="align-middle"> Phone</th>
                                                        <th class="align-middle"> Email</th>
                                                        
														<th class="align-middle"> Status</th>
                                                        <th class="align-middle">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
												<?php $i=1; ?>
												  @foreach ($User as $row)
												  
												  
                                                    <tr>
                                                        
                                                        <td><a href="javascript: void(0);" class="text-body fw-bold"><?php echo $i++; ?></a> </td>
                                                       
                                                        <td>
                                                            {{ $row->name }}
                                                        </td>
                                                        <td>
                                                            {{ $row->phone }}
                                                        </td>
                                                        <td>
                                                            {{ $row->email }}
                                                        </td>
														
                                                       
														
														 <td>
                                                            @if($row->status == 0) <span class="btn btn-success btn-sm">Active</span> @else <span class="btn btn-success btn-sm">Active </span> @endif
                                                        </td>
                                                       
                                                       
                                                        <td>
                                                            <ul class="list-unstyled hstack gap-1 mb-0">
															
                                                            
                                                             
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit Payment Type">
                                                                    <a id="{{$row->id}}" href="{{ route('vendor.edit',$row->id) }}" class="btn btn-sm btn-primary btn-soft-primary"><i class="fa fa-pencil"></i></a>
																	
																	<form onSubmit="return confirm('Are you sure you want to delete this vendor?');" action="{{ route('vendor.destroy',$row->id) }}" method="POST" style="display: inline-block;">
																		@csrf
																		@method('DELETE')
																			<button type="submit" class="btn btn-primary waves-effect waves-float btn-sm waves-red">
																				<i class="fas fa-trash"></i>
																			</button>
																		</form>
																	
																	
																	
																	
                                                                </li>
                                                               
                                                            </ul>
                                                        </td>
                                                    </tr>
													@endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	
 
 <script>
 new DataTable('#example');
 </script>
 
@section('morescripts')

@stop
@stop

