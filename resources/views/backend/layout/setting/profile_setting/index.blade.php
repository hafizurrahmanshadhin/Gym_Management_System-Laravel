@php
    $user = App\Models\UserDetail::where('user_id', Auth::user()->id)->first();
@endphp

@extends('backend.app')

{{-- Title --}}
@section('title')
    System Setting
@endsection


@section('content')
    <div class="container-xl flex-grow-1 container-p-y">
        <div class="row">
            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-3 mb-4"><span class="text-muted fw-light">Settings /</span> Update Profile Settings</h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <h5 class="card-header">Profile Details</h5>
                            <div class="card-body">
                                <div class="d-flex align-items-start align-items-sm-center gap-4">
                                    <img src="{{ asset($user->profile_picture ?? 'frontend/images/profile-avatar.png') }}"
                                        alt="user-avatar" class="d-block rounded" height="100" width="100"
                                        id="uploadedAvatar" />
                                    <div class="button-wrapper">
                                        <label for="upload" class="btn btn-danger me-2 mb-4" tabindex="0">
                                            <span class="d-none d-sm-block">Upload new photo</span>
                                            <i class="bx bx-upload d-block d-sm-none"></i>
                                            <input type="file" id="upload" class="account-file-input" hidden
                                                accept="image/png, image/jpeg" onchange="uploadProfilePicture(event)" />
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-0" />
                            <div class="card-body">
                                <form method="POST" action="{{ route('update.profile') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label for="firstName" class="form-label">First Name</label>
                                            <input type="text" class="form-control" name="first_name"
                                                value="{{ Auth::user()->first_name }}" aria-label="first name"
                                                placeholder="Enter Your First Name" autofocus />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="lastName" class="form-label">Last Name</label>
                                            <input type="text" class="form-control" name="last_name"
                                                value="{{ Auth::user()->last_name }}" aria-label="last name"
                                                placeholder="Enter Your Last Name" autofocus />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="email" class="form-label">E-mail</label>
                                            <input type="email" class="form-control" name="email"
                                                value="{{ Auth::user()->email }}" aria-label="email"
                                                placeholder="Enter Your Email Name" autofocus />
                                        </div>

                                        <div class="mt-3 mb-3">
                                            <button type="submit" class="btn btn-danger me-2">Update</button>
                                        </div>
                                    </div>
                                </form>
                                <hr class="my-2" />

                                <form class="mt-4" method="POST" id="form-two">
                                    <div class="row">
                                        @csrf
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="password">Current Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" name="current_password"
                                                    class="form-control @error('current_password') is-invalid @enderror""
                                                    placeholder="Enter Your Current Password" />
                                                @if ($errors->has('current_password'))
                                                    <div class="alert alert-danger">
                                                        {{ $errors->first('current_password') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="password">Change Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="Change Your Password" />
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="phoneNumber">Confirm Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" name="password_confirmation" class="form-control"
                                                    placeholder="Confirm Your Password" />
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="mt-2">
                                    <button type="submit" class="btn btn-danger me-2"
                                        onclick="submitTwoForms()">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function submitTwoForms() {
            // Get the form data
            var formDataTwo = new FormData(document.getElementById('form-two'));

            // Submit the first form using AJAX
            $.ajax({
                url: '{{ route('update.profilePassword') }}',
                type: 'POST',
                data: formDataTwo,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Form Two submitted successfully');
                    toastr.success(response.success);
                    document.getElementById("form-two").reset();
                },
                error: function(xhr, status, error) {
                    console.error('Error submitting Form Two');
                    // Check if the error is due to validation
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        for (const [key, value] of Object.entries(errors)) {
                            toastr.error(value[0]);
                        }
                    } else {
                        toastr.error(xhr.responseJSON.error ||
                            'An error occurred while updating the password.');
                    }
                }
            });
        }

        function uploadProfilePicture(event) {
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.getElementById('uploadedAvatar');
                img.src = e.target.result;
            }

            reader.readAsDataURL(file);

            // Create a FormData object
            let formData = new FormData();
            // Append the file to the FormData object
            formData.append('profile_picture', file);

            // Send an AJAX POST request to the server
            $.ajax({
                url: '{{ route('profilePictureUpload') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Update the source of the profile picture image
                    $('#uploadedAvatar').attr('src', response.profile_picture);
                },
                error: function(error) {
                    console.error('Error uploading profile picture');
                    // Handle error here
                }
            });
        }
    </script>
@endpush
