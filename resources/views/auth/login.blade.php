<x-guest-layout>
    <style>
        body {
            background: linear-gradient(-45deg, #0f172a, #1e3a8a, #3b82f6, #1d4ed8);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin: 0;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Books background */
        .float-item {
            position: absolute;
            color: rgba(255, 255, 255, 0.05);
            font-size: 5rem;
            pointer-events: none;
            user-select: none;
            z-index: 1;
        }
        .item-1 { top: 10%; left: 10%; animation: floating 8s ease-in-out infinite; }
        .item-2 { top: 75%; left: 15%; animation: floating 10s ease-in-out infinite 1s; }
        .item-3 { top: 20%; right: 12%; animation: floating 7s ease-in-out infinite 2s; }
        .item-4 { top: 70%; right: 10%; animation: floating 9s ease-in-out infinite 0.5s; }

        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(15deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* Particles container */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
        }

        /* Glass Login Card */
        .login-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 28px;
            padding: 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            color: #ffffff;
            z-index: 10;
            position: relative;
        }

        .login-card .logo-area {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-card .logo-area i {
            font-size: 45px;
            color: #f59e0b;
            text-shadow: 0 0 15px rgba(245, 158, 11, 0.4);
        }

        .login-card h2 {
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        /* Form Controls */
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

        /* Checkbox & Links */
        .form-check-input-glass {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            width: 17px;
            height: 17px;
            cursor: pointer;
        }
        .form-check-input-glass:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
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

        /* Login Button */
        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        /* Session Alert styles */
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

    <!-- Floating Background Icons -->
    <i class="bi bi-book float-item item-1"></i>
    <i class="bi bi-bookmark-star float-item item-2"></i>
    <i class="bi bi-journal-text float-item item-3"></i>
    <i class="bi bi-mortarboard float-item item-4"></i>

    <div class="login-card animate__animated animate__zoomIn">
        <div class="logo-area">
            <i class="bi bi-book-half"></i>
            <h2>Sign In</h2>
            <p class="text-white-50 fs-7">Access the Library Portal</p>
        </div>

        @if($errors->any())
            <div class="alert alert-glass">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success bg-opacity-20 border-opacity-30 text-white rounded-3 mb-4 p-2 text-center" style="font-size: 0.88rem;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            <!-- Email Address -->
            <div class="input-group-glass">
                <i class="bi bi-envelope input-icon"></i>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email Address" required autofocus autocomplete="username">
            </div>

            <!-- Password -->
            <div class="input-group-glass">
                <i class="bi bi-lock input-icon"></i>
                <input id="password" type="password" name="password" class="form-control" placeholder="Password" required autocomplete="current-password">
                <i class="bi bi-eye-fill eye-toggle" id="password-toggle"></i>
            </div>

            <!-- Remember me & Forgot Password -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check d-flex align-items-center gap-2">
                    <input id="remember_me" type="checkbox" name="remember" class="form-check-input-glass">
                    <label for="remember_me" class="text-white-50" style="font-size: 0.88rem; cursor: pointer; user-select: none;">Remember me</label>
                </div>

                @if (Route::has('password.request'))
                    <a class="link-glass" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-login" id="submit-btn">
                Log In
            </button>

            <!-- Register Redirect -->
            <div class="text-center mt-4">
                <span class="text-white-50" style="font-size: 0.88rem;">New to portal? </span>
                <a href="{{ route('register') }}" class="link-glass fw-bold text-white text-decoration-underline">Create Account</a>
            </div>
        </form>
    </div>

    <script>
        // Password visibility toggler
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');

        passwordToggle.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon classes
            if (type === 'password') {
                this.classList.remove('bi-eye-slash-fill');
                this.classList.add('bi-eye-fill');
            } else {
                this.classList.remove('bi-eye-fill');
                this.classList.add('bi-eye-slash-fill');
            }
        });

        // Submit form spinner loading state
        const loginForm = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');

        loginForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Logging in...';
        });
    </script>
</x-guest-layout>
