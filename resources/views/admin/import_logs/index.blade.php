@extends('layouts.admin')

@section('title', __('messages.import_logs'))
@section('page_title', __('messages.import_logs'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">{{ __('messages.import_logs') }}</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="source_id" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.import_sources') }}</option>
                    @foreach($sources as $s)
                        <option value="{{ $s->id }}" {{ request('source_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.status') }}</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="running" {{ request('status') === 'running' ? 'selected' : '' }}>Running</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> {{ __('messages.filter') }}</button>
                <a href="{{ route('admin.import-logs.index') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('messages.import_sources') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.categories') }}</th>
                        <th>{{ __('messages.levels') }}</th>
                        <th>{{ __('messages.questions') }}</th>
                        <th>{{ __('messages.duration') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->source->name ?? '—' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ ucfirst($log->triggered_by) }}</span>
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
                        <tr><td colspan="10" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>

@endsection