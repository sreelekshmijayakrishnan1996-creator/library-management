<section>
    <header class="mb-4">
        <h5 class="fw-bold mb-1 text-danger">
            {{ __('Delete Account') }}
        </h5>
        <p class="text-secondary fs-7 mb-0">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <!-- Trigger Button -->
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        {{ __('Delete Account') }}
    </button>

    <!-- Bootstrap 5 Modal -->
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form method="post" action="{{ route('profile.destroy') }}" id="delete-user-form">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger" id="confirmUserDeletionModalLabel">
                            {{ __('Delete Account Confirmation') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-secondary fs-7 mb-4">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your account password to confirm deletion.') }}
                        </p>

                        <!-- Password confirmation -->
                        <div class="mb-3">
                            <label for="delete_password" class="form-label fw-semibold text-secondary">Account Password</label>
                            <input
                                id="delete_password"
                                name="password"
                                type="password"
                                class="form-control border-secondary-subtle @error('password', 'userDeletion') is-invalid @enderror"
                                placeholder="{{ __('Verify Password') }}"
                                required>
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pt-0 gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn btn-danger" id="confirm-delete-btn">
                            {{ __('Permanently Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Auto-trigger modal on validation errors -->
    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const myModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
                myModal.show();
            });
        </script>
    @endif
</section>

<script>
    const delForm = document.getElementById('delete-user-form');
    const confirmDelBtn = document.getElementById('confirm-delete-btn');
    if (delForm) {
        delForm.addEventListener('submit', function() {
            confirmDelBtn.disabled = true;
            confirmDelBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Deleting...';
        });
    }
</script>
