@extends('layouts.admin')

@section('title', 'Users')
@section('page_title', 'Users')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold">All Users</h5>
            <small class="text-muted">Total: {{ $users->total() }}</small>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Add User
        </a>
    </div>

    <div class="card-body">
        {{-- Filter --}}
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Search by name, email or phone...">
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th width="100">Role</th>
                        <th width="100">Attempts</th>
                        <th width="100">Status</th>
                        <th width="180" class="text-end">Actions</th>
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
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ $u->quiz_attempts_count }}
                                </span>
                            </td>
                            <td>
                                @if($u->status)
                                    <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Banned</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.show', $u) }}"
                                   class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $u) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @unless($u->isAdmin())
                                    <form action="{{ route('admin.users.toggleStatus', $u) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Change this user\'s status?');">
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
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

@endsection