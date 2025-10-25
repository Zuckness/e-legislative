@extends('layouts.app')

@section('title', $resolution->title . ' - Electronic Legislative System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2">{{ $resolution->resolution_number }}</h1>
        <p class="text-muted mb-0">{{ $resolution->title }}</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            @if($resolution->pdf_file_path)
                <a href="{{ Storage::url($resolution->pdf_file_path) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-pdf me-1"></i>View PDF
                </a>
            @endif
            <a href="{{ route('resolutions.edit', $resolution) }}" class="btn btn-outline-warning">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
        </div>
        <a href="{{ route('resolutions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Resolution Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Resolution Number:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->resolution_number }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Title:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->title }}
                    </div>
                </div>

                @if($resolution->description)
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Description:</strong>
                    </div>
                    <div class="col-md-9">
                        {!! nl2br(e($resolution->description)) !!}
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Author:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->author }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Category:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge rounded-pill" style="background-color: {{ $resolution->category->color }}; color: white;">
                            {{ $resolution->category->name }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Status:</strong>
                    </div>
                    <div class="col-md-9">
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
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Date Filed:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->date_filed->format('F d, Y') }}
                    </div>
                </div>

                @if($resolution->date_approved)
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Date Approved:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->date_approved->format('F d, Y') }}
                    </div>
                </div>
                @endif

                @if($resolution->tags)
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Tags:</strong>
                    </div>
                    <div class="col-md-9">
                        @foreach($resolution->tags as $tag)
                            <span class="badge bg-light text-dark me-1">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($resolution->notes)
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Notes:</strong>
                    </div>
                    <div class="col-md-9">
                        {!! nl2br(e($resolution->notes)) !!}
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-3">
                        <strong>Created:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                </div>

                @if($resolution->updated_at != $resolution->created_at)
                <div class="row">
                    <div class="col-md-3">
                        <strong>Last Modified:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $resolution->updated_at->format('F d, Y \a\t g:i A') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($resolution->pdf_file_path)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF Document
                </h5>
            </div>
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 4rem;"></i>
                <h6 class="mt-3">{{ $resolution->pdf_original_name }}</h6>
                <p class="text-muted">{{ $resolution->formatted_file_size }}</p>
                
                <div class="d-grid gap-2">
                    <a href="{{ Storage::url($resolution->pdf_file_path) }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i>View Document
                    </a>
                    <a href="{{ Storage::url($resolution->pdf_file_path) }}" download="{{ $resolution->pdf_original_name }}" class="btn btn-outline-primary">
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                </div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-gear me-1"></i>Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('resolutions.edit', $resolution) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Edit Resolution
                    </a>
                    
                    @if($resolution->status === 'draft')
                    <form action="{{ route('resolutions.update', $resolution) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="filed">
                        <input type="hidden" name="resolution_number" value="{{ $resolution->resolution_number }}">
                        <input type="hidden" name="title" value="{{ $resolution->title }}">
                        <input type="hidden" name="author" value="{{ $resolution->author }}">
                        <input type="hidden" name="date_filed" value="{{ $resolution->date_filed->format('Y-m-d') }}">
                        <input type="hidden" name="category_id" value="{{ $resolution->category_id }}">
                        <button type="submit" class="btn btn-info w-100">
                            <i class="bi bi-file-earmark-arrow-up me-1"></i>Mark as Filed
                        </button>
                    </form>
                    @endif

                    @if($resolution->status === 'filed')
                    <form action="{{ route('resolutions.update', $resolution) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="approved">
                        <input type="hidden" name="date_approved" value="{{ date('Y-m-d') }}">
                        <input type="hidden" name="resolution_number" value="{{ $resolution->resolution_number }}">
                        <input type="hidden" name="title" value="{{ $resolution->title }}">
                        <input type="hidden" name="author" value="{{ $resolution->author }}">
                        <input type="hidden" name="date_filed" value="{{ $resolution->date_filed->format('Y-m-d') }}">
                        <input type="hidden" name="category_id" value="{{ $resolution->category_id }}">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Mark as Approved
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('resolutions.destroy', $resolution) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this resolution? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-1"></i>Delete Resolution
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection