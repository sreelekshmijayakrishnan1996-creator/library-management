@extends('layouts.app')

@section('title', 'Categories - E-Library')

@section('content')
<div class="container-fluid px-0" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Categories</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Categories</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('categories.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Add Category
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4">
            <div class="row g-3 justify-content-between align-items-center">
                <div class="col-12 col-md-5">
                    <h5 class="fw-bold mb-0">Category Directory</h5>
                </div>
                <div class="col-12 col-md-4">
                    <!-- Search Bar -->
                    <form method="GET" action="{{ route('categories.index') }}">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 border-secondary-subtle">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 border-secondary-subtle ps-1" placeholder="Search by name..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID</th>
                            <th>Category Name</th>
                            <th style="width: 180px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td><span class="text-secondary fw-semibold">#{{ $category->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            <i class="bi bi-folder-fill fs-5"></i>
                                        </div>
                                        <span class="fw-semibold text-primary-emphasis fs-6">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <!-- Edit button -->
                                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <!-- Delete form -->
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm p-2 d-flex align-items-center justify-content-center btn-delete" style="width: 36px; height: 36px;" data-bs-toggle="tooltip" title="Delete">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-secondary">
                                    <i class="bi bi-folder-x fs-1 opacity-50 mb-3 d-block"></i>
                                    No categories found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <small class="text-secondary">
                    Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} entries
                </small>
                <div>
                    {{ $categories->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection