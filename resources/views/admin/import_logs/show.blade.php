@extends('layouts.admin')

@section('title', __('messages.import_logs') . ' #' . $importLog->id)
@section('page_title', __('messages.import_logs') . ' #' . $importLog->id)

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.import-logs.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('messages.back') }}
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">{{ __('messages.import_sources') }}</h6>
                <div class="fw-bold">{{ $importLog->source->name ?? '—' }}</div>
                <small class="text-muted"><code>{{ $importLog->source->fullUrl() ?? '' }}</code></small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">{{ __('messages.status') }}</h6>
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
                <h6 class="text-muted small">{{ __('messages.actions') }}</h6>
                <div class="fw-bold">{{ ucfirst($importLog->triggered_by) }}</div>
                @if($importLog->user)
                    <small class="text-muted">{{ $importLog->user->name }}</small>
                @endif
                <br><small class="text-muted">{{ __('messages.duration') }}: {{ $importLog->duration_seconds }}s</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">{{ __('messages.total') }}</h5></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.add') }}</th>
                    <th>{{ __('messages.skip') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ __('messages.categories') }}</td>
                    <td><strong class="text-success">{{ $importLog->categories_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->categories_skipped }}</strong></td>
                </tr>
                <tr>
                    <td>{{ __('messages.levels') }}</td>
                    <td><strong class="text-success">{{ $importLog->levels_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->levels_skipped }}</strong></td>
                </tr>
                <tr>
                    <td>{{ __('messages.questions') }}</td>
                    <td><strong class="text-success">{{ $importLog->questions_created }}</strong></td>
                    <td><strong class="text-secondary">{{ $importLog->questions_skipped }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="text-muted small">
            {{ __('messages.date') }}: {{ $importLog->started_at?->format('d M, Y H:i:s') }} |
            {{ __('messages.completed') }}: {{ $importLog->completed_at?->format('d M, Y H:i:s') }}
        </div>
    </div>
</div>

@endsection