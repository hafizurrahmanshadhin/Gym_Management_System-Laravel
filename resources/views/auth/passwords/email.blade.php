@extends('frontend.app')

{{-- Title --}}
@section('title')
    Forget Password
@endsection

@section('content')
    <div class="login-area">
        <div class="login-form">
            <div class="row contact-form-content login-form">
                <div class="login-form-header mb-64px">
                    <h2 class="heading-two text-center">Forget Password</h2>
                </div>
                <div class="contact-form-wrapper">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="row form-row">
                            <div class="col-md-12">
                                <p class="fw-500 label mb-2"><label for="password">Please enter your email:</label></p>
                                <input class="form-input-pri mb-4 @error('email') is-invalid @enderror"" type="email"
                                    placeholder="Email Address" name="email" value="{{ old('email') }}" required
                                    autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex mt-4">
                            <button type="submit" class="cs-btn-pri w-100">EMAIL PASSWORD RESET LINK</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
