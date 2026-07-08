<section>
    <header class="mb-4">
        <h5 class="fw-bold mb-1 text-primary-emphasis">
            {{ __('Profile Information') }}
        </h5>
        <p class="text-secondary fs-7 mb-0">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="needs-validation" id="profile-info-form">
        @csrf
        @method('patch')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Name</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle">
                    <i class="bi bi-person-fill text-secondary"></i>
                </span>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-control border-secondary-subtle @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle">
                    <i class="bi bi-envelope-fill text-secondary"></i>
                </span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-control border-secondary-subtle @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="fs-7 text-secondary">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="btn btn-link p-0 fs-7 align-baseline text-decoration-none">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success fw-semibold fs-7">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-primary" id="save-profile-btn">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success fs-7" id="profile-success-lbl"><i class="bi bi-check-circle-fill"></i> {{ __('Saved.') }}</span>
                <script>
                    setTimeout(() => {
                        const lbl = document.getElementById('profile-success-lbl');
                        if (lbl) lbl.style.display = 'none';
                    }, 4000);
                </script>
            @endif
        </div>
    </form>
</section>

<script>
    const profileForm = document.getElementById('profile-info-form');
    const saveProfileBtn = document.getElementById('save-profile-btn');
    if (profileForm) {
        profileForm.addEventListener('submit', function() {
            saveProfileBtn.disabled = true;
            saveProfileBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
        });
    }
</script>
