@extends('backend.app')

{{-- Title --}}
@section('title')
    System Setting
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
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="py-3 mb-4"><span class="text-muted fw-light">Tables / </span>System Setting</h4>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Update System Setting</h4>
                            <form action="{{ route('systemsetting.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="social_link" class="form-label">Title</label>
                                    <input value="@isset($setting){{ $setting->title }}@endisset"
                                        type="name" class="form-control @error('title') is-invalid @enderror"
                                        id="" name="title">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="social_link" class="form-label">Email Address</label>
                                    <input value="@isset($setting){{ $setting->email }}@endisset"
                                        type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="" name="email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                        rows="3">
@isset($setting)
{{ $setting->description }}
@endisset
</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="copyright" class="form-label">Copy Right Text</label>
                                    <textarea class="form-control @error('copyright') is-invalid @enderror" id="copyright" name="copyright" rows="3">
@isset($setting)
{{ $setting->copyright }}
@endisset
</textarea>
                                    @error('copyright')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Logo</label>
                                    <input type="file" class="form-control dropify @error('logo') is-invalid @enderror"
                                        id="image" name="logo" accept="image/*"
                                        data-default-file="@isset($setting){{ asset($setting->logo) }}@endisset">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Favicon (Only image are allowed, size: 33 x
                                        33)</label>
                                    <input type="file"
                                        class="form-control dropify @error('favicon') is-invalid @enderror" id="image"
                                        name="favicon" accept="image/*"
                                        data-default-file="@isset($setting){{ asset($setting->favicon) }}@endisset">
                                    @error('favicon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-danger">Submit</button>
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
@endpush
