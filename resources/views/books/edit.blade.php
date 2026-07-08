@extends('layouts.app')

@section('title', 'Edit Book - E-Library')

@section('content')
<div class="container-fluid px-0" style="max-width: 900px;" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-primary-emphasis">Edit Book</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-decoration-none">Books</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-3">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-warning fs-4"></i> Book Details
            </h5>
        </div>

        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger bg-opacity-10 border-danger text-danger rounded-3 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" id="edit-book-form">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Category -->
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-folder-fill text-secondary"></i></span>
                            <select name="category_id" id="category_id" class="form-select border-secondary-subtle" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Author -->
                    <div class="col-md-6">
                        <label for="author_id" class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-person-badge-fill text-secondary"></i></span>
                            <select name="author_id" id="author_id" class="form-select border-secondary-subtle" required>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-journal-text text-secondary"></i></span>
                            <input type="text" name="title" id="title" class="form-control border-secondary-subtle" placeholder="Enter book title" value="{{ old('title', $book->title) }}" required>
                        </div>
                    </div>

                    <!-- ISBN -->
                    <div class="col-md-6">
                        <label for="isbn" class="form-label fw-semibold">ISBN <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-barcode text-secondary"></i></span>
                            <input type="text" name="isbn" id="isbn" class="form-control border-secondary-subtle" placeholder="e.g. 978-3-16-148410-0" value="{{ old('isbn', $book->isbn) }}" required>
                        </div>
                    </div>

                    <!-- Publisher -->
                    <div class="col-md-6">
                        <label for="publisher" class="form-label fw-semibold">Publisher</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-building text-secondary"></i></span>
                            <input type="text" name="publisher" id="publisher" class="form-control border-secondary-subtle" placeholder="Enter publisher name" value="{{ old('publisher', $book->publisher) }}">
                        </div>
                    </div>

                    <!-- Edition -->
                    <div class="col-md-6">
                        <label for="edition" class="form-label fw-semibold">Edition</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-tags-fill text-secondary"></i></span>
                            <input type="text" name="edition" id="edition" class="form-control border-secondary-subtle" placeholder="e.g. 3rd Edition" value="{{ old('edition', $book->edition) }}">
                        </div>
                    </div>

                    <!-- Language -->
                    <div class="col-md-6">
                        <label for="language" class="form-label fw-semibold">Language</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-translate text-secondary"></i></span>
                            <input type="text" name="language" id="language" class="form-control border-secondary-subtle" placeholder="e.g. English" value="{{ old('language', $book->language) }}">
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-semibold">Price (INR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle">₹</span>
                            <input type="number" step="0.01" name="price" id="price" class="form-control border-secondary-subtle" placeholder="0.00" value="{{ old('price', $book->price) }}">
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label for="quantity" class="form-label fw-semibold">Quantity</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-box-seam-fill text-secondary"></i></span>
                            <input type="number" name="quantity" id="quantity" class="form-control border-secondary-subtle" placeholder="e.g. 5" value="{{ old('quantity', $book->quantity) }}">
                        </div>
                    </div>

                    <!-- Rack Number -->
                    <div class="col-md-6">
                        <label for="rack_no" class="form-label fw-semibold">Rack Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-grid-3x3-gap-fill text-secondary"></i></span>
                            <input type="text" name="rack_no" id="rack_no" class="form-control border-secondary-subtle" placeholder="e.g. A-42" value="{{ old('rack_no', $book->rack_no) }}">
                        </div>
                    </div>

                    <!-- Cover Image -->
                    <div class="col-md-6">
                        <label for="cover_image" class="form-label fw-semibold">Cover Image</label>
                        <div class="d-flex align-items-center gap-3">
                            @if($book->cover_image)
                                <div class="bg-light rounded-3 overflow-hidden shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 70px;">
                                    <img src="{{ asset($book->cover_image) }}" alt="Book Cover" class="w-100 h-100 object-fit-cover">
                                </div>
                            @endif
                            <input type="file" name="cover_image" id="cover_image" class="form-control border-secondary-subtle">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle"><i class="bi bi-toggle-on text-secondary"></i></span>
                            <select name="status" id="status" class="form-select border-secondary-subtle">
                                <option value="1" {{ old('status', $book->status) == 1 ? 'selected' : '' }}>Available</option>
                                <option value="0" {{ old('status', $book->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-4 mt-4">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button type="submit" class="btn btn-success text-white" id="submit-btn">
                        Save Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('edit-book-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
    });
</script>
@endsection