{{-- Product listing page body. Needs $products, $sliderows (subcategories), $title. Optional $activeSub. --}}
@php
    $ratings = App\Models\comment::where('status', 1)
        ->whereIn('pid', $products->pluck('id'))
        ->groupBy('pid')
        ->selectRaw('pid, AVG(rating) as avg_rating')
        ->pluck('avg_rating', 'pid');
@endphp

<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs"><a href="{{ url('/') }}">Home</a> › <a href="{{ route('categorys') }}">Categories</a> › {{ $title }}</div>
        <h1>{{ $title }}</h1>
        <p>{{ $products->count() }} {{ \Illuminate\Support\Str::plural('item', $products->count()) }} · delivered today 6 PM – 9 PM</p>
    </div>
</div>

<section class="mb-sec" style="padding-top:18px">
    <div class="mb-wrap">
        @if ($sliderows->count() > 1)
            <div class="mb-tabs" style="margin-bottom:20px">
                @if (!empty($catId))
                    <a href="{{ url('products', $catId) }}" class="{{ empty($activeSub) ? 'on' : '' }}">All</a>
                @endif
                @foreach ($sliderows as $s)
                    <a href="{{ url('subcategory', $s->id) }}" class="{{ (isset($activeSub) && $activeSub == $s->id) ? 'on' : '' }}">{{ $s->name }}</a>
                @endforeach
            </div>
        @endif

        @if ($products->count())
            <div class="mb-pgrid">
                @foreach ($products as $p)
                    @include('partials.product-card', ['p' => $p, 'ratings' => $ratings])
                @endforeach
            </div>
        @else
            <div class="mb-empty">
                <b>Coming soon</b>
                We're stocking this category. Call us at {{ $mbStores[0]['phone'] }} or browse other categories.
                <div style="margin-top:18px"><a class="mb-btn" href="{{ route('categorys') }}">Browse categories</a></div>
            </div>
        @endif
    </div>
</section>
