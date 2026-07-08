<section>
    <header class="mb-4">
        <h5 class="fw-bold mb-1 text-primary-emphasis">
            {{ __('Update Password') }}
        </h5>
        <p class="text-secondary fs-7 mb-0">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="needs-validation" id="password-update-form">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Current Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle">
                    <i class="bi bi-shield-lock-fill text-secondary"></i>
                </span>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="form-control border-secondary-subtle @error('current_password', 'updatePassword') is-invalid @enderror"
                    autocomplete="current-password">
                <span class="input-group-text bg-transparent border-secondary-subtle eye-toggle-pass" style="cursor: pointer;">
                    <i class="bi bi-eye-fill text-secondary"></i>
                </span>
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">New Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle">
                    <i class="bi bi-lock-fill text-secondary"></i>
                </span>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="form-control border-secondary-subtle @error('password', 'updatePassword') is-invalid @enderror"
                    autocomplete="new-password">
                <span class="input-group-text bg-transparent border-secondary-subtle eye-toggle-pass" style="cursor: pointer;">
                    <i class="bi bi-eye-fill text-secondary"></i>
                </span>
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle">
                    <i class="bi bi-lock-fill text-secondary"></i>
                </span>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="form-control border-secondary-subtle @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                    autocomplete="new-password">
                <span class="input-group-text bg-transparent border-secondary-subtle eye-toggle-pass" style="cursor: pointer;">
                    <i class="bi bi-eye-fill text-secondary"></i>
                </span>
                @error('password_confirmation', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-primary" id="save-password-btn">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success fs-7" id="password-success-lbl"><i class="bi bi-check-circle-fill"></i> {{ __('Saved.') }}</span>
                <script>
                    setTimeout(() => {
                        const lbl = document.getElementById('password-success-lbl');
                        if (lbl) lbl.style.display = 'none';
                    }, 4000);
                </script>
            @endif
        </div>
    </form>
</section>

<script>
    // Eye toggles for all password inputs in this section
    document.querySelectorAll('#password-update-form .eye-toggle-pass').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            if (type === 'password') {
                icon.classList.remove('bi-eye-slash-fill');
                icon.classList.add('bi-eye-fill');
            } else {
                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye-slash-fill');
            }
        });
    });

    const passForm = document.getElementById('password-update-form');
    const savePassBtn = document.getElementById('save-password-btn');
    if (passForm) {
        passForm.addEventListener('submit', function() {
            savePassBtn.disabled = true;
            savePassBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Updating...';
        });
    }
</script>
