<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unique Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .unique-login-body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .unique-login-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
        }

        .unique-login-title {
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
        }

        .unique-eye-btn {
            border: none;
            background: none;
        }

        .unique-forgot-link,
        .unique-signup-link {
            text-decoration: none;
            font-size: 14px;
            color: #E65127;
        }

        .unique-forgot-link:hover,
        .unique-signup-link:hover {
            text-decoration: underline;
        }

        .signin-btn {
            background-color: #E65127;
            color: white
        }

        .signin-btn:hover {
            background-color: #bf3e1a;
            color: white
        }
    </style>
</head>

<body class="unique-login-body">

    <div class="unique-login-card">
        <h4 class="unique-login-title">Login</h4>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif



        <form action="{{ route('admin_login') }}" method="post" class="mt-4">
            @csrf
            <div class="mb-3">
                <label for="uniqueEmail" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{old('email')}}" id="uniqueEmail" placeholder="Enter your Email" aria-label="Email" aria-describedby="basic-addon1" autofocus>
            </div>

            <div class="mb-3">
                <label for="uniquePassword" class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" name="password" value="{{old('password')}}" class="form-control" id="uniquePassword" placeholder="Enter your Password" aria-label="Password" aria-describedby="basic-addon2" required>
                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                        id="uniqueTogglePassword" style="cursor: pointer;">
                    </i>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-3">
                <a href="#" class="unique-forgot-link">Forgot Password?</a>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn signin-btn">Login</button>
            </div>

            {{-- <div class="text-center">
                <span>Don't have an account? </span>
                <a href="#" class="unique-signup-link">Sign Up</a>
            </div> --}}

        </form>
    </div>

    <!-- Bootstrap JS and Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Password Toggle Script -->
    <script>
        const togglePassword = document.querySelector('#uniqueTogglePassword');
        const passwordInput = document.querySelector('#uniquePassword');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>

</body>

</html>
