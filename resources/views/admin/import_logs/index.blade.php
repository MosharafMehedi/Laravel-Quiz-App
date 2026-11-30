@extends('layouts.admin')

@section('title', 'Import Logs')
@section('page_title', 'Import Logs')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Import History</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="source_id" class="form-select">
                    <option value="">All Sources</option>
                    @foreach($sources as $s)
                        <option value="{{ $s->id }}" {{ request('source_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="running" {{ request('status') === 'running' ? 'selected' : '' }}>Running</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('admin.import-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Source</th>
                        <th>Triggered By</th>
                        <th>Status</th>
                        <th>Categories</th>
                        <th>Levels</th>
                        <th>Questions</th>
                        <th>Duration</th>
                        <th>Started</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->source->name ?? '—' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ ucfirst($log->triggered_by) }}
                                </span>
                                @if($log->user)
                                    <br><small class="text-muted">{{ $log->user->name }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $log->status === 'success' ? 'success' : ($log->status === 'running' ? 'warning' : 'danger') }}-subtle">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-success">{{ $log->categories_created }}</span>
                                / <span class="text-secondary">{{ $log->categories_skipped }}</span>
                            </td>
                            <td>
                                <span class="text-success">{{ $log->levels_created }}</span>
                                / <span class="text-secondary">{{ $log->levels_skipped }}</span>
                            </td>
                            <td>
                                <span class="text-success">{{ $log->questions_created }}</span>
                                / <span class="text-secondary">{{ $log->questions_skipped }}</span>
                            </td>
                            <td>{{ $log->duration_seconds }}s</td>
                            <td><small>{{ $log->started_at?->format('d M, Y H:i') }}</small></td>
                            <td>
                                <a href="{{ route('admin.import-logs.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-muted py-4">No logs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>

@endsection