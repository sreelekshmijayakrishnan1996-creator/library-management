<footer class="py-4 mt-auto border-top border-secondary-subtle bg-body-tertiary">
    <div class="container-fluid px-4">
        <div class="row align-items-center justify-content-between">
            <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                <span class="text-secondary" style="font-size: 0.88rem;">
                    &copy; {{ date('Y') }} <a href="{{ route('dashboard') }}" class="text-primary text-decoration-none fw-semibold">E-Library</a>. All rights reserved.
                </span>
            </div>
            <div class="col-12 col-md-6 text-center text-md-end">
                <span class="text-secondary" style="font-size: 0.85rem;">
                    System Status: <span class="badge bg-success">Online</span> | Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                </span>
            </div>
        </div>
    </div>
</footer>