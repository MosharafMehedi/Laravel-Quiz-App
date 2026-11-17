@extends('layouts.user')

@section('title', 'My Progress')
@section('page_title', 'My Progress')

@section('content')

<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">আমার অগ্রগতি</h2>
    <p class="text-muted mb-0">প্রতিটি বিষয়ে level-by-level আপনার অবস্থা</p>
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
                                <th width="80">Level</th>
                                <th>Name</th>
                                <th width="200">Progress</th>
                                <th width="120">Best Score</th>
                                <th width="100">Attempts</th>
                                <th width="100">Status</th>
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
                                        <small class="text-muted">{{ $row->percent }}% (pass: {{ $row->level->pass_mark }}%)</small>
                                    </td>
                                    <td>
                                        <strong>{{ $row->best_score }}</strong>
                                        <small class="text-muted">/ {{ $row->total_marks }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info-emphasis">
                                            {{ $row->attempt_count }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(!$row->is_unlocked)
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                                <i class="bi bi-lock-fill"></i> Locked
                                            </span>
                                        @elseif($row->passed)
                                            <span class="badge bg-success-subtle text-success-emphasis">
                                                <i class="bi bi-trophy-fill"></i> Passed
                                            </span>
                                        @elseif($row->attempt_count > 0)
                                            <span class="badge bg-warning-subtle text-warning-emphasis">In Progress</span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary-emphasis">
                                                <i class="bi bi-unlock-fill"></i> Unlocked
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($row->is_unlocked)
                                            <a href="{{ route('user.levels.start', $row->level) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                {{ $row->attempt_count > 0 ? 'Retake' : 'Start' }}
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>Locked</button>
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
            <p class="text-muted mb-0">এখনো কোনো category/level নেই।</p>
        </div>
    </div>
@endforelse

@endsection