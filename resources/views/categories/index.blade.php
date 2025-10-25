@extends('layouts.app')

@section('title', 'Categories - Electronic Legislative System')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-tags me-2"></i>Resolution Categories
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>New Category
        </a>
    </div>
</div>

<div class="row">
    @foreach($categories as $category)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle me-3" style="width: 40px; height: 40px; background-color: {{ $category->color }};"></div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">{{ $category->name }}</h5>
                        <span class="badge bg-light text-dark">{{ $category->resolutions_count }} resolutions</span>
                    </div>
                </div>
                
                @if($category->description)
                    <p class="card-text">{{ $category->description }}</p>
                @endif
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        @if($category->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-info" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($categories->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-tags text-muted" style="font-size: 4rem;"></i>
        <h4 class="text-muted mt-3">No Categories Found</h4>
        <p class="text-muted">Create categories to organize your resolutions.</p>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Create New Category
        </a>
    </div>
@endif
@endsection