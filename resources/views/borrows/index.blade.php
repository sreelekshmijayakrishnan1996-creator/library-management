@extends('layouts.app')

@section('title', 'Borrow Records - E-Library')

@section('content')
<div class="container-fluid px-0" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Borrow Records</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Borrow Records</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('borrows.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left-right"></i> Borrow Book
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4">
            <h5 class="fw-bold mb-0">Lending Directory</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Book Title</th>
                            <th>Member</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Returned On</th>
                            <th>Status</th>
                            <th>Fine</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrows as $borrow)
                            <tr>
                                <td><span class="text-secondary fw-semibold">#{{ $borrow->id }}</span></td>
                                <td>
                                    <div class="fw-bold text-primary-emphasis">{{ $borrow->book->title }}</div>
                                    <small class="text-secondary">ISBN: <code>{{ $borrow->book->isbn }}</code></small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-secondary-emphasis">{{ $borrow->member->user->name }}</div>
                                    <small class="text-secondary">{{ $borrow->member->membership_no }}</small>
                                </td>
                                <td><span class="text-secondary fw-semibold">{{ $borrow->borrow_date }}</span></td>
                                <td><span class="text-warning-emphasis fw-semibold">{{ $borrow->return_date }}</span></td>
                                <td>
                                    @if($borrow->actual_return_date)
                                        <span class="text-success-emphasis fw-semibold">{{ $borrow->actual_return_date }}</span>
                                    @else
                                        <span class="text-secondary-subtle">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrow->status == 'Borrowed')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Borrowed</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrow->fine > 0)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold">₹{{ number_format($borrow->fine, 2) }}</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">No Fine</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($borrow->status == 'Borrowed')
                                        <form action="{{ route('borrows.return', $borrow->id) }}" method="POST" class="d-inline return-form">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-success btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-arrow-return-left"></i> Return Book
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-secondary">
                                    <i class="bi bi-clock-history fs-1 opacity-50 mb-3 d-block"></i>
                                    No borrow records found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <small class="text-secondary">
                    Showing {{ $borrows->firstItem() ?? 0 }} to {{ $borrows->lastItem() ?? 0 }} of {{ $borrows->total() }} entries
                </small>
                <div>
                    {{ $borrows->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection