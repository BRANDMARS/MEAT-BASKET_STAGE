@extends('layouts.adminapp')
@section('title', 'Testimonial')
@section('headscripts')


@stop
@section('content')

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
							<h4 class="card-title">Testimonials</h4>
							<a type="button" href="{{ route('testimonial.create') }}" class="btn btn-primary" ><i class="bi bi-plus-square-dotted mr-2"></i>Add Testimonial</a>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
											<th>Agent Name</th>
											<th>Reviewer Name</th>
											<th>Actions</th>
										</tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1; ?>
											@foreach ($sliderows as $row)
										
										<tr>
											<td>{{$agents->find($row->agentID)->firstname}} {{$agents->find($row->agentID)->lastname}}</td>
											<td>{{$row->name}}</td>

											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('testimonial.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit"></i></a>
												<form onSubmit="return confirm('Are you sure you want to delete this testimonial?');" action="{{ route('testimonial.destroy',$row->id) }}" method="POST" style="display: inline-block;">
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

@stop
@section('morescripts')

@stop