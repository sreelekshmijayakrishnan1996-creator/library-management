@extends('layouts.app')

@section('title', 'Members - E-Library')

@section('content')
<div class="container-fluid px-0" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Members</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Members</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('members.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill"></i> Add Member
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom-0 pb-0 pt-4">
            <div class="row g-3 justify-content-between align-items-center">
                <div class="col-12 col-md-5">
                    <h5 class="fw-bold mb-0">Member Directory</h5>
                </div>
                <div class="col-12 col-md-5">
                    <!-- Search Bar -->
                    <form method="GET" action="{{ route('members.index') }}">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 border-secondary-subtle">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control border-start-0 border-secondary-subtle ps-1"
                                placeholder="Search by name, email, phone..."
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
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Membership No</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td><span class="text-secondary fw-semibold">#{{ $member->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-centerfw-bold" style="width: 38px; height: 38px; font-weight: 600;">
                                            {{ strtoupper(substr($member->user->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold text-primary-emphasis fs-6">{{ $member->user->name }}</span>
                                    </div>
                                </td>
                                <td><span class="text-secondary">{{ $member->user->email }}</span></td>
                                <td><code class="text-info-emphasis">{{ $member->membership_no }}</code></td>
                                <td><span class="fw-semibold text-secondary">{{ $member->phone ?? 'N/A' }}</span></td>
                                <td>
                                    @if($member->status)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning btn-sm p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline delete-form">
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
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    <i class="bi bi-people fs-1 opacity-50 mb-3 d-block"></i>
                                    No members found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <small class="text-secondary">
                    Showing {{ $members->firstItem() ?? 0 }} to {{ $members->lastItem() ?? 0 }} of {{ $members->total() }} entries
                </small>
                <div>
                    {{ $members->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection