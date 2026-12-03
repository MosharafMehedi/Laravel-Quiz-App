@extends('layouts.admin')

@section('title', __('messages.questions'))
@section('page_title', __('messages.questions'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold">{{ __('messages.questions') }}</h5>
            <small class="text-muted">{{ __('messages.total') }}: {{ $questions->total() }}</small>
        </div>
        <a href="{{ route('admin.questions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ __('messages.add_question') }}
        </a>
    </div>

    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="category_id" id="filter_category" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="level_id" id="filter_level" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.levels') }}</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl->id }}" {{ request('level_id') == $lvl->id ? 'selected' : '' }}>
                            {{ $lvl->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all') }} {{ __('messages.status') }}</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> {{ __('messages.filter') }}</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>{{ __('messages.question') }}</th>
                        <th width="170">{{ __('messages.category') }} / {{ __('messages.level') }}</th>
                        <th width="80">{{ __('messages.marks') }}</th>
                        <th width="90">{{ __('messages.options') }}</th>
                        <th width="90">{{ __('messages.status') }}</th>
                        <th width="150" class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $q)
                        <tr>
                            <td>{{ $q->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($q->question_bn, 70) }}</div>
                                <small class="text-muted">{{ Str::limit($q->question_en, 70) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary-emphasis">
                                    {{ $q->level->category->name_en ?? '—' }}
                                </span>
                                <br>
                                <small class="text-muted">{{ $q->level->name_en ?? '—' }}</small>
                            </td>
                            <td>{{ $q->marks }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $q->options->count() }}</span>
                            </td>
                            <td>
                                @if($q->status)
                                    <span class="badge bg-success-subtle text-success-emphasis">{{ __('messages.active') }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ __('messages.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.questions.edit', $q) }}"
                                   class="btn btn-sm btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ __('messages.delete') }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ __('messages.no_data') }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $questions->links() }}</div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('filter_category').addEventListener('change', function () {
        const catId = this.value;
        const levelSelect = document.getElementById('filter_level');
        levelSelect.innerHTML = '<option value="">{{ __('messages.all') }} {{ __('messages.levels') }}</option>';
        if (!catId) return;
        fetch(`/admin/levels-by-category/${catId}`, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            data.forEach(lvl => {
                const opt = document.createElement('option');
                opt.value = lvl.id;
                opt.textContent = `${lvl.name_en} (${lvl.serial})`;
                levelSelect.appendChild(opt);
            });
        });
    });
</script>
@endpush