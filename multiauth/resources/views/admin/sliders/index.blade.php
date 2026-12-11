@extends('layouts.adminapp')
@section('title', 'Sliders')
@section('addpage')
<button onClick="window.location.assign('{{ route('sliders.create') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-plus"></i></button>
@stop
@section('content')
@if ($message = Session::get('success'))
	<div class="alert alert-success text-center">
		{{ $message }}
	</div>
@endif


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
							<h4 class="card-title">Donations</h4>
							<a type="button" href="{{ route('sliders.create') }}" class="btn btn-primary" ><i class="bi bi-plus-square-dotted mr-2"></i>Add Sliders</a>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
											<th>S.no</th>
											<th>Image</th>
											
											<th>Actions</th>
										</tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1; ?>
											@foreach ($sliderows as $row)
										
										<tr>
											
											
											<td>{{$i++}}</td>
											<td><img src='{{ asset("assets/img/sliders/$row->simage") }}' style="width:50px;"></td>

											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('sliders.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit"></i></a>
												<form onSubmit="return confirm('Are you sure you want to delete this Slider ?');" action="{{ route('sliders.destroy',$row->id) }}" method="POST" style="display: inline-block;">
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
