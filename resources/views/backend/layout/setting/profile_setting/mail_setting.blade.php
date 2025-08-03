@extends('backend.app')

{{-- Title --}}
@section('title')
    Mail Setting
@endsection

@section('content')
    <div class="container-xl flex-grow-1 container-p-y">
        <div class="row">
            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-3 mb-4"><span class="text-muted fw-light">Settings /</span> Update Mail Settings</h4>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <h5 class="card-header">Mail Setting</h5>
                            <div class="card-body">
                                <form action="{{ route('mail.setting.update') }}" method="POST">
                                    @csrf
                                    <!-- Mail Mailer -->
                                    <div class="mb-3">
                                        <label for="mailMailer" class="form-label">Mail Mailer</label>
                                        <input type="text" class="form-control" id="mailMailer" name="mail_mailer"
                                            value="{{ env('MAIL_MAILER') }}">
                                    </div>
                                    <!-- Mail Host -->
                                    <div class="mb-3">
                                        <label for="mailHost" class="form-label">Mail Host</label>
                                        <input type="text" class="form-control" id="mailHost" name="mail_host"
                                            value="{{ env('MAIL_HOST') }}">
                                    </div>
                                    <!-- Mail Port -->
                                    <div class="mb-3">
                                        <label for="mailPort" class="form-label">Mail Port</label>
                                        <input type="text" class="form-control" id="mailPort" name="mail_port"
                                            value="{{ env('MAIL_PORT') }}">
                                    </div>
                                    <!-- Mail Username -->
                                    <div class="mb-3">
                                        <label for="mailUsername" class="form-label">Mail Username</label>
                                        <input type="text" class="form-control" id="mailUsername" name="mail_username"
                                            value="{{ env('MAIL_USERNAME') }}">
                                    </div>
                                    <!-- Mail Password -->
                                    <div class="mb-3">
                                        <label for="mailPassword" class="form-label">Mail Password</label>
                                        <input type="text" class="form-control" id="mailPassword" name="mail_password"
                                            value="{{ env('MAIL_PASSWORD') }}">
                                    </div>
                                    <!-- Mail Encryption -->
                                    <div class="mb-3">
                                        <label for="mailEncryption" class="form-label">Mail Encryption</label>
                                        <input type="text" class="form-control" id="mailEncryption"
                                            name="mail_encryption" value="{{ env('MAIL_ENCRYPTION') }}">
                                    </div>
                                    <!-- Mail From Address -->
                                    <div class="mb-3">
                                        <label for="mailFromAddress" class="form-label">Mail From Address</label>
                                        <input type="text" class="form-control" id="mailFromAddress"
                                            name="mail_from_address" value="{{ env('MAIL_FROM_ADDRESS') }}">
                                    </div>
                                    <button type="submit" class="btn btn-danger">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
