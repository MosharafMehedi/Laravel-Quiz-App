@extends('layouts.admin')

@section('title', __('messages.add_category'))
@section('page_title', __('messages.add_category'))

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.new_category') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn') }}"
                                   class="form-control @error('name_bn') is-invalid @enderror"
                                   placeholder="{{ __('messages.name_bn_placeholder') }}">
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_en') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="name_en" value="{{ old('name_en') }}"
                                   class="form-control @error('name_en') is-invalid @enderror"
                                   placeholder="{{ __('messages.name_en_placeholder') }}" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">{{ __('messages.slug') }}</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="{{ __('messages.slug_placeholder') }}">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">{{ __('messages.auto_slug_hint') }}</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.icon') }}</label>
                            <input type="text" name="icon" value="{{ old('icon') }}"
                                   class="form-control @error('icon') is-invalid @enderror"
                                   placeholder="{{ __('messages.icon_placeholder') }}">
                            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.description_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <textarea name="description_bn" rows="3"
                                      class="form-control @error('description_bn') is-invalid @enderror">{{ old('description_bn') }}</textarea>
                            @error('description_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.description_en') }}</label>
                            <textarea name="description_en" rows="3"
                                      class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en') }}</textarea>
                            @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.serial') }} <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', 0) }}"
                                   class="form-control @error('serial') is-invalid @enderror" min="0" required>
                            @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">{{ __('messages.serial_hint') }}</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.status') }} <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> {{ __('messages.save_category') }}
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('name_en').addEventListener('keyup', function () {
        const slugField = document.getElementById('slug');
        if (!slugField.dataset.manual) {
            slugField.value = this.value.toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
        }
    });
    document.getElementById('slug').addEventListener('input', function () {
        this.dataset.manual = this.value ? '1' : '';
    });
</script>
@endpush