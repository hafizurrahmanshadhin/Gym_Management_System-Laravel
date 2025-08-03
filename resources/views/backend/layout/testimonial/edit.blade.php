@extends('backend.app')

{{-- Title --}}
@section('title')
    Edit Testimonial
@endsection


@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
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
            <h4 class="py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('testimonial.index') }}">Testimonials</a>
                    /</span> Edit Testimonials</h4>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Edit Testimonial</h4>
                            <form action="{{ route('testimonial.update', ['id' => $testimonial->id]) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="social_link" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="social_link" name="name" value="{{ $testimonial->name }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3" id="edit">
                                    <label for="testimonial_dsc" class="form-label">Description</label>
                                    <textarea class="form-control @error('testimonial_dsc') is-invalid @enderror" id="testimonial_dsc" row="5"
                                        name="testimonial_dsc" rows="3" placeholder="required">{{ $testimonial->testimonial_dsc }}</textarea>
                                    @error('testimonial_dsc')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="dropify form-control @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*"
                                        data-default-file="{{ asset($testimonial->image) }}">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- testimonial's social media section  --}}
                                <div style="display: flex;justify-content: space-between;margin-bottom: 10px;">
                                    <h5 class="mb-3 header-title">Testimonial's Social Media Links</h5>
                                    <button class="btn btn-outline-secondary" type="button" onclick="addSocialField()"
                                        style="font-weight: 900">Add</button>
                                </div>

                                <div id="social_media_container">
                                    @foreach ($testimonial->testimonialSocialLink as $trainer_social)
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

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#testimonial_dsc'))
            .catch(error => {
                console.error(error);
            });
    </script>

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
                    text: "You can only add four social links fields!",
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
                url: '{{ route('testimonial.LinkDestroy', '') }}/' + socialLinkId,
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
@endpush
