{{-- Shared <head> tags: viewport, fonts, icons --}}
    <meta charset="UTF-8">
    @unless (config('app.search_indexing'))
    <meta name="robots" content="noindex, nofollow">
    @endunless
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <meta name="description" content="{{ $mbSiteName }} – fresh meat, seafood and dairy in Irving &amp; Frisco, TX. Order online for delivery 6 PM – 9 PM or store pickup.">
    <meta name="theme-color" content="#d7263d">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ $mbSiteName }}</title>
    <link rel="icon" href="{{ asset('assets/img/logo/mb_logo_round_fav.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo/mb_logo_round.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

