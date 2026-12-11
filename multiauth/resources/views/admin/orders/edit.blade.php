@extends('layouts.adminapp')
@section('title', 'Edit Order Status')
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
						{{-- Customer, delivery address and the store the customer chose --}}
						<div class="card">
							<div class="card-header"><h4 class="card-title">Order #MBI{{ $sliderow->id }} · {{ $sliderow->status_label }}
								<span class="badge badge-{{ $sliderow->is_store_order ? 'dark' : 'primary' }} ml-1">{{ $sliderow->source_label }}</span></h4></div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-4">
										<h6 class="text-muted text-uppercase small font-weight-bold">Customer</h6>
										<p class="mb-1"><b>{{ $sliderow->name }}</b></p>
										@if ($sliderow->phone)<p class="mb-1"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $sliderow->phone) }}" class="btn btn-sm btn-success"><i class="fa fa-phone mr-1"></i> Call {{ $sliderow->phone }}</a></p>@endif
										<p class="mb-0 small">{{ $sliderow->email }}</p>
										@if ($sliderow->uid)<p class="mb-0 small"><a href="{{ route('admin.users.show', $sliderow->uid) }}">View customer &amp; all their orders →</a></p>@endif
									</div>
									<div class="col-md-4">
										@if ($sliderow->is_store_order)
											<h6 class="text-muted text-uppercase small font-weight-bold">Store purchase</h6>
											<p class="mb-0">Bought at the {{ $sliderow->store_name }} store counter</p>
											<p class="mb-0 small">Created by: <b>{{ $sliderow->created_by_name ?: '—' }}</b>@if ($sliderow->created_by) (<a href="{{ route('admin.users.show', $sliderow->created_by) }}">staff account</a>)@endif</p>
										@else
											<h6 class="text-muted text-uppercase small font-weight-bold">Deliver to</h6>
											<p class="mb-0">{{ $sliderow->delivery_address ?: '— (order placed before addresses were collected)' }}</p>
											<p class="mb-0 small text-muted">Slot: {{ $sliderow->timing ?: '—' }}</p>
										@endif
										@if ($sliderow->note)<p class="mb-0 small"><b>Note:</b> {{ $sliderow->note }}</p>@endif
									</div>
									<div class="col-md-4">
										<h6 class="text-muted text-uppercase small font-weight-bold">Store</h6>
										<p class="mb-1"><b>{{ $sliderow->store_name ?: 'Meat Basket' }}</b></p>
										@if ($sliderow->store_address)<p class="mb-1 small">{{ $sliderow->store_address }}</p>@endif
										@if ($sliderow->store_phone)<p class="mb-0 small">📞 {{ $sliderow->store_phone }}</p>@endif
									</div>
								</div>
							</div>
						</div>

						{{-- Items, coupon and totals --}}
						<div class="card">
							<div class="card-header"><h4 class="card-title">Items &amp; payment</h4></div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-sm mb-0">
										<thead><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Total</th></tr></thead>
										<tbody>
											@foreach ($items as $it)
												<tr>
													<td>{{ $productNames[$it->pid] ?? ('Item #' . $it->pid) }}</td>
													<td class="text-right">{{ rtrim(rtrim(number_format((float) $it->count, 2, '.', ''), '0'), '.') }}</td>
													<td class="text-right">${{ number_format((float) $it->amount, 2) }}</td>
													<td class="text-right">${{ number_format((float) $it->totalamount, 2) }}</td>
												</tr>
											@endforeach
										</tbody>
										<tfoot>
											<tr><td colspan="3" class="text-right">Subtotal</td><td class="text-right">${{ number_format((float) $sliderow->subtotal, 2) }}</td></tr>
											@if ((float) $sliderow->discount > 0 || $sliderow->coupon_code)
												<tr><td colspan="3" class="text-right">Discount @if ($sliderow->coupon_code)· coupon number <b>{{ $sliderow->coupon_code }}</b>@endif</td><td class="text-right">−${{ number_format((float) $sliderow->discount, 2) }}</td></tr>
											@endif
											<tr><td colspan="3" class="text-right"><b>Total</b></td><td class="text-right"><b>${{ number_format((float) $sliderow->amount, 2) }}</b></td></tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>

						 <div class="card">
						 
						 <div class="card-header">
							<div class="d-flex justify-content-between">
							<h4 class="card-title">Order Status</h4>
							<a type="button" href="{{ route('orders.index') }}" class="btn btn-primary" ><i class="bi bi-arrow-left mr-2"></i>Back</a>
							</div>
						</div>
						
						  <div class="card-body">
															
<form class="form-horizontal" action="{{ route('orders.update',$sliderow->id) }}" method="POST"   enctype="multipart/form-data">
 @csrf
  @method('PUT')
							
							
							<div class="row clearfix mb-1">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label for="category">Status</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group ">
												
												<div class="select2-input p-0 m-0">
													<select id="status" name="status" class="form-control">
													
														<option value="">Select Status</option>
														
														
														<option value="1">Pending</option>
															<option value="2">Order Ready</option>
																<option value="3">Completed</option>
																	<option value="0">Cancelled</option>
														
													</select>
												</div>
											</div>
								</div>
							</div>
						
							
							<div class="row clearfix mb-4  cannote" id="cannote">
								<div class="col-lg-3 col-md-3 col-sm-12 form-control-label">
									<label>Enter Note</label>
								</div>
								<div class="col-lg-9 col-md-9 col-sm-8">
									<div class="form-group">
										
										 <textarea rows="5" name="canclenote" id="description" class="form-control" placeholder="Please Enter Reason for Cancle" ></textarea>
									</div>
								</div>
							</div>
							 <script>
								CKEDITOR.replace( 'desc' );
							  </script>
							<div class="row clearfix">
								<div class="col-sm-7 offset-sm-5">
									<input type="submit"  value="Update Order" class="btn btn-raised btn-primary btn-round waves-effect">
								
								</div>
							</div>
						</form>	
						</div>
						</div>
				</div>
				</div>
			</div>
		</div>
</div>
 <script type="text/javascript" src="https://code.jquery.com/jquery.min.js"></script>
 
 <script>
 $(document).ready(function(){
     
     $(".cannote").hide();
     
     
    $("#status").change(function(){
        
        var select = $(this).find(':selected').val(); 
        
      
            if(select == "0"){
                
                $(".cannote").show();
            }
            
            else{
                $(".cannote").hide();
            }
      
    }).change();
});
 </script>
	
@stop
@section('morescripts')

@stop