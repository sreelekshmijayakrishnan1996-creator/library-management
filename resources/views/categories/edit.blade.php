@extends('layouts.app')

@section('title', 'Edit Category - E-Library')

@section('content')
<div class="container-fluid px-0" style="max-width: 600px;" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-primary-emphasis">Edit Category</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}" class="text-decoration-none">Categories</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-3">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-warning fs-4"></i> Category Details
            </h5>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger bg-opacity-10 border-danger text-danger rounded-3 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.update', $category) }}" method="POST" id="edit-category-form">
                @csrf
                @method('PUT')

                <!-- Name Field -->
                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">Category Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-folder-fill text-secondary"></i>
                        </span>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control border-secondary-subtle @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Enter category name"
                            required
                            autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Description Field -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle align-items-start pt-2">
                            <i class="bi bi-text-left text-secondary"></i>
                        </span>
                        <textarea
                            name="description"
                            id="description"
                            class="form-control border-secondary-subtle @error('description') is-invalid @enderror"
                            rows="4"
                            placeholder="Optional category description...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-success text-white" id="submit-btn">
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('edit-category-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
    });
</script>
@endsection