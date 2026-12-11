@extends('layouts.app')
@section('title', 'All Categories')

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › Categories</div>
        <h1>Shop by category</h1>
        <p>Fresh meat, seafood, dairy &amp; more, delivered 6 PM – 9 PM</p>
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        <div class="mb-cgrid">
            @foreach ($category as $row)
                @php $count = $allproductsa->where('cid', $row->id)->count(); @endphp
                <a class="mb-c" href="{{ url('products', $row->id) }}">
                    <div class="ic"><img src="{{ asset('assets/img/category/' . $row->icon) }}" alt="" width="48" height="48" loading="lazy"></div>
                    <b>{{ $row->name }}</b><small>{{ $count ? $count . ' ' . \Illuminate\Support\Str::plural('item', $count) : 'Coming soon' }}</small>
                </a>
            @endforeach
        </div>
    </div>
</section>

@php
    $ratings = App\Models\comment::where('status', 1)->whereIn('pid', $products->pluck('id'))
        ->groupBy('pid')->selectRaw('pid, AVG(rating) as avg_rating')->pluck('avg_rating', 'pid');
@endphp
@if ($products->count())
<section class="mb-sec" style="padding-top:8px">
    <div class="mb-wrap">
        <div class="mb-sh"><h2>Popular right now</h2></div>
        <div class="mb-pgrid">
            @foreach ($products as $p)
                @include('partials.product-card', ['p' => $p, 'ratings' => $ratings])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
