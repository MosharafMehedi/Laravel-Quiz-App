@extends('layouts.admin')

@section('title', __('messages.users') . ' — ' . $user->name)
@section('page_title', __('messages.users') . ' — ' . $user->name)

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('messages.back') }}
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-4">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 80px; height: 80px; font-size: 2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                @if($user->isAdmin())
                    <span class="badge bg-danger-subtle text-danger-emphasis">Admin</span>
                @else
                    <span class="badge bg-primary-subtle text-primary-emphasis">User</span>
                @endif
                <span class="badge bg-{{ $user->status ? 'success' : 'secondary' }}-subtle text-{{ $user->status ? 'success' : 'secondary' }}-emphasis">
                    {{ $user->status ? __('messages.active') : 'Banned' }}
                </span>
                <hr>
                <div class="row text-start small">
                    <div class="col-6 text-muted">{{ __('messages.phone') }}</div>
                    <div class="col-6 text-end">{{ $user->phone ?? '—' }}</div>
                    <div class="col-6 text-muted">{{ __('messages.date') }}</div>
                    <div class="col-6 text-end">{{ $user->created_at->format('d M, Y') }}</div>
                    <div class="col-6 text-muted">{{ __('messages.attempts') }}</div>
                    <div class="col-6 text-end">{{ $user->quizAttempts->count() }}</div>
                </div>
            </div>
        </div>

        @unless($user->isAdmin())
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white fw-bold">{{ __('messages.manual') }} — {{ __('messages.level') }}</div>
                <div class="card-body">
                    <form action="{{ route('admin.users.manualUnlock', $user) }}" method="POST">
                        @csrf
                        <label class="form-label small">{{ __('messages.level') }}</label>
                        <select name="level_id" class="form-select mb-2" required>
                            <option value="">{{ __('messages.select_level') }}</option>
                            @foreach($categories as $cat)
                                <optgroup label="{{ $cat->name_en }}">
                                    @foreach($cat->levels as $lvl)
                                        <option value="{{ $lvl->id }}">{{ $lvl->name_en }} ({{ $lvl->serial }})</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-warning btn-sm w-100"
                                onclick="return confirm('?');">
                            <i class="bi bi-unlock"></i> {{ __('messages.unlocked') }}
                        </button>
                    </form>
                </div>
            </div>
        @endunless
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">{{ __('messages.progress') }}</div>
            <div class="card-body">
                @forelse($progress as $catName => $items)
                    <h6 class="fw-bold text-primary mb-2">{{ $catName }}</h6>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($items->sortBy('level.serial') as $p)
                            <span class="badge {{ $p->is_unlocked ? 'bg-success' : 'bg-secondary' }}">
                                {{ $p->level->name_en }}
                                @if($p->is_unlocked)
                                    ✓ ({{ __('messages.best') }}: {{ $p->best_score }})
                                @endif
                            </span>
                        @endforeach
                    </div>
                @empty
                    <p class="text-muted small mb-0">{{ __('messages.no_data') }}</p>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">{{ __('messages.attempt_history') }}</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('messages.level') }}</th>
                                <th>{{ __('messages.score') }}</th>
                                <th>{{ __('messages.correct') }} / {{ __('messages.wrong') }} / {{ __('messages.skipped') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th>{{ __('messages.date') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attempts as $a)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $a->level->name_en ?? '—' }}</div>
                                        <small class="text-muted">{{ $a->level->category->name_en ?? '' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $a->score }}</strong>
                                        <small class="text-muted">/ {{ $a->level->total_marks ?? 0 }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success-emphasis">{{ $a->correct_count }}</span>
                                        <span class="badge bg-danger-subtle text-danger-emphasis">{{ $a->wrong_count }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $a->skipped_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $a->status->value === 'completed' ? 'success' : ($a->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                                            {{ $a->status->label() }}
                                        </span>
                                    </td>
                                    <td><small>{{ $a->started_at?->format('d M, Y H:i') ?? '—' }}</small></td>
                                    <td>
                                        <a href="{{ route('admin.attempts.show', $a) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-2">{{ $attempts->links() }}</div>
    </div>
</div>

@endsection