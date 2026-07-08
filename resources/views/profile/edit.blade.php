<x-app-layout>
    @section('title', 'Profile Settings - E-Library')

    <div class="container-fluid px-0 animate__animated animate__fadeIn" data-aos="fade-up">
        <!-- Header & Breadcrumbs -->
        <div class="mb-4">
            <h3 class="fw-bold mb-1 text-primary-emphasis">Profile Settings</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>

        <div class="row g-4">
            <!-- Left Side Summary Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <!-- Big Avatar Circle -->
                        <div class="mx-auto rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold shadow-sm mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <h5 class="fw-bold mb-1 text-primary-emphasis">{{ auth()->user()->name }}</h5>
                        <p class="text-secondary fs-7 mb-3">{{ auth()->user()->email }}</p>
                        
                        <div class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fs-8 fw-semibold">
                            Library Administrator
                        </div>

                        <hr class="my-4 text-secondary-subtle">

                        <div class="text-start">
                            <h6 class="fw-bold fs-7 mb-3 text-secondary text-uppercase" style="letter-spacing: 0.5px;">Account Details</h6>
                            <div class="d-flex align-items-center gap-2 mb-2 text-secondary">
                                <i class="bi bi-calendar2-check-fill text-primary"></i>
                                <span class="fs-8">Joined: {{ auth()->user()->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-secondary">
                                <i class="bi bi-shield-fill-check text-success"></i>
                                <span class="fs-8">Status: Verified</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side Settings Columns -->
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-4">
                    <!-- Form 1: Profile Information -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Form 2: Password Update -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Form 3: Delete Account -->
                    <div class="card border-0 shadow-sm border-start border-danger border-4">
                        <div class="card-body p-4">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
