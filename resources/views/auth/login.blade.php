@extends('auth.layouts.app')

@section('title', 'LogIn')

@section('content')
    <div class="login-area">
        <div class="login-form">
            <div class="row contact-form-content login-form">
                <div class="login-form-header mb-64px">
                    <h2 class="heading-two text-center">Log In</h2>
                    <a href="{{ route('register') }}">
                        <p class="text-center">New to this site? <span class="text-color-orange signUp">Sign Up</span></p>
                    </a>
                </div>
                <div class="contact-form-wrapper">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="row form-row">
                            <div class="col-md-12">
                                <input class="form-input-pri form-control @error('email') is-invalid @enderror"
                                    type="email" placeholder="Email Address" name="email" value="{{ old('email') }}"
                                    autocomplete="email" autofocus required>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <div class="login-password-wrapper mb-3">
                                    <input class="form-input-pri @error('password') is-invalid @enderror" type="password"
                                        placeholder="Password" name="password" id="login_password" required
                                        autocomplete="current-password">
                                    <span toggle="#login_password" class="password-toggler cursor-pointer">
                                        <img src="{{ asset('frontend/images/password-show.png') }}" alt="">
                                    </span>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>
                        </div>
                        <div class="d-flex mt-4">
                            <button type="submit" class="cs-btn-pri w-100">Log In</button>
                        </div>
                        <div>
                            <a href="{{ route('password.request') }}">
                                <p class="text-end mt-2 forgetPassword">Forget Password?</p>
                            </a>
                        </div>
                    </form>
                    <div class="social-login-wrapper">
                        <p class="text-center mb-1">OR</p>
                        <a href="{{ route('login.google') }}"
                            class="d-flex cs-btn-pri btn-white fw-500 mb-4 justify-content-center"><img
                                src="{{ asset('frontend/images/login-g.png') }}" alt="">Continue with Google</a>
                        {{-- <a href="{{ route('login.facebook') }}" class="d-flex cs-btn-pri btn-white fw-500 justify-content-center"><img src="{{ asset('frontend/images/login-f.png') }}" alt="">Continue with Facebook</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
