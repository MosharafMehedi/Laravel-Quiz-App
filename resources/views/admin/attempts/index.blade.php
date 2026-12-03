@extends('layouts.admin')

@section('title', __('messages.attempts'))
@section('page_title', __('messages.attempts'))

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">{{ __('messages.attempts') }}</h5>
        <small class="text-muted">{{ __('messages.total') }}: {{ $attempts->total() }}</small>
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
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>{{ __('messages.in_progress') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>{{ __('messages.expired') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-12">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> {{ __('messages.filter') }}</button>
                <a href="{{ route('admin.attempts.index') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('messages.users') }}</th>
                        <th>{{ __('messages.level') }}</th>
                        <th>{{ __('messages.score') }}</th>
                        <th>C/W/S</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $a)
                        <tr>
                            <td>{{ $a->id }}</td>
                            <td>
                                <a href="{{ route('admin.users.show', $a->user_id) }}" class="text-decoration-none">
                                    {{ $a->user->name ?? '—' }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $a->level->name_en ?? '—' }}</div>
                                <small class="text-muted">{{ $a->level->category->name_en ?? '' }}</small>
                            </td>
                            <td>
                                <strong>{{ $a->score }}</strong>
                                <small class="text-muted">/ {{ $a->level->total_marks ?? 0 }}</small>
                                @if($a->completed_at)
                                    <br><small class="text-muted">{{ $a->percentage() }}%</small>
                                @endif
                            </td>
                            <td>
                                <span class="text-success">{{ $a->correct_count }}</span> /
                                <span class="text-danger">{{ $a->wrong_count }}</span> /
                                <span class="text-secondary">{{ $a->skipped_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $a->status->value === 'completed' ? 'success' : ($a->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                                    {{ $a->status->label() }}
                                </span>
                            </td>
                            <td><small>{{ $a->started_at?->format('d M, Y H:i') ?? '—' }}</small></td>
                            <td>
                                <a href="{{ route('admin.attempts.show', $a) }}" class="btn btn-sm btn-outline-primary" title="{{ __('messages.view') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $attempts->links() }}</div>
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
                opt.textContent = lvl.name_en;
                levelSelect.appendChild(opt);
            });
        });
    });
</script>
@endpush