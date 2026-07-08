@extends('layouts.app')

@section('title', 'Admin Dashboard - E-Library')

@section('content')
<div class="container-fluid px-0">
    <!-- Breadcrumb & Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4" data-aos="fade-down">
        <div>
            <h3 class="fw-bold mb-1 text-primary-emphasis">Dashboard</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Overview</li>
                </ol>
            </nav>
        </div>
        <div class="mt-3 mt-md-0 bg-white dark-card p-2 rounded-3 border border-secondary-subtle d-flex align-items-center gap-2">
            <span class="badge bg-success p-2"><i class="bi bi-circle-fill animate__animated animate__flash animate__infinite" style="font-size: 8px;"></i> LIVE</span>
            <small class="text-secondary fw-semibold">System Analytics</small>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="row g-4 mb-5" data-aos="fade-up">
        <!-- Total Books -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 h-100 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #2563eb, #1d4ed8);">
                <div class="card-body p-4 text-white d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 fs-7 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Books</span>
                        <h2 class="fw-bold mb-0 mt-1" style="font-size: 2.2rem;">{{ $totalBooks  }}</h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-book-fill fs-3 text-white"></i>
                    </div>
                </div>
                <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: rgba(255,255,255,0.2);"></div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 h-100 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #10b981, #059669);">
                <div class="card-body p-4 text-white d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 fs-7 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Categories</span>
                        <h2 class="fw-bold mb-0 mt-1" style="font-size: 2.2rem;">{{ $categoriesCount }}</h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-folder-fill fs-3 text-white"></i>
                    </div>
                </div>
                <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: rgba(255,255,255,0.2);"></div>
            </div>
        </div>

        <!-- Total Members -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 h-100 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                <div class="card-body p-4 text-white d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 fs-7 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Members</span>
                        <h2 class="fw-bold mb-0 mt-1" style="font-size: 2.2rem;">{{ $membersCount }}</h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-people-fill fs-3 text-white"></i>
                    </div>
                </div>
                <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: rgba(255,255,255,0.2);"></div>
            </div>
        </div>

        <!-- Active Borrows -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 h-100 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <div class="card-body p-4 text-white d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 fs-7 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Active Borrows</span>
                        <h2 class="fw-bold mb-0 mt-1" style="font-size: 2.2rem;">{{ $borrowsCount }}</h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-arrow-left-right fs-3 text-white"></i>
                    </div>
                </div>
                <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: rgba(255,255,255,0.2);"></div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-5" data-aos="fade-up">
        <!-- Borrowing Status Doughnut -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-pie-chart-fill me-2 text-primary"></i> Borrowing Status</span>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center" style="min-height: 320px;">
                    <div style="width: 80%; max-width: 250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrow Trends Line Chart -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-graph-up me-2 text-primary"></i> Borrowing Trends (Last 7 Days)</span>
                </div>
                <div class="card-body d-flex align-items-center" style="min-height: 320px;">
                    <canvas id="trendChart" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Lists Row -->
    <div class="row g-4" data-aos="fade-up">
        <!-- Low Stock Books -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Low Stock Books</span>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-4">Title</th>
                                    <th>Quantity</th>
                                    <th class="pe-4">Available</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockBooks as $book)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $book->title }}</td>
                                        <td><span class="badge bg-warning">{{ $book->quantity }}</span></td>
                                        <td class="pe-4"><span class="badge bg-danger">{{ $book->available_quantity }} left</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No low stock books</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Members -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success"><i class="bi bi-people-fill me-2"></i> Recent Members</span>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-4">Member</th>
                                    <th>Membership No</th>
                                    <th class="pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMembers as $member)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $member->user->name }}</td>
                                        <td><code>{{ $member->membership_no }}</code></td>
                                        <td class="pe-4">
                                            @if($member->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No recent members</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Borrows -->
        <div class="col-xl-4 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-primary"><i class="bi bi-arrow-left-right me-2"></i> Recent Borrows</span>
                    <a href="{{ route('borrows.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-4">Book</th>
                                    <th>Member</th>
                                    <th class="pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBorrows as $borrow)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $borrow->book->title }}</td>
                                        <td>{{ $borrow->member->user->name }}</td>
                                        <td class="pe-4">
                                            @if($borrow->status == 'Borrowed')
                                                <span class="badge bg-primary">Borrowed</span>
                                            @else
                                                <span class="badge bg-success">Returned</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No recent borrows</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const labelColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : 'rgba(100, 116, 139, 0.06)';

        // Doughnut Chart (Borrowing Status)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Borrowed', 'Returned'],
                datasets: [{
                    data: [{{ $borrowedCount }}, {{ $returnedCount }}],
                    backgroundColor: ['#2563eb', '#22c55e'],
                    borderWidth: isDark ? 2 : 1,
                    borderColor: isDark ? '#1e293b' : '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: labelColor,
                            font: { family: 'Poppins', size: 12 }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Area Line Chart (Borrow Trends)
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const gradient = trendCtx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($trendLabels) !!},
                datasets: [{
                    label: 'Books Borrowed',
                    data: {!! json_encode($trendData) !!},
                    borderColor: '#2563eb',
                    borderWidth: 3,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointBackgroundColor: '#2563eb',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: {
                            color: labelColor,
                            font: { family: 'Poppins', size: 11 }
                        }
                    },
                    y: {
                        grid: { color: gridColor },
                        ticks: {
                            color: labelColor,
                            font: { family: 'Poppins', size: 11 },
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
@endpush