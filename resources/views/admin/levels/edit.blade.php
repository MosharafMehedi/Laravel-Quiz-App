@extends('layouts.admin')

@section('title', __('messages.edit_level'))
@section('page_title', __('messages.edit_level'))

@section('content')

<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">{{ $level->name_en }}</h5>
                <span class="text-muted small">ID: {{ $level->id }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.levels.update', $level) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.category') }} <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $level->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name_en }} ({{ $cat->name_bn }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.serial') }} <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', $level->serial) }}"
                                   min="1" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn', $level->name_bn) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_en') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="{{ old('name_en', $level->name_en) }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.pass_mark') }} (%) <span class="text-danger">*</span></label>
                            <input type="number" name="pass_mark" value="{{ old('pass_mark', $level->pass_mark) }}" min="0" max="100" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.duration_minutes') }} <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $level->duration_minutes) }}" min="1" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.total_marks') }}</label>
                            <input type="number" name="total_marks" value="{{ old('total_marks', $level->total_marks) }}" min="0" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.unlock_type') }} <span class="text-danger">*</span></label>
                            <select name="unlock_type" class="form-select" required>
                                <option value="auto" {{ old('unlock_type', $level->unlock_type) == 'auto' ? 'selected' : '' }}>{{ __('messages.auto') }}</option>
                                <option value="manual" {{ old('unlock_type', $level->unlock_type) == 'manual' ? 'selected' : '' }}>{{ __('messages.manual') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.status') }} <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', $level->status) == '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                <option value="0" {{ old('status', $level->status) == '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="negative_marking_enabled" id="neg_enabled" value="1"
                                           {{ old('negative_marking_enabled', $level->negative_marking_enabled) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="neg_enabled">
                                        {{ __('messages.enable_negative_marking') }}
                                    </label>
                                </div>
                                <div id="neg_fields" style="{{ old('negative_marking_enabled', $level->negative_marking_enabled) ? '' : 'display:none' }}">
                                    <label class="form-label small">{{ __('messages.negative_marks_per_wrong') }}</label>
                                    <input type="number" step="0.01" min="0"
                                           name="negative_marks_per_wrong"
                                           value="{{ old('negative_marks_per_wrong', $level->negative_marks_per_wrong) }}"
                                           class="form-control" style="max-width: 200px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> {{ __('messages.update_level') }}
                        </button>
                        <a href="{{ route('admin.levels.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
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