@extends('layouts.app')
@section('title', 'Contact Us')

@php
    $hours = [
        'Monday' => '10:30 am – 9 pm', 'Tuesday' => '10:30 am – 9 pm', 'Wednesday' => '10:30 am – 9 pm',
        'Thursday' => '10:30 am – 9 pm', 'Friday' => '10:30 am – 10 pm', 'Saturday' => '9:30 am – 10 pm',
        'Sunday' => '9:30 am – 9:30 pm',
    ];
    // Map embed comes from Admin → Siteinfo; lazy-load it and give it a title for screen readers
    $map = (string) ($Siteinfo->map ?? '');
    if ($map !== '' && stripos($map, 'loading=') === false) {
        $map = preg_replace('/<iframe\b/i', '<iframe loading="lazy" title="Store location map"', $map, 1);
    }
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › Contact</div>
        <h1>Contact us</h1>
        <p>Questions about an order, a special cut or bulk orders? We're happy to help.</p>
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        <div class="mb-contact">
            <div class="mb-info">
                @foreach ($mbStores as $s)
                    <div class="mb-card it">
                        <i aria-hidden="true">📍</i>
                        <div>
                            <b>{{ $s['name'] }} store</b>
                            <span>{{ $s['line1'] }}, {{ $s['line2'] }}</span><br>
                            <a href="tel:{{ preg_replace('/\D/', '', $s['phone']) }}">📞 {{ $s['phone'] }}</a>
                        </div>
                    </div>
                @endforeach
                @if (!empty($Siteinfo->email))
                    <div class="mb-card it">
                        <i aria-hidden="true">✉️</i>
                        <div><b>Email us</b><a href="mailto:{{ $Siteinfo->email }}">{{ $Siteinfo->email }}</a></div>
                    </div>
                @endif
                <div class="mb-card it">
                    <i aria-hidden="true">⏰</i>
                    <div style="flex:1">
                        <b>Opening hours</b>
                        <ul class="mb-hours">
                            @foreach ($hours as $day => $time)
                                <li @if (now()->format('l') === $day) style="color:var(--mb-ink);font-weight:700" @endif><span>{{ $day }}</span><span>{{ $time }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mb-card">
                <h2 style="font-size:clamp(20px,1.6vw + 14px,26px);font-weight:800;margin:0 0 4px">Send us a message</h2>
                <p style="color:var(--mb-muted);margin:0 0 20px">We usually reply within one business day.</p>
                <form action="{{ route('contactsubmit') }}" method="POST" class="mb-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="lbl" for="c-name">Full name</label>
                            <input type="text" class="form-control" id="c-name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                            @error('name')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="lbl" for="c-phone">Phone</label>
                            <input type="tel" class="form-control" id="c-phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" required>
                            @error('phone')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="lbl" for="c-email">Email</label>
                            <input type="email" class="form-control" id="c-email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" autocapitalize="none" required>
                            @error('email')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-12">
                            <label class="lbl" for="c-subject">Subject</label>
                            <input type="text" class="form-control" id="c-subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-12">
                            <label class="lbl" for="c-message">Message</label>
                            <textarea class="form-control" id="c-message" name="message" rows="5" required>{{ old('message') }}</textarea>
                            @error('message')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-12"><button type="submit" class="mb-btn">Send message</button></div>
                    </div>
                </form>
            </div>
        </div>

        @if ($map !== '')
            <div class="mb-map" style="margin-top:24px">{!! $map !!}</div>
        @endif
    </div>
</section>
@endsection
