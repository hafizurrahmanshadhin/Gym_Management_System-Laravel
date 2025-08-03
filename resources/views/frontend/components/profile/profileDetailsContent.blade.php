@php
    $plan = App\Models\WorkoutPlan::where('user_id', Auth::user()->id)->get();
@endphp

@push('style')
    <style>
        .btn-custom {
            background: #FF5520;
            color: white;
        }

        .modal-title {
            color: #5B5958;
        }

        .boxfn:focus {
            color: var(--bs-body-color);
            background-color: var(--bs-body-bg);
            border-color: #FF5520;
            outline: 0;
            box-shadow: none;
        }

        .title_modal {
            margin: 30px 0 0 30px;
        }

        .p_modal {
            margin: 10px 0 0 30px;
        }

        .custom-button {
            border: 1px solid var(--theme-orange);
            border-radius: 8px;
            color: var(--white);
            background: var(--theme-orange);
            padding: 5px 10px;
            transition: .3s;
        }

        .custom-button:hover {
            background: transparent;
            color: var(--theme-orange);
            border-color: var(--theme-orange);
        }

        .custom-button-Close {
            border: 1px solid #5A6268;
            border-radius: 8px;
            color: #5A6268;
            background: transparent;
            padding: 5px 10px;
            transition: .3s;
        }

        .custom-button-Close:hover {
            background: #5A6268;
            color: var(--white);
            border-color: #5A6268;
        }
    </style>
@endpush

<div class="profile-details offwhite-bg position-relative">
    <div class="container">
        <div class="profile-top d-flex gap-3 align-items-center">

            {{-- ____________________________________Profile Picture____________________________________ --}}
            <div class="profile-img-wrapper position-relative">
                @isset($userDetails)

                    @if ($userDetails->profile_picture)
                        <img class="profile-img" src="{{ asset($userDetails->profile_picture) }}" alt="Profile Picture">
                    @else
                        <img class="profile-img" src="{{ asset('frontend/images/profile-avatar.png') }}"
                            alt="Default Profile Picture">
                    @endif
                @else
                    <img class="profile-img" src="{{ asset('frontend/images/profile-avatar.png') }}"
                        alt="Default Profile Picture">
                @endisset

                {{-- Profile picture edit button --}}
                <div class="profile-img-edit d-flex justify-content-center align-items-center bg-orange">
                    <form id="uploadProfilePictureForm" action="{{ route('profile.picture.upload') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="profile_picture" id="profile_picture_input" style="display: none;">
                        {{-- Label for the file input, styled as an edit icon --}}
                        <label for="profile_picture_input" class="profile-edit-icon" style="cursor: pointer;">
                            <img src="{{ asset('frontend/images/pen-icon.png') }}" alt="Edit Profile Picture">
                        </label>
                    </form>
                </div>
            </div>

            {{-- ____________________________________Profile Picture____________________________________ --}}


            {{-- Profile Address and Delete Account --}}
            <div>
                <div class="profile-author-intro">
                    <h1 class="heading-one text-white mb-md-4 mb-3">{{ Auth::user()->first_name }}
                        {{ Auth::user()->last_name }}</h1>
                </div>

                {{--  This part is to share profile in social media  --}}
                {{--  <div class="fitness-social-links d-flex align-items-center">
                    <p class="text-color-orange fw-700">Share This Profile</p>
                    <ul class="d-flex social-icons footer-social-icons-two">
                        <li class="cs-social-icon"><a href="{{ $shareLinks['facebook'] }}" target="_blank"><i
                                    style="color: white" class="bi bi-facebook"></i></a></li>
                        <li class="cs-social-icon"><a href="{{ $shareLinks['twitter'] }}" target="_blank"><i
                                    style="color: white" class="bi bi-twitter-x"></i></a></li>
                        <li class="cs-social-icon"><a href="{{ $shareLinks['linkedin'] }}" target="_blank"><i
                                    style="color: white" class="bi bi-linkedin"></i></a></li>
                        <li class="cs-social-icon"><a href="{{ $shareLinks['whatsapp'] }}" target="_blank"><i
                                    style="color: white" class="bi bi-whatsapp"></i></a></li>
                    </ul>
                </div>  --}}
                {{--  This part is to share profile in social media  --}}
            </div>
        </div>

        <div class="row profile-info-wrapper d-flex">
            <div class="col-lg-4">
                <div class="profile-info-left">
                    <div class="profile-basic">
                        <div class="single-profile-basic d-flex align-items-center justify-content-between">
                            <p><img class="profile-basic-icon" src="{{ asset('frontend/images/avatar.png') }}"
                                    alt="">Age *
                            </p>
                            <p>{{ $userDetails->age ?? '--' }}</p>
                        </div>



                        <div class="single-profile-basic d-flex align-items-center justify-content-between">
                            <p><img class="profile-basic-icon" src="{{ asset('frontend/images/Height.png') }}" alt="">Height *</p>
                            <p>{{ $userDetails ? ($userDetails->height_ft ? $userDetails->height_ft : '--') . '.' . ($userDetails->height_in ? $userDetails->height_in . " ft" : '') : '--' }}</p>
                        </div>







                        <div class="single-profile-basic d-flex align-items-center justify-content-between">
                            <p><img class="profile-basic-icon" src="{{ asset('frontend/images/Weight.png') }}" alt="">Weight *</p>
                            <p>{{ $userDetails ? ($userDetails->weight ? $userDetails->weight . ' lbs' : '--') : '--' }}</p>
                        </div>











                        <div class="single-profile-basic d-flex align-items-center justify-content-between">
                            <p><img class="profile-basic-icon" src="{{ asset('frontend/images/Goal.png') }}" alt="">Goal*</p>
                            <p>{{ $userDetails ? ($userDetails->goal ? $userDetails->goal . ' lbs' : '--') : '--' }}</p>
                        </div>







                        <div class="single-profile-basic d-flex align-items-center justify-content-between">
                            <p><img class="profile-basic-icon" src="{{ asset('frontend/images/Calorie.png') }}"
                                    alt="">Calorie *</p>
                            <p>{{ $userDetails->calorie ?? '--' }}</p>
                        </div>


                        <div class="edit-btn-wrapper">
                            <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                class="btn-style-three">Edit Your Profile</button>
                        </div>
                    </div>

                    <div class="workout-cards">
                        <div class="workout-card bg-white mb-4">
                            <h3 class="heading-three text-color-orange">PREMIUM</h3>
                            <p class="p-big mb-3 fw-600 text-color-black">Specialized Workout Plans</p>
                            <ul class="subscription-service-list mb-4">
                                <li>Unlimited access to the gym</li>
                                <li>5 classes per week</li>
                                <li>8 trainings</li>
                                <li>4 swimming pool sessions</li>
                            </ul>
                            <button class="btn-style-three fw-700">Following</button>
                        </div>
                        <div class="workout-card bg-white">
                            <h3 class="heading-three text-color-orange">PREMIUM+</h3>
                            <p class="p-big mb-3 text-color-black fw-600">Include Meal/Supplement Plans</p>
                            <ul class="subscription-service-list mb-4">
                                <li>Unlimited access to the gym</li>
                                <li>5 classes per week</li>
                                <li>8 trainings</li>
                                <li>4 swimming pool sessions</li>
                            </ul>
                            <button class="cs-btn-pri">Upgrade</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal --}}
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div style="background: #FFF8F6; padding: 10px;" class="modal-content">
                        <div class="mb-2">
                            <p class="fs-4 title_modal">
                                Update Profile Information
                            </p>
                            <p class="fs-6 p_modal">
                                Update your account's profile information and email address.
                            </p>
                        </div>
                        <div class="modal-body container">
                            <form method="POST" action="{{ route('update.user') }}" id="form-one">
                                <div class="row">
                                    <div style="padding: 0 30px 30px 30px;" class="col-lg-6 box_sizing">
                                        @csrf
                                        <div class="row">
                                            <label for="fname">First Name</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your first name" aria-label="first name"
                                                name="first_name" value="{{ Auth::user()->first_name }}">
                                        </div>
                                        <div class="row mt-4">
                                            <label for="fname">Last Name</label>

                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your last name" aria-label="last name"
                                                name="last_name" value="{{ Auth::user()->last_name }}">
                                        </div>
                                        <div class="row mt-4">
                                            <label for="fname">Email</label>

                                            <input type="email" class="form-control boxfn" placeholder="Email"
                                                aria-label="email" name="email" value="{{ Auth::user()->email }}">
                                        </div>
                                        <div class="row  mt-4">
                                            <label for="fname">Weight</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your weight" aria-label="weight" name="weight"
                                                value="{{ $userDetails->weight ?? '' }}">
                                        </div>

                                    </div>
                                    <div style="padding: 0 30px 30px 30px;" class="col-lg-6 box_sizing">
                                        {{--  <div class="row">
                                            <label for="fname">Height</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your height" aria-label="height" name="height"
                                                value="{{ $userDetails->height ?? '' }}">
                                        </div>  --}}


                                        {{--  Onil bhai will solve design  --}}
                                        <div class="row">
                                            <label for="fname">Height</label>
                                            <div class="d-flex">
                                                <input type="text" class="form-control boxfn mr-1" placeholder="Feet" aria-label="Feet" name="height_ft" value="{{ $userDetails->height_ft ?? '' }}">
                                                <input type="text" class="form-control boxfn ml-1" placeholder="Inches" aria-label="Inches" name="height_in" value="{{ $userDetails->height_in ?? '' }}">
                                            </div>
                                        </div>
                                        {{--  Onil bhai will solve design  --}}


                                        <div class="row  mt-4">
                                            <label for="fname">Age</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your age" aria-label="age" name="age"
                                                value="{{ $userDetails->age ?? '' }}">
                                        </div>
                                        <div class="row  mt-4">
                                            <label for="fname">Goal</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your goal" aria-label="goal" name="goal"
                                                value="{{ $userDetails->goal ?? '' }}">
                                        </div>
                                        <div class="row  mt-4">
                                            <label for="fname">Calorie</label>
                                            <input type="text" class="form-control boxfn"
                                                placeholder="Enter your calories" aria-label="calories"
                                                name="calorie" value="{{ $userDetails->calorie ?? '' }}">
                                        </div>
                                    </div>
                                    <div style="display: flex;margin: 10px 0 15px 5px;gap: 10px;">
                                        <button type="submit" class="custom-button">Update</button>
                                        <button type="button" class="custom-button-Close"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                    {{-- <div class="mb-2">
                        <p class="fs-4 title_modal">
                            Change your password
                        </p>
                        <p class="fs-6 p_modal">
                            Update your account's password.
                        </p>
                    </div>

                   <form id="form-two" onsubmit="submitTwoForms(event)">
                        @csrf
                        <div class="modal-body container">
                            <div class="row">
                                <div style="padding: 0 30px 30px 30px;" class="col-lg-6 box_sizing">
                                    <div class="row">
                                        <input type="password" class="form-control boxfn"
                                            placeholder="Current Password" aria-label="Current Password"
                                            name="current_password">
                                    </div>
                                    <div class="row mt-4">
                                        <input type="password" class="form-control boxfn"
                                            placeholder="Confirm Password" name="password_confirmation"
                                            aria-label="Confirm Password">
                                    </div>
                                </div>
                                <div style="padding: 0 30px 30px 30px;" class="col-lg-6 box_sizing">
                                    <div class="row">
                                        <input type="password" class="form-control boxfn" placeholder="New Password"
                                            aria-label="New Password" name="password">
                                    </div>
                                </div>
                            </div>
                            <div style="margin: 10px 0 15px 5px;">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-custom">Update</button>
                            </div>
                        </div>
                    </form> --}}
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="profile-info-right">
                <div class="profile-photo-upload position-relative mb-64px" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">
                    <img class="photo-upload-icon" src="{{ asset('frontend/images/camera-icon.png') }}"
                        alt="">
                    <p class="upload-hint text-center mb-lg-4 mb-3">Upload Up to 20 MB</p>
                    <p class="fw-500 text-center">Add Your Update</p>
                    <p class="p-sm text-center">Upload Your Image and video for Better Result</p>
                    </label>
                    </form>
                </div>

                <!-- Modal -->
                <form action="{{ route('file.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-fullscreen-lg-down">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title" id="exampleModalLabel">Upload Your Image or Video</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <input class="form-control" type="file" id="formFile" name='file'
                                            accept=".jpg,.png,.jpeg,.mp4,.mov,.avi">
                                    </div>
                                    <div id="kartik-file-errors"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Upload</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>




                {{-- Your Plan Section Start --}}
                <div class="your-plans">
                    <h2 class="heading-two">YOUR PLANS</h2>
                    <div class="plan-cards d-flex flex-column gap-3">
                        @forelse ($plan as $index => $item)
                            <div class="plan-card d-flex">
                                <div class="plan-no">
                                    <h2 class="fw-700">{{ sprintf('%02d', $index + 1) }}</h2>
                                </div>
                                <div class="plan-content d-flex gap-3 align-items-center">
                                    <p>{!! $item->description ?? '' !!}</p>
                                    <div class="cs-btn-pri download-btn">
                                        <a href="frontend/images/download-btn.png" download></a>
                                        <img src="{{ asset('frontend/images/download-btn.png') }}">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p style="display: flex; justify-content: center; margin-top: 100px;">There are
                                    no plans for you.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                {{-- Your Plan Section End --}}


                {{-- File upload --}}
                <div class="responsive-container-block imageContainer"
                    style="height: 550px;background: #FFF8F6;padding: 10px;margin-bottom: 30px;overflow: scroll;overflow-x: hidden; border-redius:10px;border-radius: 5px; border: 1px dashed #bdbaba">
                    <div class="container">

                        <h1 class="fw-light text text-lg-start mt-4 mb-0">Image and Video Gallery</h1>

                        <hr class="mt-2 mb-5">

                        <div class="row text-center text-lg-start">
                            @forelse ($userfeedback as $item)
                                <div class="col-lg-3 col-md-4 col-6">
                                    @php
                                        $fileInfo = pathinfo($item->file);
                                        $extension = $fileInfo['extension'];
                                    @endphp

                                    @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                        <a href="{{ asset($item->file) }}" class="d-block mb-4 h-100"
                                            ata-lightbox="hero-slider">
                                            <img class="img-fluid img-thumbnail" src="{{ asset($item->file) }}"
                                                alt="user_gallery">
                                        </a>
                                    @else
                                        <video class="img-fluid" width="320" height="240" controls>
                                            <source src="{{ asset($item->file) }}" type="video/mp4">
                                        </video>
                                    @endif
                                </div>
                            @empty
                                <div class="col-12">
                                    <p style="display: flex; justify-content: center; margin-top: 100px;">There are
                                        no images or videos.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
</div>

{{-- Profile Details Ends --}}


@push('scripts')
    <script>
        // This js code for profile picture upload
        document.addEventListener("DOMContentLoaded", function() {

            var profilePictureInput = document.getElementById('profile_picture_input');

            var uploadProfilePictureForm = document.getElementById('uploadProfilePictureForm');

            var profileImage = document.querySelector('.profile-img');

            profilePictureInput.addEventListener('change', function() {

                if (this.files && this.files[0]) {

                    var reader = new FileReader();

                    reader.onload = function(e) {

                        profileImage.src = e.target.result;
                    };

                    reader.readAsDataURL(this.files[0]);

                    uploadProfilePictureForm.submit();
                }
            });
        });


        // This js code is for user gallrey image and video upload
        $(document).ready(function() {
            $("[unique-script-id='w-w-dm-id'] .tab").click(function() {
                var tab = $(this).data('tab');
                $("[unique-script-id='w-w-dm-id'] .content-tab").hide();
                $("[unique-script-id='w-w-dm-id'] ." + tab).show();
                $(this).addClass('active').siblings().removeClass('active');
            });


            $("[unique-script-id='w-w-dm-id'] .tab:first").click();

            $("[unique-script-id='w-w-dm-id'] .btn-box").click(function() {
                $(this).parent().children(".overlay").show();
            });

            $("[unique-script-id='w-w-dm-id'] .close").click(function() {
                $(".overlay").hide();
            });

            $("[unique-script-id='w-w-dm-id'] .videos .list").click(function() {
                const value = $(this).attr('data-filter');
                if (value == 'all') {
                    $("[unique-script-id='w-w-dm-id'] .videos .squareImg").show('1000');
                } else {
                    $("[unique-script-id='w-w-dm-id'] .videos .squareImg").not('.' + value).hide('1000');
                    $("[unique-script-id='w-w-dm-id'] .videos .squareImg").filter('.' + value).show('1000');
                }
                $(this).addClass('active').siblings().removeClass('active');
            });

            $("[unique-script-id='w-w-dm-id'] .images .list").click(function() {
                const value = $(this).attr('data-filter');
                if (value == 'all') {
                    $("[unique-script-id='w-w-dm-id'] .images .squareImg").show('1000');
                } else {
                    $("[unique-script-id='w-w-dm-id'] .images .squareImg").not('.' + value).hide('1000');
                    $("[unique-script-id='w-w-dm-id'] .images .squareImg").filter('.' + value).show('1000');
                }
                $(this).addClass('active').siblings().removeClass('active');
            });
        });

        // This Ajax code is for update profile ditails and update password
        function submitTwoForms(e) {
            e.preventDefault();
            var formDataOne = new FormData(document.getElementById('form-one'));
            var formDataTwo = new FormData(document.getElementById('form-two'));

            $.ajax({
                url: '{{ route('user-details.store') }}',
                type: 'POST',
                data: formDataOne,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Form One submitted successfully');
                },
                error: function(error) {
                    console.error('Error submitting Form One');
                }
            });

            $.ajax({
                url: '{{ route('update.password') }}',
                type: 'POST',
                data: formDataTwo,
                processData: false,
                contentType: false,
                success: function(response) {
                    toastr.success(response.success);
                    document.getElementById("form-two").reset();
                },
                error: function(xhr, status, error) {
                    console.error('Error submitting Form Two');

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
    </script>
@endpush
