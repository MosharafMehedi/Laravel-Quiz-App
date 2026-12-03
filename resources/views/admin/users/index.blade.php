@extends('layouts.admin')

@section('title', __('messages.users'))
@section('page_title', __('messages.users'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold">{{ __('messages.users') }}</h5>
            <small class="text-muted">{{ __('messages.total') }}: {{ $users->total() }}</small>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> {{ __('messages.add_user') }}
        </a>
    </div>

    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="{{ __('messages.search') }}...">
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.role') }}</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.status') }}</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i> {{ __('messages.filter') }}</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th width="100">{{ __('messages.role') }}</th>
                        <th width="100">{{ __('messages.attempts') }}</th>
                        <th width="100">{{ __('messages.status') }}</th>
                        <th width="180" class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->phone ?? '—' }}</td>
                            <td>
                                @if($u->isAdmin())
                                    <span class="badge bg-danger-subtle text-danger-emphasis">Admin</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary-emphasis">User</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $u->quiz_attempts_count }}</span>
                            </td>
                            <td>
                                @if($u->status)
                                    <span class="badge bg-success-subtle text-success-emphasis">{{ __('messages.active') }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Banned</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-outline-primary" title="{{ __('messages.view') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('messages.edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @unless($u->isAdmin())
                                    <form action="{{ route('admin.users.toggleStatus', $u) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('?');">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-{{ $u->status ? 'warning' : 'success' }}"
                                                title="{{ $u->status ? 'Ban' : 'Unban' }}">
                                            <i class="bi bi-{{ $u->status ? 'slash-circle' : 'check-circle' }}"></i>
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ __('messages.no_data') }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $users->links() }}</div>
    </div>
</div>

@endsection