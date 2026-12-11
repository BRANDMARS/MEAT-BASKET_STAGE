@extends('layouts.superadminapp')
@section('title', 'Copouns View')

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
 
 
 
                <div class="page-content ">
                    <div class="container-fluid card p-3">

                   
					
                        <div class="row ">
                             
                                        <div class="table-responsive">
                                            <table id="datatable" class="table align-middle table-nowrap  table-sm mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="align-middle">#</th>
                                                       
                                                        <th class="align-middle">B.Id</th>
                                                        <th class="align-middle">Business Name</th>
                                                        <th class="align-middle">Mobile Number</th>
                                                        <th class="align-middle">Used On</th>
                                                        <th class="align-middle">Plan</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
												<?php $i=1; ?>
												  @foreach ($subscription as $row)
                                                    <tr>
                                                        
                                                        <td><a href="javascript: void(0);" class="text-body fw-bold"><?php echo $i++; ?></a> </td>
                                                        
                                                        <td>
                                                            {{ $row->aid }}
                                                        </td>
                                                        <td>
                                                            {{ $row->name?: 'NULL' }}
                                                        </td>
                                                        <td>
                                                            {{ $User->find($row->aid)->phone?: 'NULL' }}
                                                        </td>
                                                        <td>
                                                            {{ $row->trdate?: 'NULL' }}
                                                        </td>
                                                        
                                                        <td>
                                                            {{ $row->type?: 'NULL' }}
                                                        </td>
                                                        
                                                       
                                                    </tr>
													@endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
                        </div>
                        <!-- end row -->

                  

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

	

@section('morescripts')

@stop
@stop

