@extends('layouts.admin')

@section('title', 'Edit Question')
@section('page_title', 'Edit Question')

@section('content')

<div class="row">
    <div class="col-lg-10 mx-auto">
        <form action="{{ route('admin.questions.update', $question) }}" method="POST" id="questionForm">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Edit: Question #{{ $question->id }}</h5>
                    <span class="text-muted small">Category: {{ $question->level->category->name_en }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select id="category_select" class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $question->level->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name_en }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Level <span class="text-danger">*</span></label>
                            <select name="level_id" id="level_select"
                                    class="form-select @error('level_id') is-invalid @enderror" required>
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl->id }}" {{ old('level_id', $question->level_id) == $lvl->id ? 'selected' : '' }}>
                                        {{ $lvl->name_en }} (Serial: {{ $lvl->serial }})
                                    </option>
                                @endforeach
                            </select>
                            @error('level_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-9">
                            <label class="form-label">Question (বাংলা) <span class="text-danger">*</span></label>
                            <textarea name="question_bn" rows="2"
                                      class="form-control @error('question_bn') is-invalid @enderror" required>{{ old('question_bn', $question->question_bn) }}</textarea>
                            @error('question_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="marks"
                                   value="{{ old('marks', $question->marks) }}"
                                   class="form-control @error('marks') is-invalid @enderror" required>
                            @error('marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-9">
                            <label class="form-label">Question (English) <span class="text-danger">*</span></label>
                            <textarea name="question_en" rows="2"
                                      class="form-control @error('question_en') is-invalid @enderror" required>{{ old('question_en', $question->question_en) }}</textarea>
                            @error('question_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', $question->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $question->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Options</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addOption()">
                        <i class="bi bi-plus-lg"></i> Add Option
                    </button>
                </div>
                <div class="card-body">
                    @error('options') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror
                    @error('correct_index') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror

                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle"></i> সঠিক উত্তরের পাশে radio button সিলেক্ট করুন।
                    </div>

                    <div id="optionsContainer"></div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update Question
                </button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let optionCount = 0;

    function addOption(data = {}) {
        if (optionCount >= 6) { alert('Maximum 6 options allowed.'); return; }

        const container = document.getElementById('optionsContainer');
        const idx = optionCount;

        const html = `
            <div class="option-row border rounded p-3 mb-2 bg-light" data-index="${idx}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary">Option ${idx + 1}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeOption(this)">
                        <i class="bi bi-x-lg"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label small mb-1">বাংলা <span class="text-danger">*</span></label>
                        <input type="text" name="options[${idx}][option_bn]" class="form-control form-control-sm"
                               value="${data.option_bn || ''}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small mb-1">English <span class="text-danger">*</span></label>
                        <input type="text" name="options[${idx}][option_en]" class="form-control form-control-sm"
                               value="${data.option_en || ''}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct_index" value="${idx}"
                                   id="correct_${idx}" ${data.is_correct ? 'checked' : ''}>
                            <label class="form-check-label small fw-semibold text-success" for="correct_${idx}">
                                Correct
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        optionCount++;
    }

    function removeOption(btn) {
        if (optionCount <= 2) { alert('At least 2 options required.'); return; }
        btn.closest('.option-row').remove();
        optionCount--;
    }

    document.getElementById('category_select').addEventListener('change', function () {
        const catId = this.value;
        const levelSelect = document.getElementById('level_select');
        levelSelect.innerHTML = '<option value="">Loading...</option>';

        if (!catId) { levelSelect.innerHTML = '<option value="">— Select Level —</option>'; return; }

        fetch(`/admin/levels-by-category/${catId}`, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            levelSelect.innerHTML = '<option value="">— Select Level —</option>';
            data.forEach(lvl => {
                const opt = document.createElement('option');
                opt.value = lvl.id;
                opt.textContent = `${lvl.name_en} (Serial: ${lvl.serial})`;
                levelSelect.appendChild(opt);
            });
        });
    });

    // Preload existing options
    document.addEventListener('DOMContentLoaded', function () {
        @foreach($question->options as $opt)
            addOption({
                option_bn: @json($opt->option_bn),
                option_en: @json($opt->option_en),
                is_correct: {{ $opt->is_correct ? 'true' : 'false' }}
            });
        @endforeach
    });
</script>
@endpush