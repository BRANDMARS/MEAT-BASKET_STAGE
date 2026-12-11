@extends('layouts.adminapp')
@section('title', 'Add store manager')

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        <div class="mb-3"><a href="{{ route('admin.users.index', ['type' => 'manager']) }}" class="btn btn-light btn-sm">&larr; Managers</a></div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Add store manager</h4></div>
                    <div class="card-body">
                        <p class="text-muted">A store manager signs in at <b>/login</b>, takes walk-in orders and sees only their own store's orders.</p>
                        @if ($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <form method="POST" action="{{ route('admin.users.managers.store') }}" autocomplete="off">
                            @csrf
                            <div class="form-group px-0">
                                <label for="store_id">Store <span class="text-danger">*</span></label>
                                <select id="store_id" name="store_id" class="form-control" required>
                                    <option value="">Choose a store…</option>
                                    @foreach ($stores as $s)
                                        <option value="{{ $s->id }}" @selected((string) old('store_id') === (string) $s->id)>{{ $s->name }} — {{ $s->full_address }}{{ $s->is_active ? '' : ' (inactive)' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group px-0">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input id="name" name="name" value="{{ old('name') }}" class="form-control" required maxlength="191">
                            </div>
                            <div class="form-group px-0">
                                <label for="email">Email (used to sign in) <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required maxlength="191">
                            </div>
                            <div class="form-group px-0">
                                <label for="phone">Phone <span class="text-muted">(optional)</span></label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" maxlength="30">
                            </div>
                            <div class="form-group px-0">
                                <label for="new-password">Password <span class="text-danger">*</span></label>
                                <input type="password" id="new-password" name="password" class="form-control" minlength="8" required autocomplete="new-password">
                                <div class="d-flex mt-2" style="gap:8px">
                                    <button type="button" class="btn btn-sm btn-light border" id="pw-show">Show</button>
                                    <button type="button" class="btn btn-sm btn-light border" id="pw-gen">Generate strong password</button>
                                </div>
                            </div>
                            <div class="form-group px-0">
                                <label for="new-password-confirm">Confirm password <span class="text-danger">*</span></label>
                                <input type="password" id="new-password-confirm" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Create store manager</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('morescripts')
<script>
(function () {
    var pw = document.getElementById('new-password'), pc = document.getElementById('new-password-confirm');
    document.getElementById('pw-show').addEventListener('click', function () {
        var t = pw.type === 'password' ? 'text' : 'password'; pw.type = t; pc.type = t; this.textContent = t === 'text' ? 'Hide' : 'Show';
    });
    document.getElementById('pw-gen').addEventListener('click', function () {
        var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789@#%*!', out = '', a = new Uint32Array(14);
        crypto.getRandomValues(a); a.forEach(function (n) { out += chars[n % chars.length]; });
        pw.value = pc.value = out; pw.type = pc.type = 'text'; document.getElementById('pw-show').textContent = 'Hide';
    });
})();
</script>
@endsection
