@extends('layouts.user')

@section('title', __('messages.my_progress'))
@section('page_title', __('messages.my_progress'))

@section('content')

<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">{{ __('messages.my_progress') }}</h2>
    <p class="text-muted mb-0">{{ __('messages.progress_subtitle') }}</p>
</div>

@forelse($data as $catData)
    @if($catData->levels->isNotEmpty())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-4">{{ $catData->category->icon ?? '📚' }}</span>
                    <h5 class="mb-0 fw-bold">{{ $catData->category->localizedName() }}</h5>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="80">{{ __('messages.level_col') }}</th>
                                <th>{{ __('messages.name') }}</th>
                                <th width="200">{{ __('messages.progress') }}</th>
                                <th width="120">{{ __('messages.best_score') }}</th>
                                <th width="100">{{ __('messages.attempts') }}</th>
                                <th width="100">{{ __('messages.status') }}</th>
                                <th width="120"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($catData->levels as $row)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary-emphasis">
                                            L{{ $row->level->serial }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">{{ $row->level->localizedName() }}</td>
                                    <td>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $row->passed ? 'success' : 'primary' }}"
                                                 style="width: {{ min(100, $row->percent) }}%;"></div>
                                        </div>
                                        <small class="text-muted">{{ $row->percent }}% ({{ __('messages.pass_mark_short') }}: {{ $row->level->pass_mark }}%)</small>
                                    </td>
                                    <td>
                                        <strong>{{ $row->best_score }}</strong>
                                        <small class="text-muted">/ {{ $row->total_marks }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info-emphasis">{{ $row->attempt_count }}</span>
                                    </td>
                                    <td>
                                        @if(!$row->is_unlocked)
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                                <i class="bi bi-lock-fill"></i> {{ __('messages.locked_badge') }}
                                            </span>
                                        @elseif($row->passed)
                                            <span class="badge bg-success-subtle text-success-emphasis">
                                                <i class="bi bi-trophy-fill"></i> {{ __('messages.passed_badge') }}
                                            </span>
                                        @elseif($row->attempt_count > 0)
                                            <span class="badge bg-warning-subtle text-warning-emphasis">{{ __('messages.in_progress_badge') }}</span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary-emphasis">
                                                <i class="bi bi-unlock-fill"></i> {{ __('messages.unlocked_badge') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($row->is_unlocked)
                                            <a href="{{ route('user.levels.start', $row->level) }}" class="btn btn-sm btn-outline-primary">
                                                {{ $row->attempt_count > 0 ? __('messages.retake_quiz') : __('messages.start_quiz') }}
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>{{ __('messages.locked') }}</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@empty
    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
            <p class="text-muted mb-0">{{ __('messages.no_data') }}</p>
        </div>
    </div>
@endforelse

@endsection