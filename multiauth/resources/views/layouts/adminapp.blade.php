<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>{{$Siteinfo->name}} |  @yield('title')</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	 <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

	<link rel="icon" href="{{ asset('assets/img/logo') }}/{{$Siteinfo->fav}}" type="image/x-icon"/>

	<!-- Fonts and icons -->
	<script src="{{ asset('adminassets/js/plugin/webfont/webfont.min.js') }}" defer></script>
	
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{ asset("adminassets/css/fonts.min.css") }}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>
	
	<!-- CSS Files -->
	<link href="{{ asset('adminassets/css/fonts.min.css') }}" rel="stylesheet">
	<link href="{{ asset('adminassets/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('adminassets/css/atlantis.css') }}" rel="stylesheet">
	
	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="{{ asset('adminassets/css/demo.css') }}">
	
	
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css">
	   <!-- Scripts -->
  @yield('headscripts')
	
</head>

<body data-background-color="bg3">
	<div class="wrapper">
	<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="white">
				
				<a href="#" class="logo">
					<img src="{{ asset('assets/img/logo') }}/{{$Siteinfo->logo}}" alt="{{$Siteinfo->name}}" class="navbar-brand" style="width:50px;">
				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar ">
						<i class="icon-menu "></i>
					</button>
				</div>
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="white">
				
				<div class="container-fluid">
					<div class="collapse" id="search-nav">
						<h5>{{ Auth::user()->name }}</h5>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						
						
						<li class="nav-item dropdown hidden-caret">
							<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
								<div class="avatar-sm">
									<img src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt="..." class="avatar-img rounded-circle" style="">
								</div>
							</a>
							<ul class="dropdown-menu dropdown-user animated fadeIn">
								<div class="dropdown-user-scroll scrollbar-outer">
								
						
							
									<li>
										<div class="user-box">
											<div class="avatar-lg"><img src="{{ asset('adminassets/img/') }}/{{Auth::user()->image}}" alt="image profile" class="avatar-img rounded"></div>
											<div class="u-text">
												<h4> {{ Auth::user()->name }}</h4>
												<p class="text-muted"> {{ Auth::user()->email }}</p>
											</div>
										</div>
									</li>
									<li>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="{{ route('admin.editsiteinfo') }}">My Profile</a>
										
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="{{ route('admin.editwebsite') }}">SiteInfo</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();">Logout</a>
										<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
										</form>
									</li>
								</div>
							</ul>
						</li>
					</ul>
				</div>
			</nav>
			<!-- End Navbar -->
		</div>

		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2" data-background-color="white">
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<ul class="nav nav-primary">
						<li class="nav-item {{ request()->routeIs('admin.home') ? 'active' : '' }}"> <a  href="{{ route('admin.home') }}" > <i class="fas fa-home"></i> <p>Dashboard</p> </a> </li>
						
						<li class="nav-item">
							<a data-toggle="collapse" href="#base">
								<i class="fa fa-globe"></i>
								<p>Website</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="base">
								<ul class="nav nav-collapse">
									
									<li>
										<a href="{{ route('admin.editwebsite') }}">
											<span class="sub-item">SiteInfo</span>
										</a>
									</li>
									<li><a href="{{ route('sliders.index') }}"><span class="sub-item">&nbsp; Sliders</span></a></li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item "> <a href="{{ route('category.index') }}"> <i class="fas fa-list"></i> <p> Categorys</p> </a> </li>
						<!--<li class="nav-item "> <a href="{{ route('subcategory.index') }}"> <i class="fas fa-list"></i> <p> Sub Categorys</p> </a> </li>-->
						<li class="nav-item {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}"> <a href="{{ route('admin.stores.index') }}"> <i class="fas fa-map-marker-alt"></i> <p> Store Contact Details</p> </a> </li>
						<li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"> <a href="{{ route('admin.users.index') }}"> <i class="fas fa-users"></i> <p> Users</p> </a> </li>
						<li class="nav-item "> <a href="{{ route('vendor.index') }}"> <i class="fas fa-store"></i> <p> Store Managers</p> </a> </li>
						<li class="nav-item "> <a href="{{ route('products.index') }}"> <i class="fas fa-shopping-cart"></i> <p> Products</p> </a> </li>
						<li class="nav-item "> <a href="{{ route('orders.index') }}"> <i class="fas fa-list"></i> <p> Orders</p> </a> </li>
						<li class="nav-item "> <a  href="{{ route('admin.editsiteinfo') }}" > <i class="fas fa-user"></i> <p>Profile</p> </a> </li>
						<li class="nav-item "> <a  href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();" > <i class="fa fa-sign-out"></i> <p>Logout</p> </a> </li>
						
					</ul>
				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
		  @yield('content')
		<footer class="footer">
				<div class="container-fluid">
					
					<div class="copyright ml-auto">
						{{date('Y')}}, Design & Develop <i class="fa fa-heart heart text-danger"></i> by <a href="#">IT Ridge Global.</a>
					</div>				
				</div>
			</footer>
		</div>
		
</div>

	<!--   Core JS Files   -->
	<script src="{{ asset('adminassets/js/core/jquery.3.2.1.min.js') }}"></script>
	<script src="{{ asset('adminassets/js/core/popper.min.js') }}"></script>
	<script src="{{ asset('adminassets/js/core/bootstrap.min.js') }}"></script>

	<!-- jQuery UI -->
	<script src="{{ asset('adminassets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
	<script src="{{ asset('adminassets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>

	<!-- jQuery Scrollbar -->
	<script src="{{ asset('adminassets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

	<!-- Moment JS -->
	<script src="{{ asset('adminassets/js/plugin/moment/moment.min.js') }}"></script>

	<!-- Chart JS -->
	<script src="{{ asset('adminassets/js/plugin/chart.js/chart.min.js') }}"></script>

	<!-- jQuery Sparkline -->
	<script src="{{ asset('adminassets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

	<!-- Chart Circle -->
	<script src="{{ asset('adminassets/js/plugin/chart-circle/circles.min.js') }}"></script>

	

	<!-- Bootstrap Notify -->
	<script src="{{ asset('adminassets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

	<!-- Bootstrap Toggle -->
	<script src="{{ asset('adminassets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js') }}"></script>

	<!-- jQuery Vector Maps -->
	<script src="{{ asset('adminassets/js/plugin/jqvmap/jquery.vmap.min.js') }}"></script>
	<script src="{{ asset('adminassets/js/plugin/jqvmap/maps/jquery.vmap.world.js') }}"></script>

	<!-- Google Maps Plugin -->
	<script src="{{ asset('adminassets/js/plugin/gmaps/gmaps.js') }}"></script>

	<!-- Dropzone -->
	<script src="{{ asset('adminassets/js/plugin/dropzone/dropzone.min.js') }}"></script>

	<!-- Fullcalendar -->
	<script src="{{ asset('adminassets/js/plugin/fullcalendar/fullcalendar.min.js') }}"></script>

	<!-- DateTimePicker -->
	<script src="{{ asset('adminassets/js/plugin/datepicker/bootstrap-datetimepicker.min.js') }}"></script>

	<!-- Bootstrap Tagsinput -->
	<script src="{{ asset('adminassets/js/plugin/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>

	<!-- Bootstrap Wizard -->
	<script src="{{ asset('adminassets/js/plugin/bootstrap-wizard/bootstrapwizard.js') }}"></script>

	<!-- jQuery Validation -->
	<script src="{{ asset('adminassets/js/plugin/jquery.validate/jquery.validate.min.js') }}"></script>

	<!-- Summernote -->
	<script src="{{ asset('adminassets/js/plugin/summernote/summernote-bs4.min.js') }}"></script>

	<!-- Select2 -->
	<script src="{{ asset('adminassets/js/plugin/select2/select2.full.min.js') }}"></script>

	<!-- Sweet Alert -->
	<script src="{{ asset('adminassets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

	<!-- Owl Carousel -->
	<script src="{{ asset('adminassets/js/plugin/owl-carousel/owl.carousel.min.js') }}"></script>

	<!-- Magnific Popup -->
	<script src="{{ asset('adminassets/js/plugin/jquery.magnific-popup/jquery.magnific-popup.min.js') }}"></script>

	<!-- Atlantis JS -->
	<script src="{{ asset('adminassets/js/atlantis.min.js') }}"></script>

	<!-- Atlantis DEMO methods, don't include it in your project! -->
	<script src="{{ asset('adminassets/js/setting-demo.js') }}"></script>
	<script src="{{ asset('adminassets/js/demo.js') }}"></script>
	@yield('morescripts')
		
	
@if ($message = Session::get('success'))
	
	 <script language="JavaScript" type="text/javascript">
	//Notify
$.notify({
	icon: 'flaticon-alarm-1',
	title: '{{$Siteinfo->name}}',
	message: '{{ $message }}',
},{
	type: 'success',
	placement: {
		from: "bottom",
		align: "right"
	},
	time: 1000,
});
</script>

@endif	
	
@if ($message = Session::get('error'))
	
	 <script language="JavaScript" type="text/javascript">
	//Notify
$.notify({
	icon: 'flaticon-alarm-1',
	title: '{{$Siteinfo->name}}',
	message: '{{ $message }}',
},{
	type: 'danger',
	placement: {
		from: "bottom",
		align: "right"
	},
	time: 1000,
});
</script>

@endif



<?php if (isset($_SESSION['message'])) { ?>
		<script>
			jQuery(document).ready(function() {
				swal('<?= $_SESSION['message']; ?>', {
					buttons: {
						confirm: {
							className: 'btn btn-success'
						}
					},
				});
			});
		</script>
	<?php } ?>
	
	
	<!-- Datatables -->
	<script src="{{ asset('adminassets/js/plugin/datatables/datatables.min.js') }}"></script>
	<script >
		$(document).ready(function() {
			$('#basic-datatables').DataTable({
			});

			$('#multi-filter-select').DataTable( {
				"pageLength": 5,
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
								);

							column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
						} );

						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});

			// Add Row
			$('#add-row').DataTable({
				"pageLength": 5,
			});

			var action = '<td> <div class="form-button-action"> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

			$('#addRowButton').click(function() {
				$('#add-row').dataTable().fnAddData([
					$("#addName").val(),
					$("#addPosition").val(),
					$("#addOffice").val(),
					action
					]);
				$('#addRowModal').modal('hide');

			});
		});
	</script>
</body>
</html>
