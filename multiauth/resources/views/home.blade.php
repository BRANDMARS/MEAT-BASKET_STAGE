@extends('layouts.userapp')
@section('title', 'User Dashboard')
@section('content')
	  
	  <div class="site-breadcrumb">
<div class="site-breadcrumb-bg" style="background: url({{ asset('assets/img/breadcrumb/01.jpg') }})"></div>
<div class="container">
<div class="site-breadcrumb-wrap text-center">
<h4 class="breadcrumb-title text-white">Dashboard</h4>
<ul class="breadcrumb-menu">
<li class="text-white"><a href="{{ url('/') }}" class="text-white"><i class="far fa-home text-white"></i> Home</a></li>
<li class="active text-white">Dashboard</li>
</ul>
</div>
</div>
</div>
	
	
<div class="user-area bg py-100">
  <div class="container">
    <div class="row">
      <div class="col-lg-3">
        <div class="sidebar">
          <div class="sidebar-top">
            <div class="sidebar-profile-img">
              <img src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt>
             
            </div>
            <h5>{{Auth::user()->name}}</h5>
            <p>
              <a  class="__cf_email__" >{{Auth::user()->email}}</a>
            </p>
          </div>
          <ul class="sidebar-list">
            <li>
              <a class="active" href="{{ route('home') }}">
                <i class="far fa-gauge-high"></i> Dashboard </a>
            </li>
            
            <li>
              <a href="{{ route('user.allorders') }}">
                <i class="far fa-shopping-bag"></i> My Order List 
              </a>
            </li>
            
            
            <li>
              <a href="{{ route('user.editsiteinfo') }}">
                <i class="far fa-user"></i> My Profile </a>
            </li>
            
          
            <li>
              <a href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();" >
                <i class="far fa-sign-out"></i> Logout </a>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" >
                                        @csrf
										</form>
										
										
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-9">
        <div class="user-wrapper">
          <div class="user-card">
            <h4 class="user-card-title">Summary</h4>
            <div class="row">
              <div class="col-md-6 col-lg-4">
                <div class="dashboard-widget color-1">
                  <div class="dashboard-widget-info">
                    <h1>{{count($totalorders->where('status', 1))}}</h1>
                    <span>Pending Orders</span>
                  </div>
                  <div class="dashboard-widget-icon">
                    <i class="fal fa-list"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="dashboard-widget color-2">
                  <div class="dashboard-widget-info">
                    <h1>{{count($totalorders->where('status', 3))}}</h1>
                    <span>Completed Orders</span>
                  </div>
                  <div class="dashboard-widget-icon">
                    <i class="fal fa-layer-group"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="dashboard-widget color-3">
                  <div class="dashboard-widget-info">
                    <h1>{{count($totalorders->where('status', 0))}}</h1>
                    <span>Canceled Orders</span>
                  </div>
                  <div class="dashboard-widget-icon">
                    <i class="fal fa-list"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="user-card">
                <div class="user-card-header">
                  <h4 class="user-card-title">Recent Orders</h4>
                  <div class="user-card-header-right">
                    <a href="order-list.html" class="theme-btn">View All Orders</a>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-borderless text-nowrap">
                    <thead>
                      <tr>
                        <th>#Order No</th>
                        <th>Purchased Date</th>
                        <th>PickUp Time</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        
                     @foreach($orders as $row)   
                      <tr>
                        <td style="font-size:14px;">
                          <span class="table-list-code">#MEATBASKET{{$row->id}}</span>
                        </td>
                        <td style="font-size:14px;">{{$row->bookingtime}}</td>
                        <td style="font-size:14px;">{{$row->orderpicdate}}<br><span style="font-size:12px;">{{$row->timing}}</span></td>
                        <td style="font-size:14px;">${{$row->amount}}</td>
                        <td >
                            @if($row->status == 1)
                             <span class="badge badge-info">Pending</span>
                            @endif
                            
                            @if($row->status == 2)
                             <span class="badge badge-primary">Processing</span>
                            @endif
                            
                            @if($row->status == 3)
                             <span class="badge badge-success">Completed</span>
                            @endif
                            
                            @if($row->status == 0)
                             <span class="badge badge-danger">Cancelled</span>
                            @endif
                        </td>
                        <td>
                          <a href="{{ route('user.singleallorder',$row->id) }}" class="btn btn-outline-secondary btn-sm rounded-2" data-tooltip="tooltip" title="Details">
                            <i class="far fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                    @endforeach  
                      
                    
                      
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
	
		  

@endsection