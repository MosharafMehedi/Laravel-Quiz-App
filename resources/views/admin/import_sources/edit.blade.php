@extends('layouts.admin')

@section('title', 'Edit Import Source')
@section('page_title', 'Edit Import Source')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Edit: {{ $importSource->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.import-sources.update', $importSource) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $importSource->name) }}"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', $importSource->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $importSource->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Base URL <span class="text-danger">*</span></label>
                            <input type="url" name="base_url" value="{{ old('base_url', $importSource->base_url) }}"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Method</label>
                            <select name="method" class="form-select">
                                <option value="GET" {{ old('method', $importSource->method) == 'GET' ? 'selected' : '' }}>GET</option>
                                <option value="POST" {{ old('method', $importSource->method) == 'POST' ? 'selected' : '' }}>POST</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Endpoint <span class="text-danger">*</span></label>
                            <input type="text" name="endpoint" value="{{ old('endpoint', $importSource->endpoint) }}"
                                   class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">API Key</label>
                            <input type="text" name="api_key" value="{{ old('api_key') }}"
                                   class="form-control" placeholder="পরিবর্তন না করতে খালি রাখুন">
                            <small class="text-muted">খালি রাখলে পুরনো key অপরিবর্তিত থাকবে</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Extra Headers (JSON)</label>
                            <textarea name="extra_headers" rows="3" class="form-control"
                                      placeholder='{"X-Custom": "value"}'>{{ old('extra_headers', $importSource->extra_headers ? json_encode($importSource->extra_headers) : '') }}</textarea>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update
                        </button>
                        <a href="{{ route('admin.import-sources.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection