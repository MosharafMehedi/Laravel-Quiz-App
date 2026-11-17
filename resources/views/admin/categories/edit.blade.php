@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Edit: {{ $category->name_en }}</h5>
                <span class="text-muted small">ID: {{ $category->id }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name (বাংলা) <span class="text-danger">*</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn', $category->name_bn) }}"
                                   class="form-control @error('name_bn') is-invalid @enderror" required>
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Name (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}"
                                   class="form-control @error('name_en') is-invalid @enderror" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                                   class="form-control @error('slug') is-invalid @enderror">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Icon (emoji)</label>
                            <input type="text" name="icon" value="{{ old('icon', $category->icon) }}"
                                   class="form-control @error('icon') is-invalid @enderror">
                            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Description (বাংলা)</label>
                            <textarea name="description_bn" rows="3"
                                      class="form-control @error('description_bn') is-invalid @enderror">{{ old('description_bn', $category->description_bn) }}</textarea>
                            @error('description_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Description (English)</label>
                            <textarea name="description_en" rows="3"
                                      class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en', $category->description_en) }}</textarea>
                            @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', $category->serial) }}"
                                   class="form-control @error('serial') is-invalid @enderror" min="0" required>
                            @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update Category
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection