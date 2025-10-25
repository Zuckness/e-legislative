@extends('layouts.app')

@section('title', 'Edit Resolution - Electronic Legislative System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-pencil me-2"></i>Edit Resolution: {{ $resolution->resolution_number }}
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('resolutions.show', $resolution) }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left me-1"></i>Back to Resolution
        </a>
        <a href="{{ route('resolutions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-list me-1"></i>All Resolutions
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Resolution Details</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('resolutions.update', $resolution) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="resolution_number" class="form-label">Resolution Number *</label>
                            <input type="text" class="form-control @error('resolution_number') is-invalid @enderror" 
                                   id="resolution_number" name="resolution_number" 
                                   value="{{ old('resolution_number', $resolution->resolution_number) }}" required>
                            @error('resolution_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id', $resolution->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $resolution->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $resolution->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                   id="author" name="author" value="{{ old('author', $resolution->author) }}" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="draft" {{ old('status', $resolution->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="filed" {{ old('status', $resolution->status) === 'filed' ? 'selected' : '' }}>Filed</option>
                                <option value="approved" {{ old('status', $resolution->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $resolution->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="archived" {{ old('status', $resolution->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date_filed" class="form-label">Date Filed *</label>
                            <input type="date" class="form-control @error('date_filed') is-invalid @enderror" 
                                   id="date_filed" name="date_filed" 
                                   value="{{ old('date_filed', $resolution->date_filed->format('Y-m-d')) }}" required>
                            @error('date_filed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="date_approved" class="form-label">Date Approved</label>
                            <input type="date" class="form-control @error('date_approved') is-invalid @enderror" 
                                   id="date_approved" name="date_approved" 
                                   value="{{ old('date_approved', $resolution->date_approved?->format('Y-m-d')) }}">
                            @error('date_approved')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($resolution->pdf_file_path)
                    <div class="mb-3">
                        <label class="form-label">Current PDF Document</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf text-danger me-2" style="font-size: 1.5rem;"></i>
                            <div class="flex-grow-1">
                                <div>{{ $resolution->pdf_original_name }}</div>
                                <small class="text-muted">{{ $resolution->formatted_file_size }}</small>
                            </div>
                            <a href="{{ Storage::url($resolution->pdf_file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label for="pdf_file" class="form-label">{{ $resolution->pdf_file_path ? 'Replace PDF Document' : 'PDF Document' }}</label>
                        <input type="file" class="form-control @error('pdf_file') is-invalid @enderror" 
                               id="pdf_file" name="pdf_file" accept=".pdf">
                        <div class="form-text">Maximum file size: 10MB. Only PDF files are allowed.</div>
                        @error('pdf_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                               id="tags" name="tags" 
                               value="{{ old('tags', is_array($resolution->tags) ? implode(', ', $resolution->tags) : '') }}" 
                               placeholder="Separate tags with commas">
                        <div class="form-text">Example: budget, infrastructure, health</div>
                        @error('tags')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes', $resolution->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('resolutions.show', $resolution) }}" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Update Resolution
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-1"></i>Status Information
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>Current Status</h6>
                    @php
                        $statusColors = [
                            'draft' => 'warning',
                            'filed' => 'info', 
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'archived' => 'secondary'
                        ];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$resolution->status] ?? 'secondary' }}">
                        {{ ucfirst($resolution->status) }}
                    </span>
                </div>

                <h6>Status Definitions</h6>
                <ul class="small">
                    <li><strong>Draft:</strong> Initial creation, not yet filed</li>
                    <li><strong>Filed:</strong> Officially submitted for consideration</li>
                    <li><strong>Approved:</strong> Passed by the Sangguniang Bayan</li>
                    <li><strong>Rejected:</strong> Not approved by the Sangguniang Bayan</li>
                    <li><strong>Archived:</strong> Filed for record keeping</li>
                </ul>

                <div class="mt-3">
                    <h6>Last Modified</h6>
                    <p class="small">{{ $resolution->updated_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection