<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Library Management System')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <style>
        :root {
            --primary-color: #2563EB;
            --primary-hover: #1D4ED8;
            --success-color: #22C55E;
            --danger-color: #EF4444;
            --warning-color: #F59E0B;
            --dark-color: #1E293B;
            --light-color: #F8FAFC;
            
            --bg-color: #F4F7FC;
            --card-bg: rgba(255, 255, 255, 0.8);
            --card-border: rgba(255, 255, 255, 0.4);
            --border-color: rgba(226, 232, 240, 0.8);
            --text-primary: #1E293B;
            --text-secondary: #64748B;
            
            --sidebar-bg: linear-gradient(180deg, #1E293B, #0F172A);
            --sidebar-text: rgba(255, 255, 255, 0.8);
            --sidebar-text-hover: #ffffff;
            --sidebar-active-bg: rgba(255, 255, 255, 0.15);
            
            --navbar-bg: rgba(255, 255, 255, 0.8);
            --navbar-border: rgba(226, 232, 240, 0.8);
            --glass-blur: blur(12px);
            --box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        [data-bs-theme="dark"] {
            --bg-color: #0B0F19;
            --card-bg: rgba(15, 23, 42, 0.7);
            --card-border: rgba(255, 255, 255, 0.08);
            --border-color: rgba(51, 65, 85, 0.5);
            --text-primary: #F8FAFC;
            --text-secondary: #94A3B8;
            
            --sidebar-bg: linear-gradient(180deg, #0F172A, #020617);
            --sidebar-text: rgba(248, 250, 252, 0.8);
            --sidebar-text-hover: #ffffff;
            --sidebar-active-bg: rgba(255, 255, 255, 0.1);
            
            --navbar-bg: rgba(15, 23, 42, 0.8);
            --navbar-border: rgba(51, 65, 85, 0.5);
            --box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            --light-color: #0F172A;
            --dark-color: #F8FAFC;
        }

        * {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.1s ease;
        }

        body {
            margin: 0;
            background-color: var(--bg-color);
            color: var(--text-primary);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.4);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.6);
        }

        /* Sidebar Container */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100vh;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1030;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
        }

        #sidebar.collapsed {
            width: 85px;
        }

        /* Sidebar Header (Logo) */
        #sidebar .sidebar-logo {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
            white-space: nowrap;
        }

        #sidebar .sidebar-logo i {
            font-size: 28px;
            color: var(--warning-color);
            margin-right: 15px;
            transition: margin 0.3s;
        }

        #sidebar.collapsed .sidebar-logo i {
            margin-right: 0;
        }

        #sidebar .logo-text {
            display: flex;
            flex-direction: column;
            transition: opacity 0.25s ease;
        }

        #sidebar.collapsed .logo-text {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }

        /* Sidebar User Profile */
        #sidebar .sidebar-user {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            overflow: hidden;
            white-space: nowrap;
            transition: all 0.3s;
        }

        #sidebar.collapsed .sidebar-user {
            padding: 20px 15px;
        }

        #sidebar .sidebar-user .avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--success-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            margin-right: 15px;
            transition: margin 0.3s;
        }

        #sidebar.collapsed .sidebar-user .avatar {
            margin-right: 0;
        }

        #sidebar .sidebar-user .user-info {
            display: flex;
            flex-direction: column;
            transition: opacity 0.25s ease;
        }

        #sidebar.collapsed .sidebar-user .user-info {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }

        /* Sidebar Menu */
        #sidebar .sidebar-menu {
            list-style: none;
            padding: 15px 10px;
            margin: 0;
            overflow-y: auto;
            flex: 1;
        }

        #sidebar .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        #sidebar .sidebar-menu li {
            margin-bottom: 5px;
            position: relative;
        }

        #sidebar .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: var(--sidebar-text);
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
            white-space: nowrap;
            overflow: hidden;
        }

        #sidebar .sidebar-menu li a i {
            font-size: 20px;
            margin-right: 15px;
            width: 24px;
            text-align: center;
            transition: margin 0.3s;
        }

        #sidebar.collapsed .sidebar-menu li a i {
            margin-right: 0;
        }

        #sidebar .sidebar-menu li a span {
            font-weight: 500;
            font-size: 0.95rem;
            transition: opacity 0.25s ease;
        }

        #sidebar.collapsed .sidebar-menu li a span {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }

        #sidebar .sidebar-menu li a:hover {
            color: var(--sidebar-text-hover);
            background-color: var(--sidebar-active-bg);
            transform: translateX(4px);
        }

        #sidebar.collapsed .sidebar-menu li a:hover {
            transform: none;
        }

        #sidebar .sidebar-menu li a.active {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary-color), rgba(37, 99, 235, 0.7));
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        /* Sidebar Footer (Logout) */
        #sidebar .sidebar-footer {
            padding: 15px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        #sidebar .sidebar-footer button {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: #FDA4AF;
            border-radius: 12px;
            background: transparent;
            border: none;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
            white-space: nowrap;
            overflow: hidden;
            font-weight: 500;
        }

        #sidebar .sidebar-footer button i {
            font-size: 20px;
            margin-right: 15px;
            width: 24px;
            text-align: center;
            transition: margin 0.3s;
        }

        #sidebar.collapsed .sidebar-footer button i {
            margin-right: 0;
        }

        #sidebar .sidebar-footer button span {
            transition: opacity 0.25s ease;
        }

        #sidebar.collapsed .sidebar-footer button span {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }

        #sidebar .sidebar-footer button:hover {
            background-color: rgba(239, 68, 68, 0.15);
            color: #EF4444;
            transform: translateX(4px);
        }

        #sidebar.collapsed .sidebar-footer button:hover {
            transform: none;
        }

        /* Content Container */
        #content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #sidebar.collapsed + #content {
            margin-left: 85px;
        }

        /* Top Navbar */
        .top-navbar {
            height: 75px;
            background: var(--navbar-bg);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            border-bottom: 1px solid var(--navbar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--box-shadow);
        }

        /* Glassmorphism Cards */
        .card {
            background: var(--card-bg);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 24px;
            font-weight: 600;
        }

        .card-body {
            padding: 24px;
        }

        /* Buttons Redesign */
        .btn {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
            box-shadow: 0 4px 14px rgba(34, 197, 94, 0.2);
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(34, 197, 94, 0.3);
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.2);
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.3);
        }

        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
            color: white;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.2);
        }

        .btn-warning:hover {
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.3);
        }

        /* Modern Tables */
        .table {
            color: var(--text-primary);
        }

        .table thead th {
            background-color: transparent !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 12px 16px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.03) !important;
        }

        .table td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        /* Badge Customization */
        .badge {
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
        }
        
        .bg-primary {
            background-color: rgba(37, 99, 235, 0.15) !important;
            color: var(--primary-color) !important;
        }
        
        .bg-success {
            background-color: rgba(34, 197, 94, 0.15) !important;
            color: var(--success-color) !important;
        }
        
        .bg-danger {
            background-color: rgba(239, 68, 68, 0.15) !important;
            color: var(--danger-color) !important;
        }
        
        .bg-warning {
            background-color: rgba(245, 158, 11, 0.15) !important;
            color: var(--warning-color) !important;
        }

        /* Modern Forms Inputs */
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.5);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.95rem;
            color: var(--text-primary);
            transition: all 0.25s ease-in-out;
        }

        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select {
            background-color: rgba(15, 23, 42, 0.4);
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--card-bg);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            color: var(--text-primary);
        }

        .form-label {
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        /* Content spacing */
        .content-area {
            padding: 24px;
            flex: 1;
        }

        /* Mobile Adjustments */
        @media(max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
                width: 270px !important;
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #content {
                margin-left: 0 !important;
            }
            .top-navbar {
                padding: 0 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar-expanded">
        <!-- Logo -->
        <div class="sidebar-logo">
            <i class="bi bi-book-half"></i>
            <div class="logo-text">
                <span class="fw-bold fs-5 text-white" style="letter-spacing: 0.5px;">E-Library</span>
                <span class="text-light opacity-50" style="font-size: 11px;">Management System</span>
            </div>
        </div>

        <!-- User Profile Panel -->
        <div class="sidebar-user">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="user-info">
                <span class="fw-bold text-white fs-6">{{ auth()->user()->name }}</span>
                <span class="text-light opacity-50" style="font-size: 11px;">System Admin</span>
            </div>
        </div>

        <!-- Menu Navigation -->
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Books">
                    <i class="bi bi-book-fill"></i>
                    <span>Books</span>
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Categories">
                    <i class="bi bi-folder-fill"></i>
                    <span>Categories</span>
                </a>
            </li>
            @if(Route::has('authors.index'))
            <li>
                <a href="{{ route('authors.index') }}" class="{{ request()->routeIs('authors.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Authors">
                    <i class="bi bi-pencil-square"></i>
                    <span>Authors</span>
                </a>
            </li>
            @endif
            <li>
                <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Members">
                    <i class="bi bi-people-fill"></i>
                    <span>Members</span>
                </a>
            </li>
            <li>
                <a href="{{ route('borrows.index') }}" class="{{ request()->routeIs('borrows.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Borrow Books">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Borrow Books</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reports.borrow') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Reports">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li>
                <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Notifications">
                    <i class="bi bi-bell-fill"></i>
                    <span>Notifications</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Settings">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>

        <!-- Sidebar Footer (Logout) -->
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" data-bs-toggle="tooltip" data-bs-placement="right" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn border-0 p-1 d-none d-lg-block" id="collapse-toggle" style="color: var(--text-primary);">
                    <i class="bi bi-justify fs-4"></i>
                </button>
                <button class="btn border-0 p-1 d-lg-none" id="menu-toggle" style="color: var(--text-primary);">
                    <i class="bi bi-list fs-4"></i>
                </button>
                
                <!-- Search Box -->
                <div class="d-none d-md-flex align-items-center bg-light-subtle px-3 py-1.5 rounded-pill border border-secondary-subtle">
                    <i class="bi bi-search text-secondary me-2"></i>
                    <input type="text" placeholder="Search system..." class="border-0 bg-transparent" style="outline: none; font-size: 0.9rem; color: var(--text-primary);">
                </div>
            </div>

            <!-- Welcome Message / Live Date -->
            <div class="d-none d-xl-flex flex-column text-center">
                <span class="fw-semibold text-secondary-emphasis" style="font-size: 0.9rem;">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </span>
                <span class="text-secondary" style="font-size: 0.75rem;" id="live-date">
                    Loading Date...
                </span>
            </div>

            <!-- Right Controls -->
            <div class="d-flex align-items-center gap-3">
                <!-- Theme Toggle -->
                <button class="btn btn-link p-1 text-decoration-none border-0" id="dark-theme-toggle">
                    <i class="bi bi-moon-stars-fill fs-5 text-secondary"></i>
                </button>

                <!-- Notification Bell -->
                <a href="{{ route('notifications.index') }}" class="btn btn-link p-1 position-relative text-decoration-none border-0">
                    <i class="bi bi-bell-fill fs-5 text-secondary"></i>
                    @php
                        $count = auth()->user()->unreadNotifications->count();
                    @endphp
                    @if($count)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white p-1">
                        {{ $count }}
                    </span>
                    @endif
                </a>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light-subtle dropdown-toggle d-flex align-items-center gap-2 border border-secondary-subtle py-1.5 px-3 rounded-pill" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 25px; height: 25px; font-size: 12px; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-sm-inline" style="font-size: 0.9rem;">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-2 rounded-4">
                        <li>
                            <a class="dropdown-item rounded-3 py-2" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2 text-primary"></i> Profile Setting
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Content Area -->
        <div class="content-area animate__animated animate__fadeIn">
            @yield('content')
            @isset($slot)
                {{ $slot }}
            @endisset
        </div>

        <!-- Footer -->
        @include('partials.footer')
    </div>

    <!-- Scripts -->
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Init AOS
            AOS.init({
                duration: 800,
                once: true
            });

            // Toggle Sidebar Collapsed state (Desktop)
            const collapseToggle = document.getElementById('collapse-toggle');
            const sidebar = document.getElementById('sidebar');
            
            // Tooltip Init Helper
            let tooltips = [];
            function initTooltips() {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltips = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
            function destroyTooltips() {
                tooltips.forEach(t => t.dispose());
                tooltips = [];
            }

            if (collapseToggle) {
                collapseToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    if (sidebar.classList.contains('collapsed')) {
                        initTooltips();
                    } else {
                        destroyTooltips();
                    }
                });
            }

            // Mobile Menu Slide-in
            const menuToggle = document.getElementById('menu-toggle');
            if (menuToggle) {
                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('show');
                });
            }

            // Clicking outside mobile sidebar closes it
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    if (!sidebar.contains(e.target) && sidebar.classList.contains('show')) {
                        sidebar.classList.remove('show');
                    }
                }
            });

            // Live Time Indicator
            const liveDateEl = document.getElementById('live-date');
            if (liveDateEl) {
                function updateLiveDate() {
                    const now = new Date();
                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                    liveDateEl.innerHTML = now.toLocaleDateString('en-US', options);
                }
                updateLiveDate();
                setInterval(updateLiveDate, 1000);
            }

            // Toggle Dark Mode
            const htmlEl = document.documentElement;
            const themeToggle = document.getElementById('dark-theme-toggle');

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            htmlEl.setAttribute('data-bs-theme', savedTheme);
            updateThemeIcon(savedTheme);

            themeToggle.addEventListener('click', () => {
                const currentTheme = htmlEl.getAttribute('data-bs-theme');
                const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                htmlEl.setAttribute('data-bs-theme', nextTheme);
                localStorage.setItem('theme', nextTheme);
                updateThemeIcon(nextTheme);
            });

            function updateThemeIcon(theme) {
                if (theme === 'dark') {
                    themeToggle.innerHTML = '<i class="bi bi-sun-fill fs-5 text-warning"></i>';
                } else {
                    themeToggle.innerHTML = '<i class="bi bi-moon-stars-fill fs-5 text-secondary"></i>';
                }
            }

            // SweetAlert2 Alerts for Session messages
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Done!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    background: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#0F172A' : '#ffffff',
                    color: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#f8fafc' : '#1e293b'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: "{{ session('error') }}",
                    timer: 4000,
                    showConfirmButton: true,
                    confirmButtonColor: '#2563EB',
                    background: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#0F172A' : '#ffffff',
                    color: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#f8fafc' : '#1e293b'
                });
            @endif

            // Global Delete Confirmation Interceptor
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (form.matches('form') && form.querySelector('input[name="_method"][value="DELETE"]')) {
                    // Check if SweetAlert has already confirmed this form
                    if (form.dataset.confirmed === "true") {
                        return; // let form submit
                    }
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This item will be deleted permanently!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#64748B',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        background: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#0F172A' : '#ffffff',
                        color: htmlEl.getAttribute('data-bs-theme') === 'dark' ? '#f8fafc' : '#1e293b'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.dataset.confirmed = "true";
                            form.submit();
                        }
                    });
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>