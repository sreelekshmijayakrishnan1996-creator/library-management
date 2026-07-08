@extends('layouts.app')

@section('title', 'Books - E-Library')

@section('content')
<div class="container-fluid px-0" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Books</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Books</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('books.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Add Book
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4">
            <div class="row g-3 justify-content-between align-items-center">
                <div class="col-12 col-md-5">
                    <h5 class="fw-bold mb-0">Book Directory</h5>
                </div>
                <div class="col-12 col-md-5">
                    <!-- Search Bar -->
                    <form method="GET" action="{{ route('books.index') }}">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 border-secondary-subtle">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control border-start-0 border-secondary-subtle ps-1"
                                placeholder="Search Title, ISBN, Author..."
                                value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">Search</button>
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
                            <th style="width: 70px;">ID</th>
                            <th style="width: 90px;">Cover</th>
                            <th>Title / Category</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Price</th>
                            <th>Qty (Avail)</th>
                            <th>Status</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td><span class="text-secondary fw-semibold">#{{ $book->id }}</span></td>
                                <td>
                                    <div class="bg-light rounded-3 overflow-hidden shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 80px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                                        @if($book->cover_image)
                                            <img src="{{ asset($book->cover_image) }}" alt="Book Cover" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="text-center p-2 text-secondary-subtle">
                                                <i class="bi bi-book fs-3"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary-emphasis">{{ $book->title }}</div>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis fs-8 mt-1">{{ $book->category->name }}</span>
                                </td>
                                <td><span class="fw-semibold text-secondary">{{ $book->author->name }}</span></td>
                                <td><code class="text-info-emphasis">{{ $book->isbn }}</code></td>
                                <td><span class="fw-bold text-success-emphasis">₹{{ number_format($book->price, 2) }}</span></td>
                                <td>
                                    <span class="fw-semibold text-primary">{{ $book->quantity }}</span>
                                    <span class="text-secondary">({{ $book->available_quantity }})</span>
                                </td>
                                <td>
                                    @if($book->status)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Available</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline delete-form">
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
                                <td colspan="9" class="text-center py-5 text-secondary">
                                    <i class="bi bi-book-half fs-1 opacity-50 mb-3 d-block"></i>
                                    No books found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <small class="text-secondary">
                    Showing {{ $books->firstItem() ?? 0 }} to {{ $books->lastItem() ?? 0 }} of {{ $books->total() }} entries
                </small>
                <div>
                    {{ $books->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection