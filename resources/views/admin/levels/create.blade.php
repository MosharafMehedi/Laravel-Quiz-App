@extends('layouts.admin')

@section('title', __('messages.add_level'))
@section('page_title', __('messages.add_level'))

@section('content')

<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.new_level') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.levels.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.category') }} <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">{{ __('messages.select_category') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $selectedCategory) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name_en }} ({{ $cat->name_bn }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.serial') }} <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', 1) }}" min="1"
                                   class="form-control @error('serial') is-invalid @enderror" required>
                            @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">{{ __('messages.level_serial_hint') }}</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn') }}"
                                   class="form-control @error('name_bn') is-invalid @enderror"
                                   placeholder="{{ __('messages.level_name_bn_placeholder') }}">
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_en') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="{{ old('name_en') }}"
                                   class="form-control @error('name_en') is-invalid @enderror"
                                   placeholder="{{ __('messages.level_name_en_placeholder') }}" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.pass_mark') }} (%) <span class="text-danger">*</span></label>
                            <input type="number" name="pass_mark" value="{{ old('pass_mark', 60) }}" min="0" max="100"
                                   class="form-control @error('pass_mark') is-invalid @enderror" required>
                            @error('pass_mark') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.duration_minutes') }} <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 10) }}" min="1"
                                   class="form-control @error('duration_minutes') is-invalid @enderror" required>
                            @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.total_marks') }}</label>
                            <input type="number" name="total_marks" value="{{ old('total_marks', 0) }}" min="0"
                                   class="form-control @error('total_marks') is-invalid @enderror">
                            @error('total_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">{{ __('messages.total_marks_hint') }}</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.unlock_type') }} <span class="text-danger">*</span></label>
                            <select name="unlock_type" class="form-select" required>
                                <option value="auto" {{ old('unlock_type', 'auto') == 'auto' ? 'selected' : '' }}>{{ __('messages.auto') }}</option>
                                <option value="manual" {{ old('unlock_type') == 'manual' ? 'selected' : '' }}>{{ __('messages.manual') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.status') }} <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="negative_marking_enabled" id="neg_enabled" value="1"
                                           {{ old('negative_marking_enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="neg_enabled">
                                        {{ __('messages.enable_negative_marking') }}
                                    </label>
                                </div>
                                <div id="neg_fields" style="{{ old('negative_marking_enabled') ? '' : 'display:none' }}">
                                    <label class="form-label small">{{ __('messages.negative_marks_per_wrong') }}</label>
                                    <input type="number" step="0.01" min="0"
                                           name="negative_marks_per_wrong"
                                           value="{{ old('negative_marks_per_wrong', 0) }}"
                                           class="form-control" style="max-width: 200px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> {{ __('messages.save_level') }}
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