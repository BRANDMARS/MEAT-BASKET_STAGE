@extends('layouts.adminapp')
@section('title', 'User: ' . $user->name)

@php
    $statusBadge = [1 => 'warning', 2 => 'info', 3 => 'success', 0 => 'danger'];
@endphp

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        @if ($message = Session::get('success'))<div class="alert alert-success">{{ $message }}</div>@endif

        <div class="mb-3"><a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">&larr; All users</a></div>

        <div class="row">
            {{-- ===== Profile ===== --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-1 font-weight-bold">{{ $user->name }}</h4>
                        @php $badge = ['admin' => 'danger', 'manager' => 'warning', 'user' => 'info'][$user->type] ?? 'secondary'; @endphp
                        <span class="badge badge-{{ $badge }}">{{ ucfirst($user->type) }}</span>
                        @if ($user->signup_source === 'store')<span class="badge badge-dark">Walk-in customer</span>@endif
                        <dl class="mt-3 mb-0">
                            <dt>Email</dt><dd>@if ($user->email)<a href="mailto:{{ $user->email }}">{{ $user->email }}</a>@else — <small class="text-muted">(no email: can't sign in online yet)</small>@endif</dd>
                            @if ($user->type === 'manager')<dt>Store</dt><dd>{{ $user->store ? $user->store->name . ' store' : 'Not assigned' }}</dd>@endif
                            <dt>Phone</dt><dd>@if ($user->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $user->phone) }}">{{ $user->phone }}</a>@else — @endif</dd>
                            <dt>Saved address</dt><dd style="white-space:pre-line">{{ $user->address ?: '—' }}</dd>
                            <dt>Joined</dt><dd>{{ $user->created_at?->format('d M Y') ?? '—' }}</dd>
                            <dt>Orders</dt><dd>{{ $orders->count() }} · ${{ number_format($totalSpent, 2) }} total</dd>
                        </dl>
                    </div>
                </div>

                {{-- ===== Store (managers only) ===== --}}
                @if ($user->type === 'manager')
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">Store</h4></div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.users.store', $user) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-group px-0">
                                    <label for="store_id">Works at</label>
                                    <select id="store_id" name="store_id" class="form-control">
                                        <option value="">Not assigned (can't take walk-in orders)</option>
                                        @foreach ($stores as $s)
                                            <option value="{{ $s->id }}" @selected((int) $user->store_id === $s->id)>{{ $s->name }}{{ $s->is_active ? '' : ' (inactive)' }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Walk-in orders this manager creates are saved under this store, and they only see this store's orders.</small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Save store</button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- ===== Reset password ===== --}}
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Change password</h4></div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <form method="POST" action="{{ route('admin.users.password', $user) }}" autocomplete="off">
                            @csrf
                            @method('PUT')
                            <div class="form-group px-0">
                                <label for="new-password">New password</label>
                                <input type="password" id="new-password" name="password" class="form-control" minlength="8" required autocomplete="new-password">
                                <div class="d-flex mt-2" style="gap:8px">
                                    <button type="button" class="btn btn-sm btn-light border" id="pw-show">Show</button>
                                    <button type="button" class="btn btn-sm btn-light border" id="pw-gen" title="Generate a strong password">Generate strong password</button>
                                </div>
                                <small class="form-text text-muted">At least 8 characters. Saved as a secure (bcrypt) hash.</small>
                            </div>
                            <div class="form-group px-0">
                                <label for="new-password-confirm">Confirm new password</label>
                                <input type="password" id="new-password-confirm" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-danger btn-block">Update password</button>
                            <small class="form-text text-muted mt-2">Also signs the user out of "remember me" sessions on other devices.</small>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ===== Orders ===== --}}
            <div class="col-lg-8">
                @if ($user->type === 'manager')
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">Store orders created by {{ $user->name }} <small class="text-muted">(latest 20)</small></h4></div>
                        <div class="card-body">
                            @if ($createdOrders->isEmpty())
                                <p class="text-muted mb-0">No walk-in orders yet.</p>
                            @else
                                <div class="table-responsive"><table class="table table-sm mb-0" style="white-space:nowrap">
                                    <thead><tr><th>Order</th><th>Date</th><th>Store</th><th>Customer</th><th>Coupon</th><th class="text-right">Total</th><th>Status</th></tr></thead>
                                    <tbody>
                                    @foreach ($createdOrders as $co)
                                        <tr>
                                            <td><a href="{{ route('orders.edit', $co->id) }}">#MBI{{ $co->id }}</a></td>
                                            <td>{{ $co->bookingtime ? \Carbon\Carbon::parse($co->bookingtime)->format('d M Y, g:i A') : '—' }}</td>
                                            <td>{{ $co->store_name }}</td>
                                            <td>{{ $co->name }}</td>
                                            <td>{{ $co->coupon_code ?: '—' }}</td>
                                            <td class="text-right">${{ number_format((float) $co->amount, 2) }}</td>
                                            <td><span class="badge badge-{{ $statusBadge[(int) $co->status] ?? 'secondary' }}">{{ $co->status_label }}</span></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table></div>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Order history ({{ $orders->count() }})</h4></div>
                    <div class="card-body">
                        @forelse ($orders as $o)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap:8px">
                                    <div>
                                        <b>Order #MBI{{ $o->id }}</b>
                                        <span class="badge badge-{{ $statusBadge[(int) $o->status] ?? 'secondary' }} ml-1">{{ $o->status_label }}</span>
                                        <span class="badge badge-{{ $o->is_store_order ? 'dark' : 'primary' }}">{{ $o->source_label }}</span>
                                        <div class="text-muted small">Placed {{ $o->bookingtime ? \Carbon\Carbon::parse($o->bookingtime)->format('d M Y, g:i A') : '—' }} · Slot {{ $o->timing ?: '—' }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="h5 mb-1">${{ number_format((float) $o->amount, 2) }}</div>
                                        <a href="{{ route('orders.edit', $o->id) }}" class="btn btn-sm btn-primary">Open order</a>
                                    </div>
                                </div>
                                <div class="row small mt-2">
                                    <div class="col-md-6">
                                        <b>Store:</b> {{ $o->store_name ?: 'Meat Basket (before store selection)' }}
                                        @if ($o->store_phone)<br>📞 {{ $o->store_phone }}@endif
                                        @if ($o->is_store_order)<br><b>Created by:</b> {{ $o->created_by_name ?: '—' }}@endif
                                        @if ($o->coupon_code)<br><b>Coupon:</b> {{ $o->coupon_code }} (−${{ number_format((float) $o->discount, 2) }})@endif
                                    </div>
                                    <div class="col-md-6">
                                        <b>{{ $o->is_store_order ? 'In store' : 'Delivery address' }}:</b> {{ $o->is_store_order ? 'bought at the counter' : ($o->delivery_address ?: '—') }}
                                        @if ($o->phone)<br>Customer phone: {{ $o->phone }}@endif
                                    </div>
                                </div>
                                @if (isset($items[(string) $o->id]))
                                    <table class="table table-sm mb-0 mt-2">
                                        <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-right">Price</th><th class="text-right">Total</th></tr></thead>
                                        <tbody>
                                            @foreach ($items[(string) $o->id] as $it)
                                                <tr>
                                                    <td>{{ $productNames[$it->pid] ?? ('Product #' . $it->pid) }}</td>
                                                    <td class="text-center">{{ $it->count }}</td>
                                                    <td class="text-right">${{ number_format((float) $it->amount, 2) }}</td>
                                                    <td class="text-right">${{ number_format((float) $it->totalamount, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                                @if ($o->note)<div class="small mt-2"><b>Note to butcher:</b> {{ $o->note }}</div>@endif
                            </div>
                        @empty
                            <p class="text-muted mb-0">This user hasn't placed any orders yet.</p>
                        @endforelse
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
