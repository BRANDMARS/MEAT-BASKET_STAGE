@extends('layouts.agentapp')
@section('title', 'Business Listing')

@section('content')
@if ($message = Session::get('success'))
	<div class="alert alert-success text-center">
		{{ $message }}
	</div>
@endif

@if ($message = Session::get('erroe'))
	<div class="alert alert-danger text-center">
		{{ $message }}
	</div>
@endif
 
 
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
							<h4 class="card-title">properties</h4>
							<a type="button" href="{{ route('agentbusinesslist.create') }}" class="btn btn-primary" ><i class="bi bi-plus-square-dotted mr-2"></i>Add Property</a>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
                                                        <th class="align-middle">#</th>
                                                       
                                                        <th class="align-middle">Name</th>
                                                        <th class="align-middle">Agent Name</th>
                                                        <th class="align-middle">Size</th>
                                                       
                                                        <th class="align-middle">Address</th>
                                                       
														<th class="align-middle">Actions</th>
                                                    </tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1; ?>
											@foreach ($sliderows as $row)
										
										<tr>
											 <td><a href="javascript: void(0);" class="text-body fw-bold"><?php echo $i++; ?></a> </td>
                                                        
                                                        
                                                        <td>
                                                            {{ $row->title }}
                                                        </td>
														<td>
                                                            {{ $agentslist->where('id', $row->aid)->first()->firstname }} {{ $agentslist->where('id', $row->aid)->first()->lastname }}
                                                        </td>
														<td>
                                                            {{ $row->size?: 'NULL' }}
                                                        </td>
                                                      <td>
                                                            {{ $row->district }},{{ $row->state }}-{{ $row->pincode }}
                                                        </td>
                                                       
											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('agentbusinesslist.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit  text-white"></i></a>
												<form onSubmit="return confirm('Are you sure you want to delete this Property?');" action="{{ route('agentbusinesslist.destroy',$row->id) }}" method="POST" style="display: inline-block;">
												@csrf
												@method('DELETE')
													<button type="submit" class="btn btn-primary waves-effect waves-float btn-sm waves-red">
														<i class="fas fa-trash"></i>
													</button>
												</form>
						
											</div>
											</td>

										</tr>

										@endforeach
		
										@endif	

									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>	



@section('morescripts')

@stop
@stop

