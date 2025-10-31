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
        <!-- <img src="{{ asset('./Assets/login/login-side-img.jpg') }}" alt="Profile"> -->


        {{-- @php
            $profileImage = Auth::user()->image;
            $imagePath = !empty($profileImage)
                ? url('user-images/' . $profileImage)
                : asset('assets/user-profile.png'); // default image still from public/assets
        @endphp

        <span class="account-user-avatar">
            <img src="{{ $imagePath }}" alt="user-image" width="40" height="40"
                class="rounded-circle object-fit-cover">
        </span> --}}



        @php
            $user = Auth::user();
            $profileImage = $user->image ?? null;
            $hasImage = !empty($profileImage);
            $imagePath = $hasImage ? url('user-images/' . $profileImage) : null;

            // Generate initials (e.g., "VJ" for "Vandan Joshi")
            $nameParts = explode(' ', trim($user->name));
            $initials = '';
            foreach ($nameParts as $part) {
                $initials .= strtoupper(mb_substr($part, 0, 1));
            }
        @endphp

        <span class="account-user-avatar d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary text-white fw-bold"
            style="width: 40px; height: 40px; overflow: hidden;">
            @if ($hasImage)
                <img src="{{ $imagePath }}" alt="user-image"
                    class="rounded-circle object-fit-cover" width="40" height="40">
            @else
                <span class="username-short">{{ $initials }}</span>
            @endif
        </span>




        <span>{{ ucwords(Auth::user()->name) }}</span>
      </div>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="uniqueUserDropdown">
            <li>
                <a class="dropdown-item" href="{{ route('admin.view.profile') }}">
                    <i class="fa-solid fa-user" style="color: #e65127;"></i>
                    <!-- <i class="ri-account-circle-line fs-18 align-middle me-1"></i> -->
                    <span>My Account</span>
                </a>
            </li>
            <!-- <li>
                <a class="dropdown-item" href="{{ route('admin.settings') }}">
                    <i class="fa-solid fa-gear" style="color: #e65137;"></i>
                    <span>Settings</span>
                </a>
            </li> -->
            <li>
                <!-- <a class="dropdown-item" href="#">Logout</a> -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="fa-solid fa-right-from-bracket" style="color: #e65127;"></i> Logout</button>
                </form>
            </li>
      </ul>
    </div>
  </nav>

