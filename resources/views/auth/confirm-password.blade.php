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
            margin: 0;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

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
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .input-group-glass {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-glass i {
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
            font-size: 0.95rem;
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
        }

        .btn-login {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
        }

        .alert-glass {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
    </style>

    <div class="login-card animate__animated animate__zoomIn">
        <div class="text-center mb-4">
            <i class="bi bi-shield-fill-check text-warning fs-1"></i>
            <h2 class="mt-2">Confirm Password</h2>
            <p class="text-white-50 style" style="font-size: 0.88rem;">This is a secure area of the system. Please verify your password before proceeding.</p>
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

        <form method="POST" action="{{ route('password.confirm') }}" id="confirm-form">
            @csrf

            <!-- Password -->
            <div class="input-group-glass">
                <i class="bi bi-lock"></i>
                <input id="password" type="password" name="password" class="form-control" placeholder="Password" required autocomplete="current-password">
                <i class="bi bi-eye-fill eye-toggle" id="password-toggle"></i>
            </div>

            <button type="submit" class="btn btn-login" id="submit-btn">
                Confirm Password
            </button>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');
        if (passwordToggle) {
            passwordToggle.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                if (type === 'password') {
                    this.classList.remove('bi-eye-slash-fill');
                    this.classList.add('bi-eye-fill');
                } else {
                    this.classList.remove('bi-eye-fill');
                    this.classList.add('bi-eye-slash-fill');
                }
            });
        }

        const confirmForm = document.getElementById('confirm-form');
        const submitBtn = document.getElementById('submit-btn');
        if (confirmForm) {
            confirmForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Verifying...';
            });
        }
    </script>
</x-guest-layout>
