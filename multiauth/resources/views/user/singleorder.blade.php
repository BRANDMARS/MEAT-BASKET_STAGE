@extends('layouts.userapp')
@section('title', 'User Orders')
@section('content')
	  
	  <div class="site-breadcrumb">
<div class="site-breadcrumb-bg" style="background: url({{ asset('assets/img/breadcrumb/01.jpg') }})"></div>
<div class="container">
<div class="site-breadcrumb-wrap text-center">
<h4 class="breadcrumb-title text-white">Orders List</h4>
<ul class="breadcrumb-menu">
<li class="text-white"><a href="{{ url('/') }}" class="text-white"><i class="far fa-home text-white"></i> Home</a></li>
<li class="active text-white">Orders</li>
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
              <a  href="{{ route('home') }}">
                <i class="far fa-gauge-high"></i> Dashboard </a>
            </li>
            
            <li>
              <a class="active" href="{{ route('user.allorders') }}">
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
          
          <div class="row">
            <div class="col-lg-12">
              <div class="user-card user-order-detail">
  <div class="user-card-header">
    <h4 class="user-card-title">Order Details (#MEATBASKET{{$totalorders->id}})</h4>
    <div class="user-card-header-right">
        
        @if($totalorders->status == 1)
         <span class="theme-btn badge-info">Pending</span>
        @endif
        
        @if($totalorders->status == 2)
         <span class="theme-btn badge-primary">Order Ready</span>
        @endif
        
        @if($totalorders->status == 3)
         <span class="theme-btn badge-success">Completed</span>
        @endif
        
        @if($totalorders->status == 0)
         <span class="theme-btn badge-danger">Cancelled</span>
        @endif
                            
                            
      <a href="{{ route('user.allorders') }}" class="theme-btn">
        <span class="fas fa-arrow-left"></span>Order List </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-borderless text-nowrap">
      <thead>
        <tr>
          <th>Product</th>
          
          <th>Quantity</th>
          <th>Sub Total</th>
          
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
          
    @foreach($orderlist as $row) 
        <tr>
          <td>
            <div class="table-list-info">
              <a href="#">
                <div class="table-list-img">
                  <img src="{{ asset('assets/img/products/' . optional($products->find($row->pid))->simage) }}" alt="{{ optional($products->find($row->pid))->name }}" width="60" style="max-width:60px;height:auto">
                </div>
                <div class="table-list-content">
                  <h6>{{$products->find($row->pid)->name}}</h6>
                  <span>Product ID: #{{$row->pid}}</span>
                </div>
              </a>
            </div>
          </td>
          
          <td>{{$row->count}} Items</td>
          
         <td>${{$row->amount}}</td>
          <td>${{$row->totalamount}}</td>
        </tr>
        
    @endforeach  
    
      </tbody>
    </table>
  </div>
  <div class="row">
    <div class="col-lg-6">
      <div class="order-detail-content">
        <h5>Store &amp; delivery</h5>
        <p><span class="badge {{ $totalorders->is_store_order ? 'bg-dark' : 'bg-primary' }}" style="color:#fff">{{ $totalorders->source_label }}</span></p>
        <p>
          @if ($totalorders->store_name)
            <i class="far fa-store"></i> <b>{{ $totalorders->store_name }} store</b> · {{ $totalorders->store_address }}
            @if ($totalorders->store_phone)<br><i class="far fa-phone"></i> Questions? Call <a href="tel:{{ preg_replace('/[^0-9+]/', '', $totalorders->store_phone) }}"><b>{{ $totalorders->store_phone }}</b></a>@endif
          @else
            @php $legacy = $seller->find($totalorders->vid); @endphp
            <i class="far fa-location-dot"></i> {{ $legacy->name ?? 'Meat Basket' }}@if ($legacy && $legacy->address), {{ $legacy->address }}@endif
          @endif
        </p>
        @if ($totalorders->delivery_address)
        <hr>
        <p><i class="far fa-house"></i> Deliver to <b>{{ $totalorders->delivery_address }}</b></p>
        @endif
        <hr>
        <p>
          <i class="far fa-calendar"></i> Order Placed at <b>{{$totalorders->bookingtime}}</b>
        </p>
        <hr>
         <p>
          <i class="far fa-calendar"></i> Pick Up at <b>{{ date('M-d-Y', strtotime($totalorders->orderpicdate)); }}</b>
        </p>
        <hr>
         <p>
          <i class="far fa-clock"></i> Pick Up Time <b>{{$totalorders->timing}}</b>
        </p>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="order-detail-content">
        <h5>Order Summary</h5>
        <ul>
          <li>Subtotal <span>${{$totalorders->subtotal}}</span>
          </li>
          <li>Shipping <span>${{$totalorders->shippingcharge}}</span>
          </li>
          <li>Discount @if ($totalorders->coupon_code)<small>(coupon <b>{{ $totalorders->coupon_code }}</b>)</small>@endif <span>−${{ number_format((float) $totalorders->discount, 2) }}</span>
          </li>
          <li>Tax <span>${{$totalorders->tax}}</span>
          </li>
          <li>Total <span>${{$totalorders->amount}}</span>
          </li>
        </ul>
        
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
</div>
	
		  

@endsection