@extends('layouts.adminapp')
@section('title', 'Enquries')

@section('addpage')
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
							<h4 class="card-title">Contact Enquries</h4>
							
							</div>
						</div>
                                    <div class="card-body">

<div class="tab-content">
<div id="neworders" class="tab-pane  in active bg-white rounded">
<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover table-sm">
<thead>
<tr>
				<th> # </th>
				<th> Name </th>
				<th> Email </th>
				<th> Phone </th>
				<th> Subject </th>
				<th> Massage </th>
				<th> Action </th>

</tr>
</thead>
<tbody>

@if(count($enquries)>0)
			<?php $i=1; ?>
			@foreach ($enquries as $rowa)
				
				<tr>
					<td ><?php echo $i++; ?> </td>
					<td >{{ $rowa->name }}</td>
					<td >{{$rowa->email}}</td>
					
					<td > {{$rowa->phone}}</td>
					<td > {{$rowa->subject}}</td>
					<td > {{$rowa->message}}</td>
					 <td>
                     <form onSubmit="return confirm('Are you sure you want to delete this Enquries?');" action="{{ route('enquries.destroy',$rowa->id) }}" method="POST" style="display: inline-block;">
						@csrf
						@method('POST')
							<button type="submit" class="btn btn-primary waves-effect waves-float btn-sm waves-red">
								<i class="fa fa-trash-o"></i>
							</button>
						</form>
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
</div>
</div>
 
 
 

@stop
