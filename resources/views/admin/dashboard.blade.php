@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

{{-- Welcome --}}
<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">স্বাগতম, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-muted mb-0">আপনার কুইজ সিস্টেমের সারসংক্ষেপ এক নজরে</p>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-grid fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['categories'] }}</h3>
                <small class="text-muted">Categories</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-info-subtle text-info d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-layers fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['levels'] }}</h3>
                <small class="text-muted">Levels</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-question-circle fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['questions'] }}</h3>
                <small class="text-muted">Questions</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-people fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['users'] }}</h3>
                <small class="text-muted">Users</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-check2-circle fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['attempts'] }}</h3>
                <small class="text-muted">Completed</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-3">
                <div class="rounded-circle bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center mb-2"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-hourglass-split fs-5"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $stats['in_progress'] }}</h3>
                <small class="text-muted">In Progress</small>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 1 --}}
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Quiz Attempts — Last 7 Days</h6>
            </div>
            <div class="card-body">
                <canvas id="attemptsChart" height="90"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Pass vs Fail</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="passFailChart" style="max-height: 220px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 2 --}}
<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">User Registrations — Last 7 Days</h6>
            </div>
            <div class="card-body">
                <canvas id="usersChart" height="150"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Questions by Category</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="categoryChart" style="max-height: 260px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Recent Attempts</h6>
                <a href="{{ route('admin.attempts.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Level</th>
                                <th>Score</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttempts as $a)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.users.show', $a->user_id) }}"
                                           class="text-decoration-none">
                                            {{ $a->user->name ?? '—' }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $a->level->name_en ?? '—' }}</div>
                                        <small class="text-muted">{{ $a->level->category->name_en ?? '' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $a->score }}</strong>
                                        <small class="text-muted">/{{ $a->level->total_marks ?? 0 }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $a->status->value === 'completed' ? 'success' : ($a->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                                            {{ $a->status->label() }}
                                        </span>
                                    </td>
                                    <td><small class="text-muted">{{ $a->started_at?->format('d M') }}</small></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">No attempts yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">🏆 Top Students</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Attempts</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topStudents as $idx => $ts)
                                <tr>
                                    <td>
                                        @if($idx === 0) 🥇
                                        @elseif($idx === 1) 🥈
                                        @elseif($idx === 2) 🥉
                                        @else {{ $idx + 1 }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $ts->user_id) }}"
                                           class="text-decoration-none fw-semibold">
                                            {{ $ts->user->name ?? '—' }}
                                        </a>
                                    </td>
                                    <td>{{ $ts->attempt_count }}</td>
                                    <td><strong class="text-primary">{{ $ts->total_score }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card border-0 shadow-sm mt-3">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Quick Actions</h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-plus-circle"></i> Add Category
            </a>
            <a href="{{ route('admin.levels.create') }}" class="btn btn-outline-info">
                <i class="bi bi-plus-circle"></i> Add Level
            </a>
            <a href="{{ route('admin.questions.create') }}" class="btn btn-outline-warning">
                <i class="bi bi-plus-circle"></i> Add Question
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-success">
                <i class="bi bi-person-plus"></i> Add User
            </a>
            <a href="{{ route('admin.import-sources.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-cloud-download"></i> Import Data
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Chart.js defaults
    Chart.defaults.font.family = "'Segoe UI', system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    // Attempts line chart
    new Chart(document.getElementById('attemptsChart'), {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Attempts',
                data: @json($attemptsData),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointBackgroundColor: '#4f46e5',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });

    // Users bar chart
    new Chart(document.getElementById('usersChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'New Users',
                data: @json($usersData),
                backgroundColor: '#10b981',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });

    // Pass vs Fail pie
    new Chart(document.getElementById('passFailChart'), {
        type: 'doughnut',
        data: {
            labels: ['Passed', 'Failed'],
            datasets: [{
                data: [{{ $passed }}, {{ $failed }}],
                backgroundColor: ['#10b981', '#ef4444'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            },
            cutout: '60%',
        }
    });
    

    // Category doughnut
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($categoryQuestions->pluck('name')),
            datasets: [{
                data: @json($categoryQuestions->pluck('count')),
                backgroundColor: [
                    '#4f46e5', '#10b981', '#f59e0b', '#ef4444',
                    '#8b5cf6', '#06b6d4', '#ec4899', '#84cc16'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                
                legend: { position: 'right' }
            },
            cutout: '55%',
        }
    });
</script>
@endpush