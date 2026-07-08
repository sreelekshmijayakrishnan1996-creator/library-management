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
            max-width: 460px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            color: #ffffff;
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
        }

        .link-glass {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.88rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .link-glass:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>

    <div class="login-card animate__animated animate__zoomIn">
        <div class="text-center mb-4">
            <i class="bi bi-envelope-open-fill text-warning fs-1"></i>
            <h2 class="mt-2">Verify Email</h2>
            <p class="text-white-50" style="font-size: 0.88rem;">Thanks for signing up! Please verify your email address by clicking the link we just sent to you. If you didn't receive it, we will happily send another.</p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success bg-opacity-20 border-opacity-30 text-white rounded-3 mb-4 p-3 text-center" style="font-size: 0.88rem;">
                A new verification link has been sent to the email address you provided.
            </div>
        @endif

        <div class="d-flex flex-column gap-3 mt-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-login w-100">
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="text-center">
                @csrf
                <button type="submit" class="btn btn-link link-glass border-0">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
