<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content>
    <meta name="keywords" content>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{$Siteinfo->name}} |  @yield('title')</title>
    <link rel="icon" href="{{ asset('assets/img/logo') }}/{{$Siteinfo->fav}}" type="image/x-icon"/>
	
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	
	<!-- bootstrap css -->
    <link rel="stylesheet" type="text/css" id="rtl-link" href="{{ asset('assets/css/vendors/bootstrap.css') }}">

    <!-- swiper css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/swiper-bundle.min.css') }}">

    <!-- remixicon css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/remixicon.css') }}">

    <!-- Theme css -->
    <link rel="stylesheet" id="change-link" type="text/css" href="{{ asset('assets/css/style.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
      
      
    <style>
      .category-area2 .category-item {
        margin-bottom: 0px;
      }
      
      
.mobilenav {
  position: fixed;
  bottom: 0;
  width: 100%;
  padding: 0px;
  max-width: 500px;
  margin: 0 auto;
  left: 0;
  right: 0;
  z-index:500;
}

.mobilenav .nav-box {
  display: flex;
  padding: 8px;
  background-color: #fff;
  box-shadow: 0px 0px 16px 0px #4444;
  border-radius: 8px;
}
.mobilenav .nav-container {
  display: flex;
  width: 100%;
  list-style: none;
  justify-content: space-around;
}
.mobilenav .nav__item {
  display: flex;
  position: relative;
  padding: 2px;
}
.mobilenav .nav__item.active .nav__item-icon {
  margin-top: -26px;
  box-shadow: 0px 0px 16px 0px #4444;
}
.mobilenav .nav__item.active .nav__item-text {
  transform: scale(1);
}
.mobilenav .nav__item-link {
  display: flex;
  flex-direction: column;
  align-items: center;
  color: #2f3046;
  text-decoration: none;
}
.mobilenav .nav__item-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6em;
  background-color: #fff;
  border-radius: 50%;
  height: 46px;
  width: 46px;
  transition: margin-top 250ms ease-in-out, box-shadow 250ms ease-in-out;
}
.mobilenav .nav__item-text {
  position: absolute;
  bottom: 0;
  transform: scale(0);
  transition: transform 250ms ease-in-out;
}

    </style>
  </head>
  <body class="home-6">
	  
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
        <h5>Pickup Details</h5>
        <p>
          <i class="far fa-location-dot"></i> {{$seller->find($totalorders->vid)->name}},{{$seller->find($totalorders->vid)->address}}
        </p>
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
          <li>Discount <span>${{$totalorders->discount}}</span>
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
	
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/modernizr.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.appear.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/counter-up.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/countdown.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
	
	<!-- Bootstrap Notify -->
	<script src="{{ asset('adminassets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
	

  </body>
