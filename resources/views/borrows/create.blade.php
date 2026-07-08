@extends('layouts.app')

@section('title', 'Lend Book - E-Library')

@section('content')
<div class="container-fluid px-0" style="max-width: 600px;" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-primary-emphasis">Lend Book</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('borrows.index') }}" class="text-decoration-none">Borrow Records</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lend</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-3">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left-right text-primary fs-4"></i> Lending details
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

            <form action="{{ route('borrows.store') }}" method="POST" id="create-borrow-form">
                @csrf

                <!-- Member Dropdown -->
                <div class="mb-3">
                    <label for="member_id" class="form-label fw-semibold">Select Member <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-person-badge-fill text-secondary"></i>
                        </span>
                        <select name="member_id" id="member_id" class="form-select border-secondary-subtle" required>
                            <option value="">Choose a member...</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->membership_no }} - {{ $member->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Book Dropdown -->
                <div class="mb-3">
                    <label for="book_id" class="form-label fw-semibold">Select Book <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-book-half text-secondary"></i>
                        </span>
                        <select name="book_id" id="book_id" class="form-select border-secondary-subtle" required>
                            <option value="">Choose a book...</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} (Available: {{ $book->available_quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Borrow Date -->
                <div class="mb-3">
                    <label for="borrow_date" class="form-label fw-semibold">Borrow Date <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-calendar-event text-secondary"></i>
                        </span>
                        <input
                            type="date"
                            name="borrow_date"
                            id="borrow_date"
                            class="form-control border-secondary-subtle @error('borrow_date') is-invalid @enderror"
                            value="{{ old('borrow_date', date('Y-m-d')) }}"
                            required>
                        @error('borrow_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Return Date -->
                <div class="mb-4">
                    <label for="return_date" class="form-label fw-semibold">Return Due Date <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-calendar-check text-secondary"></i>
                        </span>
                        <input
                            type="date"
                            name="return_date"
                            id="return_date"
                            class="form-control border-secondary-subtle @error('return_date') is-invalid @enderror"
                            value="{{ old('return_date') }}"
                            required>
                        @error('return_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('borrows.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button type="submit" class="btn btn-primary" id="submit-btn">
                        Borrow Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('create-borrow-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
    });
</script>
@endsection