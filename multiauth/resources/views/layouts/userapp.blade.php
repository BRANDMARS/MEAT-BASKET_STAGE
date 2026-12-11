{{-- Customer account area (dashboard, orders, profile). Same header/footer as the shop. --}}
<!DOCTYPE html>
<html lang="en">
<head>
@include('partials.site-head')
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mb-theme.css') }}?v=2">
    @yield('styles')
</head>
<body class="mb mb-account">

@include('partials.site-header')

<main class="mb-main" id="main">
    @yield('content')
</main>

@include('partials.site-footer')
@yield('scripts')
</body>
</html>
