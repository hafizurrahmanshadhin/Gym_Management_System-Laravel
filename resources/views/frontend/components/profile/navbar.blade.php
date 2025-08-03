{{-- Navbar Starts  --}}
@php
    $setting = App\Models\Setting::first();
@endphp

<style>
    .logout-btn {
        background: #FF5520;
        color: white;
        padding: 2px 6px !important;
        border-radius: 5px;
        transition: background 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .logout-btn:hover {
        background: #fc8764;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="navbar-brand logo-img">
            <a href="{{ route('indexPage') }}">
                <img src="{{ asset($setting->logo ?? 'frontend/images/logo.png') }}" width="200px"
                    height="30px"="logo" />
            </a>
        </div>
        <div class="back-home-wrapper">
            <a href="{{ route('indexPage') }}" class="text-btn text-color-orange back-home">Back To Home</a>
        </div>
        <div class="header-login-reg header-admin-option profile-page d-flex">
            <div class="admin-option-wrapper d-flex align-items-center position-relative">
                <div class="admin-img-wrapper me-3">

                    @if (Auth::user()->userDetail && Auth::user()->userDetail->profile_picture)
                        <img src="{{ asset(Auth::user()->userDetail->profile_picture) }}" alt="Profile Picture">
                    @else
                        <img src="{{ asset('frontend/images/profile-avatar.png') }}" alt="Default Profile Picture">
                    @endif
                </div>
                <button value="admin-open" class="admin-option-opener"><i class="fa-solid fa-chevron-down"></i></button>
                <div class="admin-option position-absolute">
                    {{-- <a class="" href="{{ route('resultPage') }}">Portal</a> --}}

                    <a class="logout-btn" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>

</style>
