@extends('layouts.app')
@section('title', 'Search')

@php
    $search  = $search ?? request('searchAgent');
    $ratings = App\Models\comment::where('status', 1)->whereIn('pid', $products->pluck('id'))
        ->groupBy('pid')->selectRaw('pid, AVG(rating) as avg_rating')->pluck('avg_rating', 'pid');
@endphp

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › Search</div>
        @if (filled($search))
            <h1>Results for “{{ $search }}”</h1>
            <p>{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }} found</p>
        @else
            <h1>Search products</h1>
            <p>Type a product name like “mutton leg” or “chicken thigh”.</p>
        @endif
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        @if (filled($search) && $products->isEmpty())
            <div class="mb-empty">
                <b>No products found</b>
                Try a different word, or browse by category.
                <div style="margin-top:18px"><a class="mb-btn" href="{{ route('categorys') }}">Browse categories</a></div>
            </div>
        @else
            @if (!filled($search))<div class="mb-sh"><h2>Popular products</h2></div>@endif
            <div class="mb-pgrid">
                @foreach ($products as $p)
                    @include('partials.product-card', ['p' => $p, 'ratings' => $ratings])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
