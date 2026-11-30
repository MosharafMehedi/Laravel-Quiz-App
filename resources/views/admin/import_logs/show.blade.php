@extends('layouts.admin')

@section('title', 'Import Log Detail')
@section('page_title', 'Import Log #' . $importLog->id)

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.import-logs.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Logs
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">Source</h6>
                <div class="fw-bold">{{ $importLog->source->name ?? '—' }}</div>
                <small class="text-muted"><code>{{ $importLog->source->fullUrl() ?? '' }}</code></small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">Status</h6>
                <span class="badge bg-{{ $importLog->status === 'success' ? 'success' : ($importLog->status === 'running' ? 'warning' : 'danger') }}-subtle fs-6">
                    {{ ucfirst($importLog->status) }}
                </span>
                @if($importLog->error_message)
                    <div class="alert alert-danger mt-2 small mb-0">{{ $importLog->error_message }}</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">Triggered By</h6>
                <div class="fw-bold">{{ ucfirst($importLog->triggered_by) }}</div>
                @if($importLog->user)
                    <small class="text-muted">{{ $importLog->user->name }}</small>
                @endif
                <br><small class="text-muted">Duration: {{ $importLog->duration_seconds }}s</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Counts</h5></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Entity</th><th>Created</th><th>Skipped</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Categories</td>
                    <td><strong class="text-success">{{ $importLog->categories_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->categories_skipped }}</strong></td>
                </tr>
                <tr>
                    <td>Levels</td>
                    <td><strong class="text-success">{{ $importLog->levels_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->levels_skipped }}</strong></td>
                </tr>
                <tr>
                    <td>Questions</td>
                    <td><strong class="text-success">{{ $importLog->questions_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->questions_skipped }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="text-muted small">
            Started: {{ $importLog->started_at?->format('d M, Y H:i:s') }} |
            Completed: {{ $importLog->completed_at?->format('d M, Y H:i:s') }}
        </div>
    </div>
</div>

@endsection