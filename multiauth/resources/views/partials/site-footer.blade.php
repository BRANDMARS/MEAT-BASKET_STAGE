{{-- ===== Footer ===== --}}
<footer class="mb-footer">
    <div class="mb-wrap">
        <div class="cols">
            <div>
                <a class="mb-brand" href="{{ url('/') }}"><img src="{{ $mbLogo }}" alt="" width="52" height="52" loading="lazy">{{ $mbSiteName }}</a>
                <p style="margin-top:10px">Fresh &amp; tender meat, seafood and dairy. Stores in Irving &amp; Frisco, TX. Delivery 6 PM – 9 PM.</p>
                @if (!empty($Siteinfo->email))
                    <p style="margin:0">✉️ <a href="mailto:{{ $Siteinfo->email }}">{{ $Siteinfo->email }}</a></p>
                @endif
            </div>
            <div>
                <h4>Categories</h4>
                <ul>
                    @foreach ($mbCats->take(6) as $row)
                        <li><a href="{{ url('products', $row->id) }}">{{ $row->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ url('about') }}">About Us</a></li>
                    <li><a href="{{ url('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('cart') }}">Your Cart</a></li>
                    @guest<li><a href="{{ route('login') }}">Login / Sign up</a></li>@endguest
                </ul>
            </div>
            <div>
                <h4>Our stores</h4>
                <ul>
                    @foreach ($mbStores as $s)
                        <li><b style="color:var(--mb-ink)">{{ $s['name'] }}</b> · <a href="tel:{{ preg_replace('/\D/', '', $s['phone']) }}">{{ $s['phone'] }}</a><br>{{ $s['line1'] }}, {{ $s['line2'] }}</li>
                    @endforeach
                    <li>🚚 Delivery 6 PM – 9 PM</li>
                </ul>
            </div>
        </div>
        <div class="bottom">
            <span>Copyright © {{ date('Y') }} {{ $mbSiteName }}. All Rights Reserved.</span>
            <span class="soc">
                @if (!empty($Siteinfo->fb))<a href="{{ $Siteinfo->fb }}" target="_blank" rel="noopener">Facebook</a>@endif
                @if (!empty($Siteinfo->instra))<a href="{{ $Siteinfo->instra }}" target="_blank" rel="noopener">Instagram</a>@endif
                @if (!empty($Siteinfo->pintrest))<a href="{{ $Siteinfo->pintrest }}" target="_blank" rel="noopener">YouTube</a>@endif
            </span>
        </div>
    </div>
</footer>

{{-- ===== Mobile bottom bar ===== --}}
<nav class="mb-tabbar" aria-label="Quick links">
    <a href="{{ url('/') }}" class="{{ request()->routeIs('index') ? 'on' : '' }}"><i>🏠</i>Home</a>
    <a href="{{ route('categorys') }}" class="{{ request()->routeIs('categorys') || request()->routeIs('products') ? 'on' : '' }}"><i>🗂️</i>Categories</a>
    <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') || request()->routeIs('checkout') ? 'on' : '' }}"><i>🛒</i>Cart @if ($mbCartCount)<span class="n">{{ $mbCartCount }}</span>@endif</a>
    @guest
        <a href="{{ route('login') }}"><i>👤</i>Login</a>
    @else
        <a href="{{ $mbAccountUrl }}" class="{{ request()->routeIs('home') || request()->routeIs('user.*') ? 'on' : '' }}"><i>👤</i>Account</a>
    @endguest
</nav>

{{-- ===== Flash message ===== --}}
@if ($message = Session::get('success'))
    <div class="mb-toast" role="status">✅ {{ $message }} @if (str_contains(strtolower($message), 'cart') && !request()->routeIs('cart'))<a href="{{ route('cart') }}">View cart →</a>@endif</div>
@endif
@if ($message = Session::get('error'))
    <div class="mb-toast err" role="alert">⚠️ {{ $message }}</div>
@endif

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
(function () {
    // Hide the flash toast after a few seconds
    document.querySelectorAll('.mb-toast').forEach(function (t) {
        setTimeout(function () { t.style.transition = 'opacity .3s'; t.style.opacity = 0; setTimeout(function () { t.remove(); }, 300); }, 4000);
    });

    // Live search suggestions
    var input = document.getElementById('searchAgent'), list = document.getElementById('search_list'), timer, last = '';
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.trim();
        clearTimeout(timer);
        if (q.length < 2) { list.style.display = 'none'; list.innerHTML = ''; return; }
        timer = setTimeout(function () {
            last = q;
            fetch('{{ route('searchproduct') }}?search=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.text(); })
                .then(function (html) { if (q !== last) return; list.innerHTML = html; list.style.display = html ? 'block' : 'none'; });
        }, 200);
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('.mb-search')) list.style.display = 'none'; });
    input.addEventListener('focus', function () { if (list.innerHTML) list.style.display = 'block'; });
    input.addEventListener('keydown', function (e) { if (e.key === 'Escape') list.style.display = 'none'; });
})();
</script>
