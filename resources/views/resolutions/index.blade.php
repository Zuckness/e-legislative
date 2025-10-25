@extends('layouts.app')

@section('title', 'Resolutions - Electronic Legislative System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-file-earmark-text me-2"></i>Sangguniang Bayan Resolutions
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('resolutions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>New Resolution
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('resolutions.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Search by title, number, or author...">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="filed" {{ request('status') === 'filed' ? 'selected' : '' }}>Filed</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search me-1"></i>Filter
                            </button>
                            <a href="{{ route('resolutions.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <a href="{{ route('resolutions.index') }}" class="text-decoration-none">
            <div class="card bg-primary text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Total Resolutions</h5>
                            <p class="card-text h4 mb-0">{{ $resolutions->total() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('resolutions.index', ['status' => 'draft']) }}" class="text-decoration-none">
            <div class="card bg-warning text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Draft</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Resolution::byStatus('draft')->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-pencil" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('resolutions.index', ['status' => 'filed']) }}" class="text-decoration-none">
            <div class="card bg-info text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Filed</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Resolution::byStatus('filed')->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-file-earmark-arrow-up" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('resolutions.index', ['status' => 'approved']) }}" class="text-decoration-none">
            <div class="card bg-success text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Approved</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Resolution::byStatus('approved')->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Additional Status Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <a href="{{ route('resolutions.index', ['status' => 'rejected']) }}" class="text-decoration-none">
            <div class="card bg-danger text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Rejected</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Resolution::byStatus('rejected')->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-x-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('resolutions.index', ['status' => 'archived']) }}" class="text-decoration-none">
            <div class="card bg-secondary text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Archived</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Resolution::byStatus('archived')->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-archive" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('categories.index') }}" class="text-decoration-none">
            <div class="card bg-dark text-white dashboard-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Categories</h5>
                            <p class="card-text h4 mb-0">{{ \App\Models\Category::where('is_active', true)->count() }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-tags" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('resolutions.create') }}" class="text-decoration-none">
            <div class="card bg-primary text-white dashboard-card" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">New Resolution</h5>
                            <p class="card-text mb-0">Click to create</p>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="bi bi-plus-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Resolutions Table -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Resolutions List</h5>
    </div>
    <div class="card-body">
        @if($resolutions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Resolution #</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Date Filed</th>
                            <th>Status</th>
                            <th>PDF</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resolutions as $resolution)
                            <tr>
                                <td>
                                    <strong>{{ $resolution->resolution_number }}</strong>
                                </td>
                                <td>
                                    <a href="{{ route('resolutions.show', $resolution) }}" class="text-decoration-none">
                                        {{ Str::limit($resolution->title, 50) }}
                                    </a>
                                </td>
                                <td>{{ $resolution->author }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="background-color: {{ $resolution->category->color }}">
                                        {{ $resolution->category->name }}
                                    </span>
                                </td>
                                <td>{{ $resolution->date_filed->format('M d, Y') }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'draft' => 'warning',
                                            'filed' => 'info', 
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                            'archived' => 'secondary'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$resolution->status] ?? 'secondary' }} status-badge">
                                        {{ ucfirst($resolution->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($resolution->pdf_file_path)
                                        <a href="{{ Storage::url($resolution->pdf_file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>View PDF
                                        </a>
                                    @else
                                        <span class="text-muted">No PDF</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('resolutions.show', $resolution) }}" class="btn btn-outline-info btn-sm" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('resolutions.edit', $resolution) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('resolutions.destroy', $resolution) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this resolution?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $resolutions->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-text text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">No Resolutions Found</h4>
                <p class="text-muted">Get started by creating your first resolution.</p>
                <a href="{{ route('resolutions.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Create New Resolution
                </a>
            </div>
        @endif
    </div>
</div>
@endsection