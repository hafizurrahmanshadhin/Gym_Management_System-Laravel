@extends('frontend.app')


@section('title')
    Reset Password
@endsection

@section('content')
    <div class="login-area">
        <div class="login-form">
            <div class="row contact-form-content login-form">
                <div class="contact-form-wrapper">
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="row form-row">
                            <div class="row form-row">
                                <div class="col-md-12 mb-3">
                                    <p class="fw-500 label mb-2"><label for="email-addr">New Password</label></p>
                                    <input required class="form-input-pri border-gray @error('email') is-invalid @enderror"
                                        name="email" value="{{ $email ?? old('email') }}" required autocomplete="email"
                                        autofocus required>
                                </div>
                            </div>

                            <div class="row form-row">
                                <div class="col-md-12 mb-3">
                                    <p class="fw-500 label mb-2"><label for="email-addr">New Password</label></p>
                                    <input type="password"
                                        class="form-input-pri border-gray @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row form-row">
                                <div class="col-md-12 mb-3">
                                    <p class="fw-500 label mb-2"><label for="email-addr">Confirm Password</label></p>
                                    <input class="form-input-pri border-gray" id="password-confirm" type="password"
                                        class="form-control" name="password_confirmation" required
                                        autocomplete="new-password">
                                </div>
                            </div>

                        </div>
                        <div class="d-flex mt-4">
                            <button type="submit" class="cs-btn-pri w-100">RESET PASSWORD</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
