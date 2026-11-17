@extends('layouts.admin')

@section('title', 'Edit Level')
@section('page_title', 'Edit Level')

@section('content')

<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Edit: {{ $level->name_en }}</h5>
                <span class="text-muted small">ID: {{ $level->id }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.levels.update', $level) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $level->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name_en }} ({{ $cat->name_bn }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', $level->serial) }}"
                                   min="1"
                                   class="form-control @error('serial') is-invalid @enderror" required>
                            @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Name (বাংলা) <span class="text-danger">*</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn', $level->name_bn) }}"
                                   class="form-control @error('name_bn') is-invalid @enderror" required>
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Name (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="{{ old('name_en', $level->name_en) }}"
                                   class="form-control @error('name_en') is-invalid @enderror" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pass Mark (%) <span class="text-danger">*</span></label>
                            <input type="number" name="pass_mark" value="{{ old('pass_mark', $level->pass_mark) }}"
                                   min="0" max="100"
                                   class="form-control @error('pass_mark') is-invalid @enderror" required>
                            @error('pass_mark') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes"
                                   value="{{ old('duration_minutes', $level->duration_minutes) }}"
                                   min="1"
                                   class="form-control @error('duration_minutes') is-invalid @enderror" required>
                            @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Total Marks</label>
                            <input type="number" name="total_marks"
                                   value="{{ old('total_marks', $level->total_marks) }}"
                                   min="0"
                                   class="form-control @error('total_marks') is-invalid @enderror">
                            @error('total_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unlock Type <span class="text-danger">*</span></label>
                            <select name="unlock_type"
                                    class="form-select @error('unlock_type') is-invalid @enderror" required>
                                <option value="auto" {{ old('unlock_type', $level->unlock_type) == 'auto' ? 'selected' : '' }}>
                                    Auto (pass করলে unlock)
                                </option>
                                <option value="manual" {{ old('unlock_type', $level->unlock_type) == 'manual' ? 'selected' : '' }}>
                                    Manual (admin unlock করবে)
                                </option>
                            </select>
                            @error('unlock_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $level->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $level->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="negative_marking_enabled" id="neg_enabled" value="1"
                                           {{ old('negative_marking_enabled', $level->negative_marking_enabled) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="neg_enabled">
                                        Enable Negative Marking
                                    </label>
                                </div>
                                <div id="neg_fields"
                                     style="{{ old('negative_marking_enabled', $level->negative_marking_enabled) ? '' : 'display:none' }}">
                                    <label class="form-label small">Marks deducted per wrong answer</label>
                                    <input type="number" step="0.01" min="0"
                                           name="negative_marks_per_wrong"
                                           value="{{ old('negative_marks_per_wrong', $level->negative_marks_per_wrong) }}"
                                           class="form-control @error('negative_marks_per_wrong') is-invalid @enderror"
                                           style="max-width: 200px;">
                                    @error('negative_marks_per_wrong') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update Level
                        </button>
                        <a href="{{ route('admin.levels.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('neg_enabled').addEventListener('change', function () {
        document.getElementById('neg_fields').style.display = this.checked ? '' : 'none';
    });
</script>
@endpush