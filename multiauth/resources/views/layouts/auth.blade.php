{{-- Login, sign-up, password reset and email verification pages --}}
<!DOCTYPE html>
<html lang="en">
<head>
@include('partials.site-head')
    <link rel="stylesheet" href="{{ asset('assets/css/mb-theme.css') }}?v=2">
</head>
<body class="mb mb-auth">
    <aside class="auth-art">
        <a class="mb-brand" href="{{ url('/') }}"><img src="{{ $mbLogo }}" alt="" width="52" height="52">{{ $mbSiteName }}</a>
        <div class="auth-copy">
            <span class="badge">🚚 DELIVERY 6 PM – 9 PM</span>
            <h2>Fresh meat at your door, cut just how you like it</h2>
            <p>Sign in to order online, track your orders and save your details for faster checkout.</p>
        </div>
        <small>{{ collect($mbStores)->pluck('name')->join(' · ') }}, TX</small>
        <img class="big" src="{{ $mbLogo }}" alt="" width="340" height="340" aria-hidden="true">
    </aside>

    <main class="auth-box">
        <div class="auth-card">
            @if ($message = Session::get('success'))<div class="auth-alert ok" role="status">{{ $message }}</div>@endif
            @if ($message = Session::get('status'))<div class="auth-alert ok" role="status">{{ $message }}</div>@endif
            @if ($message = Session::get('error'))<div class="auth-alert bad" role="alert">{{ $message }}</div>@endif

            @yield('auth')

            <a class="auth-back" href="{{ url('/') }}">← Back to shop</a>
        </div>
    </main>

<script>
// Show / hide password
document.querySelectorAll('.js-eye').forEach(function (b) {
    b.addEventListener('click', function () {
        var i = b.parentNode.querySelector('input'), show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        b.textContent = show ? 'Hide' : 'Show';
        b.setAttribute('aria-pressed', show);
    });
});
// Switch between sign-in and sign-up panels (login page)
document.querySelectorAll('.js-show').forEach(function (a) {
    a.addEventListener('click', function (e) {
        e.preventDefault();
        var show = a.dataset.show;
        document.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== show; });
        var first = document.querySelector('[data-panel="' + show + '"] input:not([type=hidden])');
        if (first) first.focus({ preventScroll: true });
    });
});
if (location.hash === '#signup' && document.querySelector('[data-show="signup"]')) document.querySelector('[data-show="signup"]').click();
// Keep the focused field visible when the phone keyboard opens
document.querySelectorAll('.auth-card input').forEach(function (i) {
    i.addEventListener('focus', function () {
        if (window.innerWidth < 860) setTimeout(function () { i.scrollIntoView({ block: 'center', behavior: 'smooth' }); }, 300);
    });
});
// Prevent double submits
document.querySelectorAll('.auth-card form').forEach(function (f) {
    f.addEventListener('submit', function () { var b = f.querySelector('button[type=submit]'); if (b) { b.disabled = true; b.dataset.label = b.textContent; b.textContent = 'Please wait…'; } });
});
</script>
</body>
</html>
