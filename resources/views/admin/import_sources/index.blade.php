@extends('layouts.admin')

@section('title', __('messages.import_sources'))
@section('page_title', __('messages.import_sources'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">{{ __('messages.import_sources') }}</h5>
        <a href="{{ route('admin.import-sources.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ __('messages.add') }}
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
                        <th>{{ __('messages.name') }}</th>
                        <th>URL</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th width="220" class="text-end">{{ __('messages.actions') }}</th>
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
                                    {{ $s->status ? __('messages.active') : __('messages.inactive') }}
                                </span>
                            </td>
                            <td>
                                @if($s->last_synced_at)
                                    <small>{{ $s->last_synced_at->format('d M, Y H:i') }}</small>
                                @else
                                    <small class="text-muted">—</small>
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
                                    <button class="btn btn-sm btn-success" onclick="return confirm('?')">
                                        <i class="bi bi-play-fill"></i> {{ __('messages.import_sources') }}
                                    </button>
                                </form>
                                <a href="{{ route('admin.import-sources.edit', $s) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.import-sources.destroy', $s) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ __('messages.delete') }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $sources->links() }}</div>
    </div>
</div>

@endsection