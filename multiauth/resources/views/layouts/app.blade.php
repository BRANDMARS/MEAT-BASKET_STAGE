<!DOCTYPE html>
<html lang="en">
<head>
@include('partials.site-head')
    {{-- Old template CSS is still needed by some inner pages (bootstrap grid, icons) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mb-theme.css') }}?v=2">
    @yield('styles')
</head>
<body class="mb">

@include('partials.site-header')

<main class="mb-main" id="main">
    @yield('content')
</main>

@include('partials.site-footer')
@yield('scripts')
</body>
</html>
