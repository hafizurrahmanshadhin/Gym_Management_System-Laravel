    {{-- <!--====== Navbar Starts ======--> --}}
    @php
        $setting = App\Models\Setting::first();
    @endphp
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="navbar-brand logo-img">
                <a href="{{ route('indexPage') }}">
                    <img src="{{ asset($setting->logo ?? 'frontend/images/logo.png') }}" width="200px"
                        height="30px"="logo" />
                </a>
            </div>
            <div class="header-login-reg header-admin-option mobile-option d-flex">
                <div class="admin-option-wrapper d-flex align-items-center position-relative">
                    <div class="admin-img-wrapper me-lg-3 me-2">
                        <img src="{{ asset('frontend/images/admin-avatar.png') }}" alt="">
                    </div>
                    <button value="admin-open" class="admin-option-opener"><i
                            class="fa-solid fa-chevron-down"></i></button>
                    <div class="admin-option position-absolute">
                        <a href="">Portal</a>
                        <a href="">Logout</a>
                    </div>
                </div>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class=""><img class="hamburger-icon" src="{{ asset('frontend/images/hamburger-icon.svg') }}"
                        alt=""></span>
            </button>
            <div class="collapse navbar-collapse header-navitem-wrapper justify-content-center" id="navbarNavDropdown">
                <div class="header-nav-items">
                    <ul class="navbar-nav header-nav-list">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('indexPage') ? 'active' : '' }}"
                                href="{{ route('indexPage') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('aboutPage') ? 'active' : '' }}"
                                href="{{ route('aboutPage') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('testimonialPage') ? 'active' : '' }}"
                                href="{{ route('testimonialPage') }}">Testimonial</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contactPage') ? 'active' : '' }}"
                                href="{{ route('contactPage') }}">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="header-login-reg header-admin-option d-flex">
                <div class="admin-option-wrapper d-flex align-items-center position-relative">
                    <div class="admin-img-wrapper me-3">
                        {{-- Check if the authenticated user has a profile picture --}}
                        @if (Auth::user()->userDetail && Auth::user()->userDetail->profile_picture)
                            {{-- If profile picture exists, display it --}}
                            <img src="{{ asset(Auth::user()->userDetail->profile_picture) }}" alt="Profile Picture">
                        @else
                            {{-- If no profile picture exists, display default avatar --}}
                            <img src="{{ asset('frontend/images/profile-avatar.png') }}" alt="Default Profile Picture">
                        @endif
                        {{-- <img src="{{ asset('frontend/images/admin-avatar.png') }}" alt=""> --}}
                    </div>
                    <button value="admin-open" class="admin-option-opener"><i
                            class="fa-solid fa-chevron-down"></i></button>

                    <div class="admin-option position-absolute">
                        <a href="{{ route('profile.show') }}">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            {{-- Logout button --}}
                            <button style="border: none" class="admin-option" type="submit"
                                onclick="event.preventDefault(); this.closest('form').submit();">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- <!--====== Navbar Ends ======--> --}}
