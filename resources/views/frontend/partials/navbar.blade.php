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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""><img class="hamburger-icon" src="{{ asset('frontend/images/hamburger-icon.svg') }}"
                    alt=""></span>
        </button>

        <div class="collapse navbar-collapse header-navitem-wrapper" id="navbarNavDropdown">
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

            @auth
                <div class="header-login-reg d-flex">
                    <a class="text-btn text-color-orange"
                        href="{{ route('profile.show') }}">{{ Auth::user()->first_name }}</a>
                    <a class="cs-btn-pri" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endauth

            @guest
                <div class="header-login-reg d-flex">
                    <a href="{{ route('login') }}" class="text-btn text-color-orange">Log In</a>
                    <a href="{{ route('register') }}" class="cs-btn-pri">Register</a>
                </div>
            @endguest
        </div>
    </div>
</nav>
