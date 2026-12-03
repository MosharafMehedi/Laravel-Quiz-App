@extends('layouts.admin')

@section('title', __('messages.edit_category'))
@section('page_title', __('messages.edit_category'))

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">{{ $category->name_en }}</h5>
                <span class="text-muted small">ID: {{ $category->id }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn', $category->name_bn) }}"
                                   class="form-control @error('name_bn') is-invalid @enderror">
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.name_en') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}"
                                   class="form-control @error('name_en') is-invalid @enderror" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">{{ __('messages.slug') }}</label>
                            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                                   class="form-control @error('slug') is-invalid @enderror">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.icon') }}</label>
                            <input type="text" name="icon" value="{{ old('icon', $category->icon) }}"
                                   class="form-control @error('icon') is-invalid @enderror">
                            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.description_bn') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                            <textarea name="description_bn" rows="3" class="form-control">{{ old('description_bn', $category->description_bn) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.description_en') }}</label>
                            <textarea name="description_en" rows="3" class="form-control">{{ old('description_en', $category->description_en) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.serial') }} <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', $category->serial) }}"
                                   class="form-control" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.status') }} <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> {{ __('messages.update_category') }}
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection