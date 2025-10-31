@extends('admin.layouts.app')

@section('content')
    <div class="profile-parent-container">
    <div class="card mb-2 profile-layout-breadcrumps">
        <div class="card-body">
            <div class="d-md-flex gap-4 align-items-center">
                <h4 class="mb-0">Hello, {{ Auth::user()->name }} </h4>
            </div>
        </div>
    </div>
    <div class="row mt-3 profile-main-layout p-3">
        <div class="col-md-6 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">My Profile</h5>
                </div>
                <div class="card-body text-center mt-3">
                    {{-- <?php $image = "{{url('/assets1/Images/users/avatar-1.jpg')}}"; ?>
                    @php
                        $profileImage = Auth::user()->image;
                        $imagePath =
                            !empty($profileImage) && file_exists(public_path('settings/' . $profileImage))
                                ? asset('Assets/settings/' . $profileImage)
                                : asset('assets/user-profile.png'); // fallback/default image
                    @endphp --}}


                    <?php
                        if(!empty($user->image)){
                            $image=URL::asset("Assets/settings/".$user->image);
                        }else{
                            $image = URL::asset('assets/user-profile.jpg');
                        }
                    ?>
                        <input type="hidden" name="uploded_image" value="{{ $user->image }}">
                        <img id="image" class="br-50" src="{{ $image }}" alt="" style="height: 100px; width:100px; max-width: 100px; max-height: 100px;">




                    {{-- <span class="account-user-avatar">
                        <img src="{{ $imagePath }}" alt="user-image" width="32" class="rounded-circle">
                    </span> --}}

                    {{-- <img id="image" class="br-50" src="{{ $imagePath }}" alt=""
                        style="height: 100px; width:100px;"> --}}
                    {{-- @endif --}}

                    <div class="my-2">
                        <h4>{{ Auth::user()->name }}</h4>
                        <h6><i class="bi bi-envelope"></i> {{ Auth::user()->email }}</h6>
                        <h6><i class="bi bi-phone"></i> {{ Auth::user()->phone_number ?? null }}</h6>
                        <a href="{{ route('admin.edit.profile') }}" class="btn edit-profile-btn mt-2">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Last Login Time</h5>
                </div>
                <div class="card-body">
                    <div class="text-center m-5">
                        <h4 class="houmanity-color">{{ Auth::user()->last_login_at }}</h4>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
    </div>
@endsection
