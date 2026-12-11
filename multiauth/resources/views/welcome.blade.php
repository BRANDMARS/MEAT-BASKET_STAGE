@extends('layouts.app')
@section('title', 'Fresh Meat Delivered 6 PM – 9 PM')

@php
    // Featured products picked in Admin → Home Products (keeps admin order, skips deleted ones)
    $featured = $homeproducts->map(fn ($hp) => $hallproducts->find($hp->pid))->filter()->values();
    if ($featured->isEmpty()) {
        $featured = $hallproducts->take(8);
    }

    // One query for all ratings instead of one per product
    $ratings = App\Models\comment::where('status', 1)
        ->whereIn('pid', $featured->pluck('id'))
        ->groupBy('pid')
        ->selectRaw('pid, AVG(rating) as avg_rating')
        ->pluck('avg_rating', 'pid');

    $cats       = $category->where('status', 1)->values();
    $catUrl     = fn ($name) => ($c = $cats->first(fn ($c) => strcasecmp($c->name, $name) === 0)) ? url('products', $c->id) : route('categorys');
    $totalItems = $hallproducts->count();
    $img        = fn ($f) => asset('assets/img/products/' . $f);
@endphp

@section('content')

{{-- ===== Hero ===== --}}
<section class="mb-hero">
    <div class="mb-wrap">
        <div class="mb-banner">
            <span class="tag">🚚 DELIVERY 6 PM – 9 PM</span>
            <h1>Fresh meat at your door, cut just how you like it</h1>
            <p>Order online and get it delivered between 6 PM and 9 PM, or pick up at our Irving or Frisco store.</p>
            <a class="go" href="#bestsellers">Order now →</a>
            <div class="plate"><img src="{{ $img('TheMearStore_1723287177.jpg') }}" alt="Fresh country chicken" width="360" height="360" fetchpriority="high"></div>
        </div>
        <div class="mb-side">
            <div class="mb-mini m1">
                <div><h3>Mutton Week</h3><p>Leg, shoulder &amp; paya, fresh cut</p><a href="{{ $catUrl('Mutton') }}">Shop mutton →</a></div>
                <img src="{{ $img('TheMearStore_1723430606.jpg') }}" alt="Mutton leg" width="110" height="110">
            </div>
            <div class="mb-mini m2">
                <div><h3>A2 Milk is here</h3><p>Whole gallon, farm fresh</p><a href="{{ $catUrl('Dairy') }}">Shop dairy →</a></div>
                <img src="{{ $img('TheMearStore_1723433121.jpg') }}" alt="A2 whole milk gallon" width="110" height="110">
            </div>
        </div>
    </div>
</section>

{{-- ===== Why us ===== --}}
<div class="mb-usp">
    <div class="mb-wrap">
        <div class="u"><i>🚚</i><div><b>Evening delivery</b>Every day, 6 PM – 9 PM</div></div>
        <div class="u"><i>🔪</i><div><b>Custom cuts</b>Curry, boneless, whole</div></div>
        <div class="u"><i>❄️</i><div><b>Cold-packed</b>Sealed &amp; hygienic</div></div>
        <div class="u"><i>🏪</i><div><b>{{ count($mbStores) }} stores</b>{{ collect($mbStores)->pluck('name')->join(' & ') }}, TX</div></div>
    </div>
</div>

{{-- ===== Categories ===== --}}
<section class="mb-sec">
    <div class="mb-wrap">
        <div class="mb-sh"><h2>Shop by category</h2><a href="{{ route('categorys') }}">See all</a></div>
        <div class="mb-cgrid">
            @foreach ($cats as $row)
                @php $count = $allproductsa->where('cid', $row->id)->count(); @endphp
                <a class="mb-c" href="{{ url('products', $row->id) }}">
                    <div class="ic"><img src="{{ asset('assets/img/category/' . $row->icon) }}" alt="" width="48" height="48" loading="lazy"></div>
                    <b>{{ $row->name }}</b><small>{{ $count ? $count . ' ' . \Illuminate\Support\Str::plural('item', $count) : 'Coming soon' }}</small>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== Bestsellers ===== --}}
<section class="mb-sec" id="bestsellers" style="padding-top:8px;scroll-margin-top:90px">
    <div class="mb-wrap">
        <div class="mb-sh"><h2>Bestsellers 🔥</h2><a href="{{ route('categorys') }}">View all {{ $totalItems }} →</a></div>
        <div class="mb-pgrid">
            @foreach ($featured as $p)
                @include('partials.product-card', ['p' => $p, 'ratings' => $ratings])
            @endforeach
        </div>
    </div>
</section>

{{-- ===== How it works ===== --}}
<section class="mb-sec">
    <div class="mb-wrap">
        <div class="mb-how">
            <h2>Fresh meat in 3 easy steps</h2>
            <div class="s">
                <div><b>1</b><h4>Pick your items</h4><p>Choose cuts, weight and how you want it prepared.</p></div>
                <div><b>2</b><h4>We cut it fresh</h4><p>Our butchers clean and cut your order fresh.</p></div>
                <div><b>3</b><h4>Delivered cold</h4><p>Delivered 6 PM – 9 PM, or pick up in Irving or Frisco.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- ===== Stores ===== --}}
<section class="mb-sec" style="padding-top:0">
    <div class="mb-wrap">
        <div class="mb-sh"><h2>Our stores</h2></div>
        <div class="mb-stores">
            @foreach ($mbStores as $s)
                <div class="mb-st">
                    <span class="pin">📍</span>
                    <div>
                        <h3>{{ strtoupper($s['name']) }} STORE</h3>
                        <p>{{ $s['line1'] }},<br>{{ $s['line2'] }}</p>
                        <a class="ph" href="tel:{{ preg_replace('/\D/', '', $s['phone']) }}">📞 {{ $s['phone'] }}</a>
                    </div>
                </div>
            @endforeach
            <div class="mb-dl"><span>🚚</span><b>Delivery available<br>from 6 PM – 9 PM</b></div>
        </div>
    </div>
</section>

@endsection
