{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accura Logistics</title>

    <!-- Bootstrap CSS (use one only; CDN shown here) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="{{ asset('Assets/css/mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/style.css') }}">  


    <!-- CUSTOM BOOTSTRAP CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}" defer></script>


    <!-- BOOTSTRAP CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">




    <!-- Optional: Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" />


    <style>
        /* quick safety fixes if menu gets clipped */
        .navbar {
            overflow: visible !important;
        }

        .dropdown-menu {
            z-index: 2000;
        }
    </style>


</head>

<body>

    <!-- NAVBAR (fixed-top) -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top px-3">
        <div class="d-flex align-items-center">
            <button id="sidebarToggle" class="btn btn-light me-3" aria-controls="sidebar" aria-expanded="false"
                aria-label="Toggle sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="text-white fs-5">Welcome Back, {{ ucwords(Auth::user()->name) }}</span>
        </div>

        <!-- <div class="ms-auto d-flex align-items-center gap-3">
            <div class="circle-icon">
                <!-- <img src="./Assets/login/login-side-img.jpg" alt="User" class="img-fluid rounded-circle" style="width:40px;height:40px;object-fit:cover;border:2px solid #fff;"> -->

                <img src="{{ asset('./Assets/login/login-side-img.jpg') }}" alt="User"
                    class="img-fluid rounded-circle"
                    style="width:40px;height:40px;object-fit:cover;border:2px solid #fff;">

            </div>
            <span class="text-white">accuralogistics <i class="fa-solid fa-caret-down"></i></span>
        </div> -->


    <div class="ms-auto d-flex align-items-center gap-3">
        <div class="circle-icon">
            <img src="{{ asset('./Assets/login/login-side-img.jpg') }}" alt="User"
                class="img-fluid rounded-circle"
                style="width:40px;height:40px;object-fit:cover;border:2px solid #fff;">
        </div>

        <!-- Dropdown -->
        <div class="dropdown">
            <a id="userDropdown" class="text-white dropdown-toggle text-decoration-none d-flex align-items-center"
                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ ucwords(Auth::user()->name) }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <div class=" dropdown-header noti-title">
                    <!-- <h6 class="text-overflow m-0">Welcome ! {{ Auth::user()->name }}</h6> -->
                    <h6 class="text-overflow m-0" style="color: #e65137;">Welcome! {{ ucwords(Auth::user()->name) }}</h6>
                </div>

                <li>
                    <a class="dropdown-item" href="{{ route('admin.view.profile') }}">
                        <i class="fa-solid fa-user" style="color: #e65127;"></i> 
                        My Account
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="fa-solid fa-gear" style="color: #e65137;"></i> 
                        Settings
                    </a>
                </li>

                <!-- item-->
                <!-- <a href="{{ route('admin.view.profile') }}" class="dropdown-item">
                    <i class="ri-account-circle-line fs-18 align-middle me-1"></i>
                    <span>My Account</span>
                </a>

                <!-- item-->
                <a href="{{ route('admin.settings') }}" class="dropdown-item">
                    <i class="ri-settings-4-line fs-18 align-middle me-1"></i>
                    <span>Settings</span>
                </a> -->

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="fa-solid fa-right-from-bracket" style="color: #e65127;"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav> --}}






<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accura Logistics</title>

  <!-- Bootstrap CSS (use one only; CDN shown here) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


  <!-- CUSTOM CSS -->
  <link rel="stylesheet" href="{{ asset('Assets/css/mobile.css') }}">
  <link rel="stylesheet" href="{{ asset('Assets/css/style.css') }}">  


  <!-- CUSTOM BOOTSTRAP CSS -->
  <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
  <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}" defer></script>

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg unique-navbar fixed-top d-flex justify-content-between px-3">
    <div class="d-flex align-items-center">
      <button class="btn btn-light" id="uniqueHamburger">
        <i class="fas fa-bars" style="color:#E65127"></i>
      </button>
      <span class="ms-3">Welcome Back, {{ ucwords(Auth::user()->name) }}</span>
    </div>

    <!-- Profile dropdown -->
    <div class="dropdown">
      <div class="unique-user-dropdown dropdown-toggle" id="uniqueUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        {{-- <img src="{{ asset('./Assets/login/login-side-img.jpg') }}" alt="Profile"> --}}
        @php
            $user = Auth::user();
            $defaultImage = asset('Assets/login/login-side-img.jpg');
            $imagePath = public_path('Assets/settings/' . ($user->image ?? ''));
            $profileImage = (file_exists($imagePath) && $user->image)
                ? asset('Assets/settings/' . $user->image)
                : $defaultImage;
        @endphp

        <img src="{{ $profileImage }}" alt="Profile" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
        




        <span>{{ ucwords(Auth::user()->name) }}</span>
      </div>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="uniqueUserDropdown">
            <li>
                <a class="dropdown-item" href="{{ route('admin.view.profile') }}">
                    <i class="fa-solid fa-user" style="color: #e65127;"></i>
                    {{-- <i class="ri-account-circle-line fs-18 align-middle me-1"></i> --}}
                    <span>My Account</span>
                </a>
            </li>
            {{-- <li>
                <a class="dropdown-item" href="{{ route('admin.settings') }}">
                    <i class="fa-solid fa-gear" style="color: #e65137;"></i>
                    <span>Settings</span>
                </a>
            </li> --}}
            <li>
                {{-- <a class="dropdown-item" href="#">Logout</a> --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="fa-solid fa-right-from-bracket" style="color: #e65127;"></i> Logout</button>
                </form>
            </li>
      </ul>
    </div>
  </nav>