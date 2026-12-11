{{-- One product card. Needs $p (product). Optional: $ratings (collection pid => average). --}}
@php
    $mbPrice = $p->disprice ?: $p->price;
    $mbOff   = (!empty($p->disprice) && $p->price > 0 && $p->disprice < $p->price)
                 ? round((1 - $p->disprice / $p->price) * 100) : 0;
    $mbRate  = isset($ratings) && isset($ratings[$p->id]) ? round((float) $ratings[$p->id], 1) : null;
    $mbOk    = fn ($v) => filled($v) && strtoupper(trim($v)) !== 'NA';
    $mbMeta  = collect([
                 $mbOk($p->weight) ? $p->weight : null,
                 $mbOk($p->pieces) ? $p->pieces . ' pcs' : null,
                 $mbOk($p->serve)  ? 'Serves ' . $p->serve : null,
               ])->filter()->join(' · ');
@endphp
<div class="mb-pc">
    <a class="im" href="{{ url('singleproducts', $p->id) }}">
        <img src="{{ asset('assets/img/products/' . $p->simage) }}" alt="{{ $p->name }}" width="400" height="300" loading="lazy" decoding="async">
        @if ($mbOff > 0)<span class="off">{{ $mbOff }}% OFF</span>@endif
        @if ($mbRate)<span class="rt">★ {{ $mbRate }}</span>@endif
        <span class="eta">⚡ Today 6–9 PM</span>
    </a>
    <div class="bd">
        <h3><a href="{{ url('singleproducts', $p->id) }}">{{ $p->name }}</a></h3>
        @if ($mbMeta)<span class="u">{{ $mbMeta }}</span>@endif
        <div class="row2">
            <span class="pr">
                @if ($mbOff > 0)<s>${{ $p->price }}</s>@endif
                ${{ $mbPrice }}@if ($p->measurements)<small> / {{ $p->measurements }}</small>@endif
            </span>
            <a class="mb-addb" href="{{ route('add.to.cart', $p->id) }}">ADD</a>
        </div>
    </div>
</div>
