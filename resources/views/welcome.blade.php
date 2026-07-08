<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'E-Library - Digital Library System') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Font (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- AOS (Animate on Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #0b0f19;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Glassmorphic Navbar */
        .navbar-custom {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 20px 0;
            transition: all 0.3s;
        }
        .navbar-custom.scrolled {
            padding: 12px 0;
            background: rgba(15, 23, 42, 0.85);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #ffffff !important;
            letter-spacing: 0.5px;
        }
        .navbar-brand span {
            color: #3b82f6;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.75) !important;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: #ffffff !important;
        }

        /* Hero Section */
        .hero-section {
            padding: 180px 0 100px;
            background: radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.15) 0%, rgba(0, 0, 0, 0) 50%),
                        radial-gradient(circle at 90% 80%, rgba(245, 158, 11, 0.08) 0%, rgba(0, 0, 0, 0) 50%);
            min-height: 85vh;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
        }
        .hero-title span {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 35px;
            line-height: 1.7;
        }

        /* Buttons */
        .btn-custom-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            padding: 14px 28px;
            font-weight: 600;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            transition: all 0.3s;
        }
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
            color: white;
        }

        .btn-custom-outline {
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 14px 28px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s;
        }
        .btn-custom-outline:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.4);
            color: white;
        }

        /* Feature Card */
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 35px;
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(37, 99, 235, 0.2);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(37, 99, 235, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #3b82f6;
            margin-bottom: 25px;
        }

        /* Footer */
        .footer-custom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 40px 0;
            background: #070a10;
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="main-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="bi bi-book-half text-primary"></i>
                E-<span>Library</span>
            </a>
            <button class="navbar-toggler border-secondary-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list text-white fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-3 mt-3 mt-lg-0">
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a href="{{ url('/dashboard') }}" class="btn btn-custom-primary py-2 px-4 fs-9">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="btn btn-custom-primary py-2 px-4 fs-9">Join Now</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-center text-lg-start animate__animated animate__fadeInLeft">
                    <h1 class="hero-title">
                        Empower Your Mind with <span>E-Library</span>
                    </h1>
                    <p class="hero-subtitle">
                        Discover, organize, and lend books with our state-of-the-art catalog system. A modern digital experience built for administrators and readers alike.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-custom-primary d-flex align-items-center gap-2">
                                Access Dashboard <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-custom-primary d-flex align-items-center gap-2">
                                Get Started <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-custom-outline">
                                Create Account
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6 text-center animate__animated animate__fadeInRight">
                    <!-- Inline Glowing Book Illustration -->
                    <svg width="100%" height="320" viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="max-width: 420px; filter: drop-shadow(0 0 25px rgba(37,99,235,0.25));">
                        <!-- Floating sparkles -->
                        <circle cx="100" cy="120" r="4" fill="#3b82f6" class="animate__animated animate__pulse animate__infinite"/>
                        <circle cx="420" cy="180" r="3" fill="#f59e0b" class="animate__animated animate__pulse animate__infinite animate__delay-1s"/>
                        <circle cx="250" cy="80" r="5" fill="#3b82f6" class="animate__animated animate__pulse animate__infinite animate__delay-2s"/>
                        
                        <!-- Book shape -->
                        <path d="M250 320C210 280 120 280 80 280V100C120 100 210 100 250 140C290 100 380 100 420 100V280C380 280 290 280 250 320Z" fill="url(#bookGrad)" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>
                        <path d="M250 140V320" stroke="#3b82f6" stroke-width="3"/>
                        
                        <!-- Glow Definition -->
                        <defs>
                            <linearGradient id="bookGrad" x1="80" y1="100" x2="420" y2="320" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#1e293b"/>
                                <stop offset="0.5" stop-color="#0f172a"/>
                                <stop offset="1" stop-color="#1e3a8a"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section class="py-5" id="features" style="background-color: #070a10;">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-primary fw-bold text-uppercase fs-8" style="letter-spacing: 1px;">Capabilities</span>
                <h2 class="fw-bold mt-2">Comprehensive Management features</h2>
                <p class="text-secondary mx-auto mt-2" style="max-width: 600px; font-size: 0.95rem;">Our library platform combines intuitive administration with real-time operations analytics.</p>
            </div>

            <div class="row g-4 mt-2">
                <!-- Col 1 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-book-half"></i></div>
                        <h5 class="fw-bold">Book Cataloging</h5>
                        <p class="text-secondary fs-7 mb-0">Add, track and edit digital or physical assets. Maintain ISBNs, rack numbers, prices, and quantities easily.</p>
                    </div>
                </div>
                <!-- Col 2 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-arrow-left-right"></i></div>
                        <h5 class="fw-bold">Lending & Return</h5>
                        <p class="text-secondary fs-7 mb-0">Record and manage borrowing operations, track return due dates, and update asset quantities automatically.</p>
                    </div>
                </div>
                <!-- Col 3 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-cash-stack"></i></div>
                        <h5 class="fw-bold">Automatic Fines</h5>
                        <p class="text-secondary fs-7 mb-0">Calculate overdue late return fines dynamically based on customizable parameters.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container text-center text-md-start">
            <div class="row align-items-center justify-content-between">
                <div class="col-12 col-md-6 mb-3 mb-md-0 text-center text-md-start">
                    <span class="navbar-brand d-inline-flex align-items-center gap-2 mb-2" href="#">
                        <i class="bi bi-book-half text-primary"></i>
                        E-<span>Library</span>
                    </span>
                    <p class="text-secondary fs-8 mb-0">&copy; {{ date('Y') }} E-Library. All rights reserved.</p>
                </div>
                <div class="col-12 col-md-6 text-center text-md-end">
                    <span class="text-secondary fs-8">Built on Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();

        // Navbar Scroll Styling
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
