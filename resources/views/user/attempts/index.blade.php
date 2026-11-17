@extends('layouts.user')

@section('title', 'My Attempts')
@section('page_title', 'My Attempts')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Attempt History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Level</th>
                        <th>Score</th>
                        <th>Correct / Wrong / Skip</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $a)
                        <tr>
                            <td>{{ $a->id }}</td>
                            <td>{{ $a->level->category->localizedName() ?? '—' }}</td>
                            <td>{{ $a->level->localizedName() ?? '—' }}</td>
                            <td>
                                <strong>{{ $a->score }}</strong>
                                <small class="text-muted">/ {{ $a->level->total_marks ?? 0 }}</small>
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
                                @if($a->status->value === 'in_progress')
                                    <a href="{{ route('user.attempts.show', $a) }}" class="btn btn-sm btn-warning">
                                        Resume
                                    </a>
                                @else
                                    <a href="{{ route('user.attempts.result', $a) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                আপনি এখনো কোনো quiz দেননি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $attempts->links() }}</div>

@endsection