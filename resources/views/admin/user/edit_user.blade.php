@extends('admin.layouts.app')

@section('content')
<main id="mainContent" class="container-fluid main-content">
    <div class="main-content">
        <p class="main-container-title">
            Dashboard <i class="fa-solid fa-angles-right"></i> Master
            <i class="fa-solid fa-angles-right"></i> Edit User
        </p>

        <div class="delivery-challan-top-title-container">
            <h3 class="main-container-title">Edit User</h3>
            <div class="export-addnew-btn0-container">
                <a href="{{ route('user') }}">Go Back</a>
            </div>
        </div>

        <div class="challan-add-main-right-container py-3">
            <div class="form-section client-info-container">
                <h3>User</h3>

                {{-- success/error message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.update', $user->id) }}" class="py-3">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone No. <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="form-control" required />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required />
                        </div>

                        {{-- <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">New Password (Leave blank to keep old)</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password if changing" />
                        </div> --}}

                        {{-- <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password" />
                        </div> --}}

                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password (Leave blank to keep old)</label>
                            <div class="position-relative">
                                <input type="password" name="password" class="form-control pe-5" id="uniquePassword" placeholder="Enter your new password">
                                <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                                    id="uniqueTogglePassword" style="cursor: pointer;">
                                </i>
                            </div>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" class="form-control pe-5" id="uniquePasswordConfirmation" placeholder="Confirm your new password">
                                <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                                    id="uniqueTogglePasswordConfirmation" style="cursor: pointer;">
                                </i>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department / Role <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" required>
                                <option value="">Select Role</option>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit px-4">Update</button>
                        <a href="{{ route('user') }}" class="btn btn-clear px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection




@section('script')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Password Toggle Script -->
<script>
    /**
     * Attach a toggle handler to an icon and input.
     * @param {string} toggleSelector - selector for the eye icon
     * @param {string} inputSelector - selector for the password input
     */
    function attachPasswordToggle(toggleSelector, inputSelector) {
        const toggleEl = document.querySelector(toggleSelector);
        const inputEl = document.querySelector(inputSelector);
        if (!toggleEl || !inputEl) return;

        // click handler
        toggleEl.addEventListener('click', function (e) {
            const isPassword = inputEl.getAttribute('type') === 'password';
            inputEl.setAttribute('type', isPassword ? 'text' : 'password');

            // toggle icon classes (bootstrap-icons)
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');

            // update aria label for accessibility
            this.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });

        // optional: keyboard support (Enter / Space)
        toggleEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    }

    // Attach to both password and confirmation toggles
    attachPasswordToggle('#uniqueTogglePassword', '#uniquePassword');
    attachPasswordToggle('#uniqueTogglePasswordConfirmation', '#uniquePasswordConfirmation');
</script>

@endsection
