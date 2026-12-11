@extends('layouts.app')
@php
    $p      = $singleproducts;
    $price  = $p->disprice ?: $p->price;
    $hasOff = !empty($p->disprice) && $p->disprice < $p->price;
    $unit   = $p->measurements ?: 'LB';
    $stars  = (int) round($ratingAverage);
    $cat    = $category->firstWhere('id', $p->cid);
    $ok     = fn ($v) => filled($v) && strtoupper(trim($v)) !== 'NA';
    $related = $relatedproducts->where('id', '!=', $p->id);
    $relRatings = App\Models\comment::where('status', 1)->whereIn('pid', $related->pluck('id'))
        ->groupBy('pid')->selectRaw('pid, AVG(rating) as avg_rating')->pluck('avg_rating', 'pid');
@endphp
@section('title', $p->name)

@section('content')
<div class="mb-ptitle">
    <div class="mb-wrap">
        <div class="crumbs">
            <a href="{{ url('/') }}">Home</a> ›
            @if ($cat)<a href="{{ url('products', $cat->id) }}">{{ $cat->name }}</a> ›@endif
            {{ $p->name }}
        </div>
    </div>
</div>

<section class="mb-sec" style="padding-top:14px">
    <div class="mb-wrap">
        <div class="mb-pd">
            <div class="ph"><img src="{{ asset('assets/img/products/' . $p->simage) }}" alt="{{ $p->name }}" width="600" height="600"></div>

            <div class="mb-card">
                <h1>{{ $p->name }}</h1>

                <div class="mb-stars">
                    @for ($i = 1; $i <= 5; $i++){{ $i <= $stars ? '★' : '☆' }}@endfor
                    <span>{{ count($comment) ? number_format($ratingAverage, 1) . ' · ' : '' }}{{ count($comment) }} {{ \Illuminate\Support\Str::plural('review', count($comment)) }}</span>
                </div>

                <div class="price">
                    @if ($hasOff)<s>${{ $p->price }}</s>@endif
                    ${{ $price }} <small>/ {{ $unit }}</small>
                </div>

                @if (filled(strip_tags($p->shortdesc)))
                    <div class="desc mb-prose">{!! $p->shortdesc !!}</div>
                @endif

                <div class="mb-tags">
                    @if ($ok($p->weight))<span>Weight: <b>{{ $p->weight }}</b></span>@endif
                    @if ($ok($p->pieces))<span>Pieces: <b>{{ $p->pieces }}</b></span>@endif
                    @if ($ok($p->serve))<span>Serves: <b>{{ $p->serve }}</b></span>@endif
                </div>

                <a class="mb-btn block" href="{{ route('add.to.cart', $p->id) }}">🛒 Add to cart · ${{ $price }}</a>

                <div class="notes">
                    <div><i>🚚</i>Delivered today between 6 PM and 9 PM, or pick up in store</div>
                    <div><i>🔪</i>Need a special cut? Add a note for the butcher at checkout (by 7 PM)</div>
                    <div><i>⏰</i>Orders placed by 8 PM are processed the same day</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== Description & reviews ===== --}}
<section class="mb-sec" style="padding-top:0">
    <div class="mb-wrap">
        <div class="mb-card">
            <div class="mb-tabs" role="tablist">
                <button type="button" class="on" data-tab="desc" role="tab">Description</button>
                <button type="button" data-tab="reviews" role="tab">Reviews ({{ count($comment) }})</button>
            </div>

            <div data-pane="desc">
                @if (filled(strip_tags($p->content)))
                    <div class="mb-prose">{!! $p->content !!}</div>
                @else
                    <p style="color:var(--mb-muted);margin:0">Freshly cut {{ strtolower($p->name) }}, cleaned and packed cold by our butchers in Irving &amp; Frisco.</p>
                @endif
            </div>

            <div data-pane="reviews" hidden>
                @forelse ($comment as $row)
                    <div class="mb-review">
                        <div class="mb-stars">@for ($i = 1; $i <= 5; $i++){{ $i <= $row->rating ? '★' : '☆' }}@endfor</div>
                        <h5>{{ $row->name }} <small>· {{ $row->created_at?->format('d M Y') }}</small></h5>
                        <p>{{ $row->message }}</p>
                    </div>
                @empty
                    <p style="color:var(--mb-muted)">No reviews yet. Be the first to review this product.</p>
                @endforelse

                <h3 style="font-size:18px;font-weight:800;margin:24px 0 14px">Leave a review</h3>
                <form action="{{ route('commentsubmit') }}" method="POST" class="mb-form">
                    @csrf
                    <input type="hidden" name="pid" value="{{ $p->id }}">
                    <div class="row g-3">
                        <div class="col-md-6"><input type="text" class="form-control" placeholder="Your name*" name="name" required></div>
                        <div class="col-md-6"><input type="email" class="form-control" placeholder="Your email*" name="email" required></div>
                        <div class="col-md-6"><input type="text" class="form-control" placeholder="Subject" name="subject"></div>
                        <div class="col-md-6">
                            <select class="form-select" name="rating" required>
                                <option value="">Your rating*</option>
                                <option value="5">★★★★★ 5 stars</option>
                                <option value="4">★★★★ 4 stars</option>
                                <option value="3">★★★ 3 stars</option>
                                <option value="2">★★ 2 stars</option>
                                <option value="1">★ 1 star</option>
                            </select>
                        </div>
                        <div class="col-12"><textarea class="form-control" rows="4" name="message" placeholder="Your review*" required></textarea></div>
                        <div class="col-12"><button type="submit" class="mb-btn">Submit review</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@if ($related->count())
<section class="mb-sec" style="padding-top:0">
    <div class="mb-wrap">
        <div class="mb-sh"><h2>You may also like</h2>@if ($cat)<a href="{{ url('products', $cat->id) }}">All {{ $cat->name }} →</a>@endif</div>
        <div class="mb-pgrid">
            @foreach ($related as $rp)
                @include('partials.product-card', ['p' => $rp, 'ratings' => $relRatings])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@section('scripts')
<script>
document.querySelectorAll('[data-tab]').forEach(function (b) {
    b.addEventListener('click', function () {
        document.querySelectorAll('[data-tab]').forEach(function (x) { x.classList.toggle('on', x === b); });
        document.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = p.dataset.pane !== b.dataset.tab; });
    });
});
if (location.hash === '#reviews') document.querySelector('[data-tab="reviews"]').click();
</script>
@endsection
