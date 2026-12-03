@extends('layouts.admin')

@section('title', __('messages.categories'))
@section('page_title', __('messages.categories'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold">{{ __('messages.categories') }}</h5>
            <small class="text-muted">{{ __('messages.total') }}: {{ $categories->total() }}</small>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ __('messages.add_category') }}
        </a>
    </div>

    <div class="card-body">
        {{-- Filter --}}
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="{{ __('messages.search') }}...">
            </div>
            <div class="col-md-3">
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
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                    {{ __('messages.reset') }}
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th width="60">{{ __('messages.icon') }}</th>
                        <th>{{ __('messages.name_bn') }}</th>
                        <th>{{ __('messages.name_en') }}</th>
                        <th>{{ __('messages.slug') }}</th>
                        <th width="80">{{ __('messages.serial') }}</th>
                        <th width="100">{{ __('messages.levels') }}</th>
                        <th width="100">{{ __('messages.status') }}</th>
                        <th width="150" class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td><span class="fs-4">{{ $category->icon ?? '—' }}</span></td>
                            <td class="fw-semibold">{{ $category->name_bn }}</td>
                            <td>{{ $category->name_en }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->serial }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ $category->levels()->count() }}
                                </span>
                            </td>
                            <td>
                                @if($category->status)
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        {{ __('messages.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                        {{ __('messages.inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ __('messages.delete') }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                {{ __('messages.no_data') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    </div>
</div>

@endsection