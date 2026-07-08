<x-guest-layout>
    <style>
        body {
            background-color: #0b0f19;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .split-container {
            min-height: 100vh;
        }

        /* Left side Illustration panel */
        .illustration-panel {
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #1d4ed8);
            position: relative;
            overflow: hidden;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .illustration-content {
            z-index: 10;
            max-width: 500px;
            text-align: center;
            position: relative;
        }

        /* Inline floating items in illustration panel */
        .float-book {
            position: absolute;
            color: rgba(255, 255, 255, 0.05);
            font-size: 5rem;
            pointer-events: none;
            user-select: none;
            z-index: 1;
        }
        .fb-1 { top: 10%; left: 15%; animation: floatLeft 9s ease-in-out infinite; }
        .fb-2 { bottom: 15%; left: 20%; animation: floatLeft 11s ease-in-out infinite 1s; }
        .fb-3 { top: 15%; right: 15%; animation: floatLeft 8s ease-in-out infinite 2s; }
        .fb-4 { bottom: 10%; right: 15%; animation: floatLeft 10s ease-in-out infinite 0.5s; }

        @keyframes floatLeft {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(8deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .quote-box {
            margin-top: 50px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-left: 4px solid #f59e0b;
            border-radius: 16px;
            padding: 24px;
            text-align: left;
            transition: all 0.3s;
        }

        #quote-text {
            font-style: italic;
            font-size: 1.15rem;
            line-height: 1.6;
            margin-bottom: 10px;
            transition: opacity 0.5s ease-in-out;
        }

        #quote-author {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            transition: opacity 0.5s ease-in-out;
        }

        /* Right Side Form Panel */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: radial-gradient(circle at 70% 30%, #1e293b 0%, #0b0f19 80%);
            position: relative;
        }

        /* Register Card */
        .register-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            color: #ffffff;
            z-index: 10;
        }

        .register-card h2 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .input-group-glass {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-glass i.input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            font-size: 1.1rem;
            z-index: 5;
        }

        .input-group-glass .form-control {
            background: rgba(255, 255, 255, 0.07) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            border-radius: 12px !important;
            padding: 14px 16px 14px 45px !important;
            color: #ffffff !important;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .input-group-glass .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .input-group-glass .form-control:focus {
            background: rgba(255, 255, 255, 0.15) !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25) !important;
        }

        .eye-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.6);
            z-index: 5;
            transition: color 0.2s;
        }

        .eye-toggle:hover {
            color: #ffffff;
        }

        /* Register Button */
        .btn-register {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .link-glass {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.88rem;
            text-decoration: none;
            transition: color 0.2s;
        }

        .link-glass:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .alert-glass {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.88rem;
        }
    </style>

    <div class="container-fluid p-0">
        <div class="row g-0 split-container">
            
            <!-- Left Panel (Illustration) -->
            <div class="col-lg-6 d-none d-lg-flex illustration-panel">
                <i class="bi bi-book float-book fb-1"></i>
                <i class="bi bi-mortarboard float-book fb-2"></i>
                <i class="bi bi-journal-check float-book fb-3"></i>
                <i class="bi bi-bookmark-fill float-book fb-4"></i>

                <div class="illustration-content animate__animated animate__fadeInLeft">
                    <!-- Inline open book SVG -->
                    <svg width="150" height="150" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-4">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                    <h1 class="fw-bold display-5">E-Library Portal</h1>
                    <p class="text-white-50 fs-5 mt-2">Unlock Knowledge, Spark Discovery</p>
                    
                    <!-- Quote Container -->
                    <div class="quote-box">
                        <div id="quote-text">"There is no friend as loyal as a book."</div>
                        <div id="quote-author">— Ernest Hemingway</div>
                    </div>
                </div>
            </div>

            <!-- Right Panel (Registration Card) -->
            <div class="col-lg-6 form-panel">
                <div class="register-card animate__animated animate__fadeInRight">
                    <h2>Create Account</h2>
                    <p class="text-white-50 fs-7 mb-4">Join the digital library network today</p>

                    @if($errors->any())
                        <div class="alert alert-glass">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="register-form">
                        @csrf

                        <!-- Name -->
                        <div class="input-group-glass">
                            <i class="bi bi-person input-icon"></i>
                            <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Full Name" required autofocus autocomplete="name">
                        </div>

                        <!-- Email Address -->
                        <div class="input-group-glass">
                            <i class="bi bi-envelope input-icon"></i>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email Address" required autocomplete="username">
                        </div>

                        <!-- Password -->
                        <div class="input-group-glass mb-1">
                            <i class="bi bi-lock input-icon"></i>
                            <input id="password" type="password" name="password" class="form-control" placeholder="Password" required autocomplete="new-password">
                            <i class="bi bi-eye-fill eye-toggle" id="password-toggle"></i>
                        </div>

                        <!-- Password Strength Visual Bar -->
                        <div class="mb-3 px-1">
                            <div class="progress" style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px;">
                                <div id="strength-bar" class="progress-bar bg-danger" style="width: 0%; transition: all 0.3s;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small id="strength-text" style="font-size: 0.75rem; font-weight: 500;"></small>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="input-group-glass">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required autocomplete="new-password">
                            <i class="bi bi-eye-fill eye-toggle" id="password-confirm-toggle"></i>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-register" id="submit-btn">
                            Sign Up
                        </button>

                        <!-- Already Registered Redirect -->
                        <div class="text-center mt-4">
                            <span class="text-white-50" style="font-size: 0.88rem;">Already have an account? </span>
                            <a href="{{ route('login') }}" class="link-glass fw-bold text-white text-decoration-underline">Sign In</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Quote Rotator System
        const quotes = [
            { text: "There is no friend as loyal as a book.", author: "Ernest Hemingway" },
            { text: "A room without books is like a body without a soul.", author: "Marcus Tullius Cicero" },
            { text: "Reading is essential for those who seek to rise above the ordinary.", author: "Jim Rohn" },
            { text: "Today a reader, tomorrow a leader.", author: "Margaret Fuller" }
        ];
        let quoteIndex = 0;
        const quoteTextEl = document.getElementById('quote-text');
        const quoteAuthorEl = document.getElementById('quote-author');

        if (quoteTextEl && quoteAuthorEl) {
            setInterval(() => {
                quoteIndex = (quoteIndex + 1) % quotes.length;
                quoteTextEl.style.opacity = 0;
                quoteAuthorEl.style.opacity = 0;
                setTimeout(() => {
                    quoteTextEl.innerHTML = `"${quotes[quoteIndex].text}"`;
                    quoteAuthorEl.innerHTML = `— ${quotes[quoteIndex].author}`;
                    quoteTextEl.style.opacity = 1;
                    quoteAuthorEl.style.opacity = 1;
                }, 500);
            }, 6000);
        }

        // Passwords Eye Toggles
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');
        const confirmInput = document.getElementById('password_confirmation');
        const confirmToggle = document.getElementById('password-confirm-toggle');

        function setupEyeToggle(input, toggle) {
            toggle.addEventListener('click', function () {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                if (type === 'password') {
                    this.classList.remove('bi-eye-slash-fill');
                    this.classList.add('bi-eye-fill');
                } else {
                    this.classList.remove('bi-eye-fill');
                    this.classList.add('bi-eye-slash-fill');
                }
            });
        }
        setupEyeToggle(passwordInput, passwordToggle);
        setupEyeToggle(confirmInput, confirmToggle);

        // Password Strength Indicator Logic
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');

        passwordInput.addEventListener('input', function() {
            const val = passwordInput.value;
            let score = 0;
            
            if (val.length === 0) {
                strengthBar.style.width = '0%';
                strengthText.innerText = '';
                return;
            }
            
            if (val.length >= 6) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[a-z]/.test(val)) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            
            if (val.length < 6) {
                strengthBar.style.width = '25%';
                strengthBar.className = 'progress-bar bg-danger';
                strengthText.innerText = 'Too short (min 6 chars)';
                strengthText.style.color = '#ef4444';
            } else if (score <= 2) {
                strengthBar.style.width = '50%';
                strengthBar.className = 'progress-bar bg-warning';
                strengthText.innerText = 'Weak Password';
                strengthText.style.color = '#f59e0b';
            } else if (score === 3 || score === 4) {
                strengthBar.style.width = '75%';
                strengthBar.className = 'progress-bar bg-info';
                strengthText.innerText = 'Good Password';
                strengthText.style.color = '#0ea5e9';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.className = 'progress-bar bg-success';
                strengthText.innerText = 'Strong Password';
                strengthText.style.color = '#22c55e';
            }
        });

        // Submit button loading animation state
        const registerForm = document.getElementById('register-form');
        const submitBtn = document.getElementById('submit-btn');

        registerForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Registering...';
        });
    </script>
</x-guest-layout>
