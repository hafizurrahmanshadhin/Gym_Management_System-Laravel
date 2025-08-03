@extends('backend.app')}}

{{-- Title --}}
@section('title')
    Edit Trainer
@endsection

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }

        .ck-editor__editable[role="textbox"] {
            min-height: 150px;
        }

        .drop-custom {
            border: 1px solid;
            border-top-left-radius: 6px;
            border-bottom-left-radius: 6px;
            padding: 10px;
            border-color: #788393;
            color: #788393;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('trainer.index') }}">Trainer</a>
                    /</span>Edit Trainer</h4>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Create Trainer</h4>
                            <form action="{{ route('trainer.update', ['id' => $trainer->id]) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" value="{{ $trainer->id }}" name="id" readonly>
                                <!-- Trainer Fields -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror""
                                        id="name" name="name" value="{{ $trainer->name }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" class="form-control @error('position') is-invalid @enderror""
                                        id="position" name="position" value="{{ $trainer->position }}">
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="about" class="form-label">Biography</label>
                                    <textarea class="form-control @error('about') is-invalid @enderror"" id="about" name="about" rows="3">{{ $trainer->about }}</textarea>
                                    @error('about')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="about" class="form-label">Qualification</label>
                                    <textarea class="form-control @error('qualification') is-invalid @enderror"" id="qualification" name="qualification"
                                        rows="3">{{ $trainer->qualification }}</textarea>
                                    @error('qualification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="about" class="form-label">Workout Duration</label>
                                    <div style="margin-bottom: 20px;">
                                        <select class="form-select" name="duration" value="{{ $trainer->duration }}">
                                            <option class="dropdown-item">Select workout time</option>
                                            <option class="dropdown-item" value="per-day"
                                                {{ $trainer->duration == 'per-day' ? 'selected' : '' }}>Per-Day</option>
                                            <option class="dropdown-item" value="per-week"
                                                {{ $trainer->duration == 'per-week' ? 'selected' : '' }}>Per-Week</option>
                                            <option class="dropdown-item" value="per-month"
                                                {{ $trainer->duration == 'per-month' ? 'selected' : '' }}>Per-Month
                                            </option>
                                        </select>
                                    </div>
                                    <label for="about" class="form-label">Workout Plans</label>
                                    <textarea class="form-control @error('workout_plan') is-invalid @enderror"" id="workout_plan" name="workout_plan"
                                        rows="3">{{ $trainer->workout_plan }}</textarea>
                                    @error('workout_plan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="dropify @error('position') is-invalid @enderror""
                                        name="image" data-allowed-file-extensions="png jpg jpeg"
                                        data-default-file="{{ asset($trainer->image) }}" />
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                <h5 class="mb-3 header-title">Trainer's Supplement</h5>

                                {{-- Trainer's Nutrition Plan --}}
                                <div class="mb-3">
                                    <label for="nutrition_plan" class="form-label">Nutrition Plan</label>
                                    <select class="form-select" id="nutrition_plan" name="trainner_nutrition_id">
                                        <option value="">Select a Nutrition Plan</option>
                                        @foreach ($nutritionPlans as $plan)
                                            <option value="{{ $plan->id }}"
                                                {{ $trainer->trainner_nutrition_id == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('trainner_nutrition_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                {{-- Trainer's social media section  --}}
                                <div style="display: flex;justify-content: space-between;margin-bottom: 10px;">
                                    <h5 class="mb-3 header-title">Trainer's Social Media Links</h5>
                                    <button id="addSocialButton" class="btn btn-outline-secondary" type="button"
                                        style="font-weight: 900">Add</button>
                                </div>

                                <div id="social_media_container">
                                    @foreach ($trainer->trainerSocialLink as $trainer_social)
                                        <input type="hidden" readonly value="{{ $trainer_social->id }}"
                                            name="social_id[{{ $trainer_social->id }}]">
                                        <div class="social_media input-group mb-3">
                                            <select class="dropdown-toggle drop-custom"
                                                name="social_media[{{ $trainer_social->id }}]"
                                                value="{{ $trainer_social->id }}">
                                                <option class="dropdown-item">Select Social</option>
                                                <option class="dropdown-item" value="facebook"
                                                    {{ $trainer_social->social_media == 'facebook' ? 'selected' : '' }}>
                                                    Facebook</option>
                                                <option class="dropdown-item" value="instagram"
                                                    {{ $trainer_social->social_media == 'instagram' ? 'selected' : '' }}>
                                                    Instagram</option>
                                                <option class="dropdown-item" value="twitter"
                                                    {{ $trainer_social->social_media == 'twitter' ? 'selected' : '' }}>
                                                    Twitter</option>
                                                <option class="dropdown-item" value="tiktok"
                                                    {{ $trainer_social->social_media == 'tiktok' ? 'selected' : '' }}>
                                                    Tiktok</option>
                                            </select>
                                            <input type="url" class="form-control"
                                                aria-label="Text input with dropdown button"
                                                name="profile_link[{{ $trainer_social->id }}]"
                                                value="{{ $trainer_social->profile_link }}">
                                            <button class="btn btn-outline-secondary removeSocialBtn" type="button"
                                                onclick="removeSocialField(this)" style="font-weight: 900"
                                                data-id="{{ $trainer_social->id }}">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <!-- dropify -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>

    <!-- ckeditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>

    <script>
        ClassicEditor
            .create(document.querySelector('#qualification'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#about'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#workout_plan'))
            .catch(error => {
                console.error(error);
            });

        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>

    {{-- This scripts is for Trainer's social media field --}}
    <script>
        var socialFieldsCount = $('#social_media_container .social_media').length;

        function addSocialField() {
            var socialFieldsContainer = document.getElementById("social_media_container");

            if (socialFieldsCount < 4) {
                var newSocialField = document.createElement("div");
                newSocialField.className = "social_media input-group mb-3";
                newSocialField.innerHTML =
                    `
                        <select class="dropdown-toggle drop-custom" name="social_media[]">
                            <option class="dropdown-item">Select Social</option>
                            <option class="dropdown-item" value="facebook">Facebook</option>
                            <option class="dropdown-item" value="instagram">Instagram</option>
                            <option class="dropdown-item" value="twitter">Twitter</option>
                            <option class="dropdown-item" value="tiktok">Tiktok</option>
                        </select>
                        <input type="url" class="form-control" aria-label="Text input with dropdown button" name="profile_link[]">
                        <button class="btn btn-outline-secondary" type="button" onclick="removeSocialField(this)" style="font-weight: 900">Remove</button>`;

                socialFieldsContainer.appendChild(newSocialField);
                socialFieldsCount++;
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "You can only add Four social links fields!",
                });
            }
        }

        function removeSocialField(button) {
            var socialField = button.parentElement;
            socialField.remove();
            socialFieldsCount--;
        }

        // This scripts is for delete social media field
        document.querySelector('#addSocialButton').addEventListener('click', addSocialField);

        window.removeSocialField = function(button) {
            var socialLinkId = $(button).data('id');

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'DELETE',
                url: '{{ route('trainer.socialLinkDestroy', '') }}/' + socialLinkId,
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $(button).closest('.social_media').remove();
                    socialFieldsCount--;
                    if (response.success === true) {
                        toastr.success(response.message);
                    } else if (response.errors) {
                        toastr.error(response.errors[0]);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        };
    </script>

    {{-- This scripts is for Trainer's nutrition --}}
    <script>
        $(document).ready(function() {
            $('#nutrition_plan').select2({
                data: @json(
                    $nutritionPlans->map(function ($plan) {
                        return ['id' => $plan->id, 'text' => $plan->title, 'image' => asset($plan->product_image)];
                    })),
                templateResult: formatState,
                templateSelection: formatState
            });

            function formatState(state) {
                if (!state.id) {
                    return state.text;
                }
                var $state = $(
                    '<span><img src="' + state.image +
                    '" class="img-flag" style="width: 20px; height: 20px;" /> ' + state.text + '</span>'
                );
                return $state;
            };
        });
    </script>
@endpush
