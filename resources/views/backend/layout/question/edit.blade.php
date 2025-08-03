@extends('backend.app')

{{-- Title --}}
@section('title')
    Create Options
@endsection

@push('style')
    <style>
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-option-button {
            margin-bottom: 20px;
        }

        .option-field {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .remove-option-button {
            margin-top: 10px;
        }
    </style>
@endpush


@section('content')
    <div class="container-xl flex-grow-1 container-p-y">
        <div class="row">
            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-3 mb-4"><span class="text-muted fw-light"><a href=""
                            onclick="event.preventDefault(); window.history.back();">Questions</a> /</span> Insert Options
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="m-0">Question Options</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('option.update', ['id' => $id]) }}" method="POST"
                                    enctype="multipart/form-data" id="options_form">
                                    @csrf
                                    @method('PUT')
                                    <div id="options_container">
                                        <div class="option-field">
                                            <label for="option" class="form-label">Option:</label>
                                            <input type="text" class="form-control @error('option') is-invalid @enderror"
                                                id="option" name="option" value="{{ $workoutPlan->option }}"
                                                placeholder="Enter Option">
                                            @error('option')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary"><i
                                                class="bx bx-save"></i>Save</button>
                                    </div>
                                </form>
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
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>
@endpush
