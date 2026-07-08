@extends('layouts.app')

@section('title', 'Add Member - E-Library')

@section('content')
<div class="container-fluid px-0" style="max-width: 600px;" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-primary-emphasis">Add Member</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('members.index') }}" class="text-decoration-none">Members</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-3">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill text-primary fs-4"></i> Member Details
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

            <form action="{{ route('members.store') }}" method="POST" id="create-member-form">
                @csrf

                <!-- User Dropdown -->
                <div class="mb-3">
                    <label for="user_id" class="form-label fw-semibold">Select User <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-person-fill text-secondary"></i>
                        </span>
                        <select name="user_id" id="user_id" class="form-select border-secondary-subtle" required>
                            <option value="">Choose a user...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Membership No (Readonly) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Membership Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-secondary-subtle">
                            <i class="bi bi-hash text-secondary"></i>
                        </span>
                        <input
                            type="text"
                            class="form-control bg-light border-secondary-subtle text-secondary"
                            value="Auto Generated"
                            readonly>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-phone-fill text-secondary"></i>
                        </span>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control border-secondary-subtle @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}"
                            placeholder="Enter phone number"
                            required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle align-items-start pt-2">
                            <i class="bi bi-geo-alt-fill text-secondary"></i>
                        </span>
                        <textarea
                            name="address"
                            id="address"
                            class="form-control border-secondary-subtle @error('address') is-invalid @enderror"
                            rows="3"
                            placeholder="Enter physical address..."
                            required>{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary-subtle">
                            <i class="bi bi-toggle-on text-secondary"></i>
                        </span>
                        <select name="status" id="status" class="form-select border-secondary-subtle">
                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('members.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button type="submit" class="btn btn-primary" id="submit-btn">
                        Save Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('create-member-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
    });
</script>
@endsection