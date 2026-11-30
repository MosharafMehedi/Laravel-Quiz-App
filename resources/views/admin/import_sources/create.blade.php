@extends('layouts.admin')

@section('title', 'Add Import Source')
@section('page_title', 'Add Import Source')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">New Import Source</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.import-sources.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Production Quiz API" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Base URL <span class="text-danger">*</span></label>
                            <input type="url" name="base_url" value="{{ old('base_url') }}"
                                   class="form-control @error('base_url') is-invalid @enderror"
                                   placeholder="https://api.example.com" required>
                            @error('base_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Method</label>
                            <select name="method" class="form-select">
                                <option value="GET" {{ old('method', 'GET') == 'GET' ? 'selected' : '' }}>GET</option>
                                <option value="POST" {{ old('method') == 'POST' ? 'selected' : '' }}>POST</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Endpoint <span class="text-danger">*</span></label>
                            <input type="text" name="endpoint" value="{{ old('endpoint', '/api/export/full') }}"
                                   class="form-control @error('endpoint') is-invalid @enderror"
                                   placeholder="/api/export/full" required>
                            <small class="text-muted">Base URL এর পরের path</small>
                            @error('endpoint') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">API Key (Bearer Token)</label>
                            <input type="text" name="api_key" value="{{ old('api_key') }}"
                                   class="form-control @error('api_key') is-invalid @enderror"
                                   placeholder="আপনার external API এর token">
                            <small class="text-muted">Encrypted ভাবে সংরক্ষিত হবে</small>
                            @error('api_key') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Extra Headers (JSON)</label>
                            <textarea name="extra_headers" rows="3"
                                      class="form-control @error('extra_headers') is-invalid @enderror"
                                      placeholder='{"X-Custom": "value"}'>{{ old('extra_headers') }}</textarea>
                            @error('extra_headers') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Create
                        </button>
                        <a href="{{ route('admin.import-sources.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection