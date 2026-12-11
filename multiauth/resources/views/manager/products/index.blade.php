@extends('layouts.managerapp')
@section('title', 'Products')
@section('search')
<input id="gfg" type="text"  class="form-control" placeholder="Search here">
@stop
@section('addpage')
<button onClick="window.location.assign('{{ route('managerproducts.create') }}');" class="btn btn-success btn-icon float-right" type="button"><i class="fa fa-plus"></i></button>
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
							<h4 class="card-title">products</h4>
							<a type="button" href="{{ route('managerproducts.create') }}" class="btn btn-primary" ><i class="bi bi-plus-square-dotted mr-2"></i>Add products</a>
							</div>
						</div>
						@if ($message = Session::get('error'))
							<div class="alert alert-danger text-center">
								{{ $message }}
							</div>
						@endif
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
										    <th>S.No</th>
										    <th>Image</th>
											<th>Category</th>
											<th>Sub Category</th>
											<th>Name</th>
											<th>Price</th>
											<th>Store</th>
											
											<th>Actions</th>
											
										</tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1; ?>
											@foreach ($sliderows as $row)
										
										<tr>
											<td >{{$i++}} </td>
											<td><img src='{{ asset("assets/img/products/$row->simage") }}' style="width:50px;"></td>
											<td >{{$category->find($row->cid)->name}} </td>
											<td >{{$subcategory->find($row->scid)->name}} </td>
											<td>{{$row->name}}</td>
											<td>{{$row->price}}</td>
											<td>{{$stores->find($row->vid)->name}}</td>
											
											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('managerproducts.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit"></i></a>
												
												
												<form onSubmit="return confirm('Are you sure you want to delete this Product?');" action="{{ route('managerproducts.destroy',$row->id) }}" method="POST" style="display: inline-block;">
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