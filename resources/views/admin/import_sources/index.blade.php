@extends('layouts.admin')

@section('title', 'Import Sources')
@section('page_title', 'Import Sources')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="mb-0 fw-bold">Import Sources</h5>
            <small class="text-muted">External APIs যেখান থেকে কুইজ ডেটা আসবে</small>
        </div>
        <a href="{{ route('admin.import-sources.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Source
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Last Synced</th>
                        <th>Last Result</th>
                        <th width="220" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sources as $s)
                        <tr>
                            <td>{{ $s->id }}</td>
                            <td class="fw-semibold">{{ $s->name }}</td>
                            <td><code class="small">{{ $s->fullUrl() }}</code></td>
                            <td>
                                <span class="badge bg-{{ $s->status ? 'success' : 'secondary' }}-subtle text-{{ $s->status ? 'success' : 'secondary' }}-emphasis">
                                    {{ $s->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                @if($s->last_synced_at)
                                    <small>{{ $s->last_synced_at->format('d M, Y H:i') }}</small>
                                @else
                                    <small class="text-muted">Never</small>
                                @endif
                            </td>
                            <td>
                                @if($s->last_status)
                                    <span class="badge bg-{{ $s->last_status === 'success' ? 'success' : 'danger' }}-subtle">
                                        {{ ucfirst($s->last_status) }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.import-sources.run', $s) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Run import now?')">
                                        <i class="bi bi-play-fill"></i> Import
                                    </button>
                                </form>
                                <a href="{{ route('admin.import-sources.edit', $s) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.import-sources.destroy', $s) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this source?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            কোনো source নেই। Add Source দিয়ে শুরু করুন।
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        

        <div class="mt-3">{{ $sources->links() }}</div>
    </div>
</div>

@endsection