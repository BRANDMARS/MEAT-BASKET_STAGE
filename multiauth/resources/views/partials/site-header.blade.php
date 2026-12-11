{{-- ===== Header ===== --}}
<header class="mb-header">
    <div class="mb-wrap">
        <a class="mb-brand" href="{{ url('/') }}">
            <img src="{{ $mbLogo }}" alt="{{ $mbSiteName }} logo" width="52" height="52">
            {{ $mbSiteName }}
        </a>

        <div class="mb-loc">Your store<b>{{ collect($mbStores)->pluck('name')->join(' · ') }}</b></div>

        <div class="mb-search">
            <form action="{{ route('searchproductlist') }}" method="get" role="search" autocomplete="off">
                <span aria-hidden="true">🔍</span>
                <input type="search" id="searchAgent" name="searchAgent" value="{{ request('searchAgent') }}"
                       placeholder='Search for "chicken leg quarters"' aria-label="Search products">
                <button type="submit">Search</button>
            </form>
            <div id="search_list" role="listbox"></div>
        </div>

        <div class="mb-hdr-r">
            @guest
                @if (Route::has('login'))
                    <a class="mb-pill login" href="{{ route('login') }}">👤 Login</a>
                @endif
            @else
                <a class="mb-pill login" href="{{ $mbAccountUrl }}">👤 {{ \Illuminate\Support\Str::limit(Auth::user()->name, 14) }}</a>
            @endguest
            <a class="mb-pill cart" href="{{ route('cart') }}">🛒 Cart <span class="n">{{ $mbCartCount }}</span></a>
        </div>
    </div>
</header>

{{-- ===== Category chips ===== --}}
<nav class="mb-chips" aria-label="Categories">
    <div class="mb-wrap">
        <a class="mb-chip txt {{ request()->routeIs('index') || request()->routeIs('categorys') ? 'on' : '' }}" href="{{ route('categorys') }}">All</a>
        @foreach ($mbCats as $row)
            <a class="mb-chip {{ $mbActiveCat === $row->id ? 'on' : '' }}" href="{{ url('products', $row->id) }}">
                <img src="{{ asset('assets/img/category/' . $row->icon) }}" alt="" width="30" height="30" loading="lazy">{{ $row->name }}
            </a>
        @endforeach
    </div>
</nav>

