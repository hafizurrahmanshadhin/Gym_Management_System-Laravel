@extends('backend.app')

{{-- Title --}}
@section('title')
    Create Testimonial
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
                    /</span> Add Testimonials</h4>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Create Testimonial</h4>

                            <form action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="social_link" name="name" value="{{ old('name') }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="testimonial_dsc" class="form-label">Description</label>
                                    <textarea class="form-control @error('position') is-invalid @enderror" id="testimonial_dsc" name="testimonial_dsc"
                                        rows="3">{{ old('testimonial_dsc') }}</textarea>
                                    @error('testimonial_dsc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control dropify @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*" value="{{ old('image') }}">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div style="display: flex;justify-content: space-between;margin-bottom: 10px;">
                                    <h5 class="mb-3 header-title">Testimonial's Social Media Links</h5>
                                    <button class="btn btn-outline-secondary" type="button" onclick="addSocialField()"
                                        style="font-weight: 900">Add</button>
                                </div>

                                <div id="social_media_container">
                                    <div class="social_media input-group mb-3">
                                        <select class="dropdown-toggle drop-custom" name="social_media[]">
                                            <option class="dropdown-item">Select Social</option>
                                            <option class="dropdown-item" value="facebook">Facebook</option>
                                            <option class="dropdown-item" value="instagram">Instagram</option>
                                            <option class="dropdown-item" value="twitter">Twitter</option>
                                            <option class="dropdown-item" value="tiktok">Tiktok</option>
                                        </select>
                                        <input type="url"
                                            class="form-control"aria-label="Text input with dropdown button"
                                            name="profile_link[]">
                                        <button class="btn btn-outline-secondary removeSocialBtn" type="button"
                                            onclick="removeSocialField(this)" style="font-weight: 900">Remove</button>
                                    </div>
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
        var socialFieldsCount = 0;

        function addSocialField() {
            if (socialFieldsCount < 3) {
                var socialFieldsContainer = document.getElementById("social_media_container");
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

                document.querySelectorAll('select[name="social_media[]"]').forEach(selectElement => {
                    selectElement.removeEventListener('change',
                        checkForDuplicateSocialMedia);
                    selectElement.addEventListener('change', checkForDuplicateSocialMedia);
                });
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

            // checkForDuplicateSocialMedia();
        }

        function checkForDuplicateSocialMedia() {
            var allSelections = document.querySelectorAll('select[name="social_media[]"]');
            var allValues = Array.from(allSelections).map(select => select.value);
            var hasDuplicate = allValues.some((value, index) => allValues.indexOf(value) !== index && value !==
                "Select Social");

            if (hasDuplicate) {
                swal.fire("You cannot add the same social media platform more than once.");
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "You cannot add the same social media platform more than once.",
                });
                allSelections.forEach(selectElement => {
                    if (allValues.filter(value => value === selectElement.value).length > 1) {
                        selectElement.value = "Select Social";
                    }
                });
            }
        }
    </script>
@endpush
