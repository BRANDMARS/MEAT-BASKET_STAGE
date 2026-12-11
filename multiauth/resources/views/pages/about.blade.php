@extends('layouts.app')
@section('title', 'About Us')

@php
    $aboutImg = !empty($Siteinfo->aboutimg) ? 'assets/img/about/' . $Siteinfo->aboutimg : null;
    $imgSize  = $aboutImg && is_file(base_path('../' . $aboutImg)) ? (@getimagesize(base_path('../' . $aboutImg)) ?: [800, 600]) : [800, 600];
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › About</div>
        <h1>About {{ $Siteinfo->name ?? 'us' }}</h1>
        <p>Fresh &amp; tender meat, seafood and dairy from our stores in Irving &amp; Frisco, TX.</p>
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        <div class="mb-about">
            @if ($aboutImg)
                <div class="ph">
                    <img src="{{ asset($aboutImg) }}" alt="{{ $Siteinfo->name ?? '' }} store" width="{{ $imgSize[0] }}" height="{{ $imgSize[1] }}" decoding="async">
                </div>
            @endif
            <div class="mb-card">
                @if (filled($Siteinfo->abouttitle))
                    <h2 style="font-size:clamp(20px,1.6vw + 14px,26px);font-weight:800;margin:0 0 12px">{{ $Siteinfo->abouttitle }}</h2>
                @endif
                <div class="mb-prose">{!! $Siteinfo->aboutcontent !!}</div>
            </div>
        </div>

        @if (filled(strip_tags((string) $Siteinfo->aboutcontent2)))
            <div class="mb-card mb-prose" style="margin-top:24px">{!! $Siteinfo->aboutcontent2 !!}</div>
        @endif
    </div>
</section>
@endsection
