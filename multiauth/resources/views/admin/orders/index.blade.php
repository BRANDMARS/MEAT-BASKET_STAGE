@extends('layouts.adminapp')
@section('title', 'Orders')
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
							<h4 class="card-title">Orders</h4>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
									<thead>
										<tr>
											<th>Order ID</th>
											<th>PickUp Time</th>
											<th>Name</th>
											<th>Phone</th>
											<th>Items</th>
											<th>Store</th>
											<th>Source</th>
											<th>Coupon</th>
											<th>Total</th>
											<th>Status</th>
											<th>Actions</th>
										</tr>
									</thead>
									
									<tbody>
										@if(count($sliderows)>0)
											<?php $i=1; ?>
											@foreach ($sliderows as $row)
										
										<tr>
											<td>MBI{{$row->id}}</td>
											<td style="font-size:14px;">{{ date('M-d-Y', strtotime($row->orderpicdate)); }}<br><span style="font-size:12px;">{{$row->timing}}</span></td>
											<td>{{$row->name}}</td>
											<td>{{$row->phone}}</td>
											<td class="text-center">{{count($orderslist->where('oid', $row->id))}}</td>
											<td>{{ $row->store_name ?: @$user->find($row->vid)->name }}</td>
											<td>
												<span class="badge badge-{{ $row->is_store_order ? 'dark' : 'primary' }}">{{ $row->source_label }}</span>
												@if ($row->is_store_order)<br><small>by {{ $row->created_by_name ?: '—' }}</small>@endif
											</td>
											<td>{{ $row->coupon_code ?: '—' }}</td>
											<td>${{ number_format((float) $row->amount, 2) }}</td>
											<td>
											
										@if($row->status == 1)
                                         <span class="badge badge-info">Pending</span>
                                        @endif
                                        
                                        @if($row->status == 2)
                                         <span class="badge badge-primary">Order Ready</span>
                                        @endif
                                        
                                        @if($row->status == 3)
                                         <span class="badge badge-success">Completed</span>
                                        @endif
                                        
                                        @if($row->status == 0)
                                         <span class="badge badge-danger">Cancelled</span>
                                        @endif
											
											</td>

											<td>
											<div class="d-flex align-items-center">
												<a href="{{ route('orders.edit',$row->id) }}" class="btn btn-primary waves-effect waves-float btn-sm waves-green mr-2 "><i class="fa fa-edit"></i></a>
											
						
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