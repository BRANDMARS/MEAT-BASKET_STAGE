@extends('layouts.adminapp')
@section('title', 'Agents')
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
						<div class="card-header">
							<div class="d-flex justify-content-between">
							<h4 class="card-title">Agents</h4>
							<a type="button" href="{{ route('agents.create') }}" class="btn btn-primary" ><i class="fa fa-plus-square-dotted mr-2"></i>Add Agent</a>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
											<th>Name</th>
											<th>Phone</th>
											<th>Email</th>
											<th>Company</th>
											<th>State</th>
											<th>City</th>
											<th>Zip</th>
											
											<th>Social Links</th>
											<th>Actions</th>
										</tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1 ?>
											@foreach ($sliderows as $row)
										
										
										<tr>
											<td>{{$row->firstname}}</td>
											<td>{{$row->phone}}</td>
											<td>{{$row->email}}</td>
											<td>{{$row->company}}</td>
											<td>{{$row->state}}</td>
											<td>{{$row->city}}</td>
											<td>{{$row->zip}}</td>
											
											<td>
												<div class="d-flex align-items-center">
												<a target="_blank" href="{{$row->facebook}}"><i class="fa fa-facebook px-2"></i></a>
												<a target="_blank" href="{{$row->twitter}}"><i class="fa fa-twitter px-2"></i></a>
												<a target="_blank" href="{{$row->instagram}}"><i class="fa fa-instagram px-2"></i></a>
												<a target="_blank" href="{{$row->linkedin}}"><i class="fa fa-linkedin px-2"></i></a>
												<a target="_blank" href="{{$row->youtube}}"><i class="fa fa-youtube px-2"></i></a>
												<a target="_blank" href="{{$row->other_social}}"><i class="fa fa-people px-2"></i></a>
												</div>
											</td>

											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('agents.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit"></i></a>
												<form onSubmit="return confirm('Are you sure you want to delete this Agent?');" action="{{ route('agents.destroy',$row->id) }}" method="POST" style="display: inline-block;">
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



@stop
@section('morescripts')

@stop