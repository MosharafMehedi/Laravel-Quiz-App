@extends('layouts.admin')

@section('title', 'Add Category')
@section('page_title', 'Add Category')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">New Category</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name (বাংলা) <span class="text-danger">*</span></label>
                            <input type="text" name="name_bn" value="{{ old('name_bn') }}"
                                   class="form-control @error('name_bn') is-invalid @enderror"
                                   placeholder="যেমন: গণিত" required>
                            @error('name_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Name (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="name_en" value="{{ old('name_en') }}"
                                   class="form-control @error('name_en') is-invalid @enderror"
                                   placeholder="e.g. Mathematics" required>
                            @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="auto-generated from English name">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">URL এ ব্যবহার হবে। খালি রাখলে auto তৈরি হবে।</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Icon (emoji)</label>
                            <input type="text" name="icon" value="{{ old('icon') }}"
                                   class="form-control @error('icon') is-invalid @enderror"
                                   placeholder="যেমন: 📐">
                            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Description (বাংলা)</label>
                            <textarea name="description_bn" rows="3"
                                      class="form-control @error('description_bn') is-invalid @enderror"
                                      placeholder="সংক্ষিপ্ত বিবরণ...">{{ old('description_bn') }}</textarea>
                            @error('description_bn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Description (English)</label>
                            <textarea name="description_en" rows="3"
                                      class="form-control @error('description_en') is-invalid @enderror"
                                      placeholder="Short description...">{{ old('description_en') }}</textarea>
                            @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial <span class="text-danger">*</span></label>
                            <input type="number" name="serial" value="{{ old('serial', 0) }}"
                                   class="form-control @error('serial') is-invalid @enderror"
                                   min="0" required>
                            @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">ছোট সংখ্যা আগে দেখাবে</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Save Category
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

@push('scripts')
<script>
    // Auto-generate slug from English name
    document.getElementById('name_en').addEventListener('keyup', function () {
        const slugField = document.getElementById('slug');
        if (!slugField.dataset.manual) {
            slugField.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    });

    document.getElementById('slug').addEventListener('input', function () {
        this.dataset.manual = this.value ? '1' : '';
    });
</script>
@endpush