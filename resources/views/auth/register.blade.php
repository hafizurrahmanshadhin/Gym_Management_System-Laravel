@extends('auth.layouts.app')

@section('content')
    <div class="page-hero registration-page sec-padding position-relative">
        <div class="container">
            <div class="page-hero-wrapper position-relative z-1">
                <h1 class="heading-one text-white">REGISTRATION</h1>
            </div>
        </div>
    </div>
    <div class="registration-form sec-padding">
        <div class="container-small">
            <div class="row contact-form-content">
                <div class="contact-form-wrapper">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <input type="hidden" value="">
                        <div class="row form-row">
                            <div class="col-md-6 mb-3">
                                <p class="fw-500 label mb-2">
                                    <label for="fname">First Name *</label>
                                </p>
                                <input class="form-input-pri border-gray @error('name') is-invalid @enderror" type="text"
                                    placeholder="Enter Your First Name" name="first_name" id="fname"
                                    value="{{ old('first_name') }}" required>
                                @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="fw-500 label mb-2">
                                    <label for="lname">Last Name *</label>
                                </p>
                                <input class="form-input-pri border-gray @error('last_name') is-invalid @enderror"
                                    type="text" placeholder="Enter Your Last Name" name="last_name" id="lname"
                                    value="{{ old('last_name') }}" required>
                                @error('last_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row form-row">
                            <div class="col-md-12 mb-3">
                                <p class="fw-500 label mb-2"><label for="email-addr">Email Address *</label></p>
                                <input class="form-input-pri border-gray @error('email') is-invalid @enderror"
                                    type="email" placeholder="Enter Your Email" name="email" id="email-addr"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row form-row">
                            <div class="col-md-12">
                                <p class="fw-500 label mb-2"><label for="birthdate">Date of Birth *</label></p>
                                <div class="birthdate-input-wrapper">
                                    <input class="form-input-pri border-gray @error('date_of_birth') is-invalid @enderror"
                                        type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row form-row">
                            <div class="col-md-6 mb-3">
                                <p class="fw-500 label mb-2"><label for="password">Password</label></p>
                                <input class="form-input-pri border-gray @error('password') is-invalid @enderror"
                                    type="password" placeholder="Enter Your Password" name="password" id="password"
                                    required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="fw-500 label mb-2"><label for="password_confirmation">Confirm Password</label></p>
                                <input
                                    class="form-input-pri border-gray @error('password_confirmation') is-invalid @enderror"
                                    type="password" placeholder="Enter Your Confirm Password" name="password_confirmation"
                                    id="password_confirmation" required autocomplete="new-password">
                                @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="row form-row">
                            <div class="col-md-6 mt-3">
                                <p class="fw-500 label mb-2"><label for="gender">Gender *</label></p>
                                <select class="form-input-pri border-gray @error('gender') is-invalid @enderror"
                                    name="gender" id="gender" required>
                                    <option selected disabled>Male / Female / Others</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="others">Others</option>
                                </select>
                                @error('gender')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 mt-3">
                                <p class="fw-500 label mb-2"><label for="phoneNumber">Phone Number</label></p>
                                <input class="form-input-pri border-gray @error('phone_number') is-invalid @enderror"
                                    type="tel" placeholder="Enter Your Number" name="phone_number" id="phoneNumber">
                                @error('phone_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="text-alert-check d-flex align-items-center mt-4">
                                <input class="text-alerts @error('text_alert') is-invalid @enderror" type="checkbox"
                                    name="text_alert" id="text-alert">
                                <label for="text-alert"
                                    class="text-btn text-color-orange fw-700 cursor-pointer text-alerts-checkmark">sign up
                                    for text alerts</label>
                                @error('text_alert')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex mt-4">
                            <button type="submit" class="cs-btn-pri w-100 mt-3">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
