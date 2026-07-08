@extends('layouts.app')

@section('title', 'Borrow Report - E-Library')

@section('content')
<div class="container-fluid px-0" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Borrow Report</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Borrow Report</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0 d-inline-flex gap-2">
            <!-- PDF Export -->
            <a href="{{ route('reports.borrow.pdf') }}" class="btn btn-danger d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
            </a>
            <!-- Excel Export -->
            <a href="{{ route('reports.borrow.excel') }}" class="btn btn-success d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-0 pt-4">
            <h5 class="fw-bold mb-3">Report Filter</h5>
            <!-- Date Filter Form -->
            <form method="GET" action="{{ route('reports.borrow') }}" class="row g-3 align-items-end mb-3">
                <div class="col-12 col-md-4">
                    <label for="from" class="form-label fw-semibold text-secondary">From Date</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-calendar-event text-secondary"></i>
                        </span>
                        <input
                            type="date"
                            name="from"
                            id="from"
                            class="form-control border-secondary-subtle"
                            value="{{ request('from') }}">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <label for="to" class="form-label fw-semibold text-secondary">To Date</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-calendar-check text-secondary"></i>
                        </span>
                        <input
                            type="date"
                            name="to"
                            id="to"
                            class="form-control border-secondary-subtle"
                            value="{{ request('to') }}">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-filter"></i> Apply Filter
                        </button>
                    </div>
                </div>
            </form>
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
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    <i class="bi bi-file-earmark-bar-graph fs-1 opacity-50 mb-3 d-block"></i>
                                    No records found matching filters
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