@extends('layouts.app')

@section('title', 'Notifications - E-Library')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;" data-aos="fade-up">
    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Notifications</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Notifications</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom pb-3 pt-4">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-bell-fill text-primary"></i> Notification Center
            </h5>
        </div>

        <div class="card-body p-4">
            <div class="d-flex flex-column gap-3">
                @forelse($notifications as $notification)
                    <div class="p-3 rounded-3 border border-secondary-subtle bg-light-subtle d-flex gap-3 align-items-start animate__animated animate__fadeIn" style="transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                        <!-- Icon Circle -->
                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; flex-shrink: 0;">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                        </div>
                        <!-- Content -->
                        <div class="flex-grow-1">
                            <h6 class="fw-bold text-primary-emphasis mb-1">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                            <p class="text-secondary mb-2" style="font-size: 0.93rem;">{{ $notification->data['message'] ?? '' }}</p>
                            <div class="d-flex align-items-center gap-1 text-secondary" style="font-size: 0.8rem;">
                                <i class="bi bi-clock"></i>
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-secondary">
                        <i class="bi bi-bell-slash fs-1 opacity-50 mb-3 d-block"></i>
                        <span>You have no notifications at this time.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection