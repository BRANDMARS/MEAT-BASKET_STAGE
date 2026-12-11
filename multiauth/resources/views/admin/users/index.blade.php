@extends('layouts.adminapp')
@section('title', 'Users')

@section('content')
<div class="container">
    <div class="panel-header bg-primary-gradient"><div class="page-inner py-4"></div></div>
    <div class="page-inner mt--5">
        @if ($message = Session::get('success'))<div class="alert alert-success">{{ $message }}</div>@endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:12px">
                    <h4 class="card-title mb-0">Users <small class="text-muted">({{ $users->total() }})</small></h4>
                    <a href="{{ route('admin.users.managers.create') }}" class="btn btn-success btn-sm"><i class="fa fa-plus mr-1"></i> Add store manager</a>
                    <form method="get" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap align-items-center" style="gap:8px;flex:1;justify-content:flex-end;max-width:640px">
                        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search name, email or phone" style="flex:1;min-width:200px;width:auto">
                        <select name="type" class="form-control" style="width:auto;flex:none">
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search mr-1"></i> Search</button>
                        @if ($q !== '' || $type !== 'all')<a href="{{ route('admin.users.index') }}" class="btn btn-light">Clear</a>@endif
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm mb-admin-table" style="white-space:nowrap">
                        <thead class="table-light">
                            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Type</th><th>Orders</th><th>Last order</th><th>Joined</th><th class="text-right">Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                                @php $oc = $orderCounts[(string) $u->id] ?? null; @endphp
                                <tr style="cursor:pointer" onclick="if(!event.target.closest('a,button'))location.href='{{ route('admin.users.show', $u) }}'">
                                    <td>{{ $u->id }}</td>
                                    <td><a href="{{ route('admin.users.show', $u) }}" class="font-weight-bold">{{ $u->name }}</a></td>
                                    <td>{{ $u->email ?: '—' }}</td>
                                    <td>{{ $u->phone ?: '—' }}</td>
                                    <td>
                                        @php $badge = ['admin' => 'danger', 'manager' => 'warning', 'user' => 'info'][$u->type] ?? 'secondary'; @endphp
                                        <span class="badge badge-{{ $badge }}">{{ ucfirst($u->type) }}</span>
                                        @if ($u->type === 'manager')<small class="text-muted">· {{ $u->store->name ?? 'no store' }}</small>@endif
                                        @if ($u->signup_source === 'store')<span class="badge badge-dark">Walk-in</span>@endif
                                    </td>
                                    <td>{{ $oc->n ?? 0 }}</td>
                                    <td>{{ $oc && $oc->last_at ? \Carbon\Carbon::parse($oc->last_at)->format('d M Y') : '—' }}</td>
                                    <td>{{ $u->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="text-right"><a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-primary">View</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center text-muted py-4">No users found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">{{ $users->links('pagination::bootstrap-4') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('morescripts')
<style>.mb-admin-table th,.mb-admin-table td{padding:10px 12px!important;height:auto!important;vertical-align:middle}</style>
@endsection
