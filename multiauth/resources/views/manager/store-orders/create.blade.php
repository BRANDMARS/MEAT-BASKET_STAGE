@extends('layouts.managerapp')
@section('title', 'New walk-in order')

@section('content')
<div class="container">
<div class="page-inner">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px">
        <div>
            <h3 class="fw-bold mb-0">New walk-in order</h3>
            <small class="text-muted">{{ $store->name }} store · saved as a <b>Store Purchase</b> by {{ Auth::user()->name }}</small>
        </div>
        <a href="{{ route('manager.store-orders.index') }}" class="btn btn-light btn-sm">&larr; Store orders</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><b>Please fix the following:</b>
            <ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('manager.store-orders.store') }}" id="walkin-form" autocomplete="off" novalidate>
        @csrf
        <div class="row">
            <div class="col-lg-8">
                {{-- ===== Customer ===== --}}
                <div class="card">
                    <div class="card-header"><h4 class="card-title">1. Customer</h4></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="customer_phone">Phone number <span class="text-danger">*</span></label>
                                <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control @error('customer_phone') is-invalid @enderror" placeholder="e.g. 469-555-0123" required maxlength="30" autofocus>
                                <small class="form-text" id="lookup-status" aria-live="polite">Type the phone number first — we'll check if they are already a customer.</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="customer_name">Name <span class="text-danger">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" required maxlength="191">
                            </div>
                            <div class="col-md-6 form-group" id="email-group">
                                <label for="customer_email">Email <span class="text-muted">(optional)</span></label>
                                <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" class="form-control @error('customer_email') is-invalid @enderror" maxlength="191">
                                <small class="form-text text-muted">With an email, the customer can later sign in online using "Forgot password".</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===== Items ===== --}}
                <div class="card">
                    <div class="card-header"><h4 class="card-title">2. Items</h4></div>
                    <div class="card-body">
                        <div class="form-group px-0 position-relative">
                            <label for="product-search">Add product</label>
                            <input type="search" id="product-search" class="form-control" placeholder="Search products by name…" autocomplete="off" aria-controls="product-results">
                            <div id="product-results" class="list-group shadow-sm" role="listbox" style="position:absolute;z-index:20;left:0;right:0;max-height:280px;overflow:auto;display:none"></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 wi-table">
                                <thead><tr><th>Product</th><th class="text-right">Price</th><th style="width:120px">Qty</th><th class="text-right">Total</th><th></th></tr></thead>
                                <tbody id="lines"><tr class="empty"><td colspan="5" class="text-center text-muted py-4">No items yet. Search above to add products.</td></tr></tbody>
                            </table>
                        </div>
                        @error('items')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ===== Coupon ===== --}}
                <div class="card">
                    <div class="card-header"><h4 class="card-title">3. Coupon &amp; discount <small class="text-muted">(optional)</small></h4></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5 form-group">
                                <label for="coupon_code">Coupon number</label>
                                <input type="text" id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" class="form-control text-uppercase @error('coupon_code') is-invalid @enderror" maxlength="50" placeholder="e.g. MB2026-0457">
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="discount_type">Discount</label>
                                <select id="discount_type" name="discount_type" class="form-control">
                                    <option value="amount" @selected(old('discount_type', 'amount') === 'amount')>$ amount</option>
                                    <option value="percent" @selected(old('discount_type') === 'percent')>% of subtotal</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="discount_value">Discount value</label>
                                <input type="number" id="discount_value" name="discount_value" value="{{ old('discount_value') }}" class="form-control @error('discount_value') is-invalid @enderror" min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                        <small class="text-muted">The coupon number is saved with the order and printed on the receipt.</small>
                    </div>
                </div>
            </div>

            {{-- ===== Summary ===== --}}
            <div class="col-lg-4">
                <div class="card" style="position:sticky;top:80px">
                    <div class="card-header"><h4 class="card-title">Summary</h4></div>
                    <div class="card-body">
                        <dl class="wi-sum mb-3">
                            <dt>Subtotal</dt><dd id="sum-sub">$0.00</dd>
                            <dt>Discount <span id="sum-coupon" class="text-muted small"></span></dt><dd id="sum-disc">−$0.00</dd>
                            <dt class="h5 mb-0">Total</dt><dd class="h5 mb-0" id="sum-total">$0.00</dd>
                        </dl>
                        <div id="disc-warn" class="text-danger small mb-2" style="display:none"></div>

                        <div class="form-group px-0">
                            <label>Order status</label>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="st-completed" name="status" value="completed" class="custom-control-input" @checked(old('status', 'completed') === 'completed')>
                                <label class="custom-control-label" for="st-completed">Paid &amp; handed over (Completed)</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="st-pending" name="status" value="pending" class="custom-control-input" @checked(old('status') === 'pending')>
                                <label class="custom-control-label" for="st-pending">To prepare (Pending)</label>
                            </div>
                        </div>
                        <div class="form-group px-0">
                            <label for="note">Note <span class="text-muted">(optional)</span></label>
                            <textarea id="note" name="note" rows="2" class="form-control" maxlength="1000" placeholder="Cut, cleaning, pickup time…">{{ old('note') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-block btn-lg" id="submit-btn"><i class="fa fa-check mr-1"></i> Save order</button>
                        <small class="form-text text-muted text-center">Prices are checked again when the order is saved.</small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
</div>
@endsection

@section('morescripts')
<style>
    .wi-sum{display:grid;grid-template-columns:1fr auto;gap:6px 12px;margin:0}
    .wi-sum dd{margin:0;text-align:right;font-variant-numeric:tabular-nums}
    .wi-table td,.wi-table th{vertical-align:middle!important;padding:8px 10px!important;height:auto!important}
    .wi-table input{max-width:110px}
    #product-results .list-group-item{cursor:pointer;display:flex;justify-content:space-between;gap:10px}
    #product-results .list-group-item.active{background:#1572e8;color:#fff}
</style>
<script>
(function () {
    var PRODUCTS = @json($products);
    var OLD_ITEMS = @json(array_values(old('items', [])));
    var LOOKUP_URL = @json(route('manager.customers.lookup'));
    var byId = {}; PRODUCTS.forEach(function (p) { byId[p.id] = p; });

    var lines = document.getElementById('lines'), search = document.getElementById('product-search'),
        results = document.getElementById('product-results'), idx = 0;

    function money(n) { return '$' + (Math.round(n * 100) / 100).toFixed(2); }
    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

    // ----- Lines -----
    function addLine(pid, qty) {
        var p = byId[pid]; if (!p) return;
        var existing = lines.querySelector('tr[data-pid="' + pid + '"]');
        if (existing) { var q = existing.querySelector('.qty'); q.value = (parseFloat(q.value || 0) + (qty || 1)).toFixed(2).replace(/\.00$/, ''); recalc(); q.focus(); return; }
        var empty = lines.querySelector('.empty'); if (empty) empty.remove();
        var i = idx++, tr = document.createElement('tr');
        tr.dataset.pid = pid;
        tr.innerHTML = '<td><b>' + esc(p.name) + '</b>' + (p.unit ? ' <small class="text-muted">/ ' + esc(p.unit) + '</small>' : '') +
            '<input type="hidden" name="items[' + i + '][product_id]" value="' + p.id + '"></td>' +
            '<td class="text-right">' + money(p.price) + '</td>' +
            '<td><input type="number" class="form-control form-control-sm qty" name="items[' + i + '][quantity]" value="' + (qty || 1) + '" min="0.01" step="0.01" required aria-label="Quantity of ' + esc(p.name) + '"></td>' +
            '<td class="text-right line-total"></td>' +
            '<td class="text-right"><button type="button" class="btn btn-link btn-sm text-danger p-0 remove" aria-label="Remove ' + esc(p.name) + '">✕</button></td>';
        lines.appendChild(tr); recalc();
    }
    lines.addEventListener('input', recalc);
    lines.addEventListener('click', function (e) {
        if (!e.target.closest('.remove')) return;
        e.target.closest('tr').remove();
        if (!lines.querySelector('tr')) lines.innerHTML = '<tr class="empty"><td colspan="5" class="text-center text-muted py-4">No items yet. Search above to add products.</td></tr>';
        recalc();
    });

    // ----- Totals -----
    var dType = document.getElementById('discount_type'), dVal = document.getElementById('discount_value'), coupon = document.getElementById('coupon_code');
    function recalc() {
        var sub = 0;
        lines.querySelectorAll('tr[data-pid]').forEach(function (tr) {
            var p = byId[tr.dataset.pid], q = parseFloat(tr.querySelector('.qty').value) || 0, t = Math.round(p.price * q * 100) / 100;
            tr.querySelector('.line-total').textContent = money(t); sub += t;
        });
        var v = parseFloat(dVal.value) || 0, disc = dType.value === 'percent' ? sub * Math.min(v, 100) / 100 : v;
        disc = Math.round(disc * 100) / 100;
        var warn = document.getElementById('disc-warn'), msg = '';
        if (disc > sub) msg = 'Discount is more than the subtotal.';
        else if (disc > 0 && !coupon.value.trim()) msg = 'Enter the coupon number for this discount.';
        warn.textContent = msg; warn.style.display = msg ? '' : 'none';
        document.getElementById('sum-sub').textContent = money(sub);
        document.getElementById('sum-disc').textContent = '−' + money(Math.min(disc, sub));
        document.getElementById('sum-coupon').textContent = coupon.value.trim() ? '(' + coupon.value.trim().toUpperCase() + ')' : '';
        document.getElementById('sum-total').textContent = money(Math.max(sub - disc, 0));
    }
    [dType, dVal, coupon].forEach(function (el) { el.addEventListener('input', recalc); el.addEventListener('change', recalc); });

    // ----- Product search -----
    var active = -1;
    function showResults() {
        var term = search.value.trim().toLowerCase();
        var list = PRODUCTS.filter(function (p) { return !term || p.name.toLowerCase().indexOf(term) !== -1; }).slice(0, 30);
        active = list.length ? 0 : -1;
        results.innerHTML = list.length ? list.map(function (p, i) {
            return '<div class="list-group-item list-group-item-action' + (i === 0 ? ' active' : '') + '" role="option" data-pid="' + p.id + '"><span>' + esc(p.name) +
                (p.unit ? ' <small>/ ' + esc(p.unit) + '</small>' : '') + '</span><b>' + money(p.price) + '</b></div>';
        }).join('') : '<div class="list-group-item text-muted">No products match.</div>';
        results.style.display = '';
    }
    function pick(pid) { addLine(pid, 1); search.value = ''; results.style.display = 'none'; search.focus(); }
    search.addEventListener('input', showResults);
    search.addEventListener('focus', showResults);
    search.addEventListener('keydown', function (e) {
        var items = results.querySelectorAll('[data-pid]');
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault(); if (!items.length) return;
            active = (active + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
            items.forEach(function (el, i) { el.classList.toggle('active', i === active); });
            items[active].scrollIntoView({block: 'nearest'});
        } else if (e.key === 'Enter') {
            e.preventDefault(); if (items[active]) pick(items[active].dataset.pid);
        } else if (e.key === 'Escape') { results.style.display = 'none'; }
    });
    results.addEventListener('mousedown', function (e) { var it = e.target.closest('[data-pid]'); if (it) { e.preventDefault(); pick(it.dataset.pid); } });
    search.addEventListener('blur', function () { setTimeout(function () { results.style.display = 'none'; }, 100); });

    // ----- Customer lookup by phone -----
    var phone = document.getElementById('customer_phone'), nameEl = document.getElementById('customer_name'),
        status = document.getElementById('lookup-status'), timer, lastDigits = '';
    function lookup() {
        var digits = phone.value.replace(/\D/g, '');
        if (digits.length === 11 && digits[0] === '1') digits = digits.slice(1);
        if (digits.length < 7) { status.className = 'form-text text-muted'; status.textContent = 'Type the phone number first — we\'ll check if they are already a customer.'; lastDigits = ''; return; }
        if (digits === lastDigits) return; lastDigits = digits;
        status.className = 'form-text text-muted'; status.textContent = 'Checking…';
        fetch(LOOKUP_URL + '?phone=' + encodeURIComponent(phone.value), {headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'})
            .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
            .then(function (res) {
                if (res.found) {
                    var c = res.customer;
                    status.className = 'form-text text-success';
                    status.innerHTML = '✓ Existing customer: <b>' + esc(c.name) + '</b> · ' + c.orders + ' order' + (c.orders === 1 ? '' : 's') + (c.since ? ' · since ' + esc(c.since) : '') + '. This order will be added to their account.';
                    if (!nameEl.value.trim()) nameEl.value = c.name;
                } else {
                    status.className = 'form-text text-primary';
                    status.textContent = 'New customer — an account will be created with this name and phone when you save.';
                }
            })
            .catch(function () { status.className = 'form-text text-muted'; status.textContent = 'Could not check right now; the order can still be saved.'; lastDigits = ''; });
    }
    phone.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(lookup, 400); });
    phone.addEventListener('blur', lookup);

    // ----- Submit guard -----
    document.getElementById('walkin-form').addEventListener('submit', function (e) {
        if (!lines.querySelector('tr[data-pid]')) { e.preventDefault(); search.focus(); alertMsg('Add at least one product.'); return; }
        var btn = document.getElementById('submit-btn'); btn.disabled = true; btn.textContent = 'Saving…';
    });
    function alertMsg(m) { var w = document.getElementById('disc-warn'); w.textContent = m; w.style.display = ''; }

    // Restore after a validation error
    OLD_ITEMS.forEach(function (it) { if (it && it.product_id) addLine(String(it.product_id), parseFloat(it.quantity) || 1); });
    if (phone.value) lookup();
    recalc();
})();
</script>
@endsection
