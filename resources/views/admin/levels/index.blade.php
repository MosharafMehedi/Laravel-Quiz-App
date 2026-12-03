@extends('layouts.admin')

@section('title', __('messages.levels'))
@section('page_title', __('messages.levels'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold">{{ __('messages.levels') }}</h5>
            <small class="text-muted">{{ __('messages.total') }}: {{ $levels->total() }}</small>
        </div>
        <a href="{{ route('admin.levels.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ __('messages.add_level') }}
        </a>
    </div>

    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="{{ __('messages.search') }}...">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.status') }}</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-search"></i> {{ __('messages.filter') }}
                </button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>{{ __('messages.category') }}</th>
                        <th>{{ __('messages.name') }}</th>
                        <th width="70">{{ __('messages.serial') }}</th>
                        <th width="90">{{ __('messages.pass_mark') }}</th>
                        <th width="110">{{ __('messages.duration') }}</th>
                        <th width="100">{{ __('messages.questions') }}</th>
                        <th width="110">{{ __('messages.negative_marking') }}</th>
                        <th width="100">{{ __('messages.status') }}</th>
                        <th width="150" class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($levels as $level)
                        <tr>
                            <td>{{ $level->id }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary-emphasis">
                                    {{ $level->category->name_en ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $level->name_bn }}</div>
                                <small class="text-muted">{{ $level->name_en }}</small>
                            </td>
                            <td>{{ $level->serial }}</td>
                            <td>{{ $level->pass_mark }}%</td>
                            <td>{{ $level->duration_minutes }} {{ __('messages.minutes') }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ $level->questions()->count() }}
                                </span>
                            </td>
                            <td>
                                @if($level->negative_marking_enabled)
                                    <span class="badge bg-danger-subtle text-danger-emphasis">
                                        -{{ $level->negative_marks_per_wrong }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if($level->status)
                                    <span class="badge bg-success-subtle text-success-emphasis">{{ __('messages.active') }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ __('messages.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.levels.edit', $level) }}"
                                   class="btn btn-sm btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.levels.destroy', $level) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ __('messages.delete') }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                {{ __('messages.no_data') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $levels->links() }}</div>
    </div>
</div>

@endsection