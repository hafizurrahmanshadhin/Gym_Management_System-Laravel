@extends('backend.app')

{{-- Title --}}
@section('title')
    Edit Workout Plans
@endsection

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />

    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }

        /* Styles for the card header */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Style for the "Add Workout Plan" button */
        .add-plan-button {
            margin-bottom: 20px;
        }

        /* Style for the workout plan field */
        .workout-plan-field {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }

        /* Style for the "Remove Workout Plan" button */
        .remove-plan-button {
            margin-top: 10px;
        }
    </style>
@endpush


@section('content')
    <div class="container-xl flex-grow-1 container-p-y">
        <div class="row">
            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-3 mb-4"><span class="text-muted fw-light"><a href=""
                            onclick="event.preventDefault(); window.history.back();">Plan List</a> /</span> Update Plan</h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div style="display: flex; justify-content: space-between;">
                                <h5 class="card-header">Update Plan</h5>
                                {{-- <!-- Placeholder for potential additional elements --> --}}
                                <div style="align-items: center;display: flex;gap: 10px;"></div>
                            </div>
                            <div class="card-body">
                                {{-- <!-- Form for updating the workout plan --> --}}
                                <form action="{{ route('plan.update', ['id' => $id]) }}" method="POST"
                                    enctype="multipart/form-data" id="workout_plan_form">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div id="workout_plans_container">
                                            {{-- Workout plan details field --}}
                                            <div class="workout-plan-field">
                                                <label for="description_1" class="form-label">Workout Plan Details:</label>
                                                <textarea class="form-control" id="description" name="description" rows="3">{{ $workoutPlan->description }}</textarea> <br>
                                                <label for="file_1" class="form-label mt-3">Upload Workout Plan
                                                    File:</label>
                                                <input type="file" class="form-control mt-2 dropify" name="file"
                                                    data-default-file="{{ asset($workoutPlan->file) }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Buttons for saving and canceling the form --}}
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2">Save</button>
                                        <button type="button" onclick="resetForm(event)"
                                            class="btn btn-outline-secondary">Cancel</button>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>

    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });

        // Initialize CKEditor for the workout plan details field
        ClassicEditor
            .create(document.querySelector('#description'))
            .then(editor => {
                console.log('CKEditor initialized successfully');
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
            });

        // Function to reset the form and go back in history
        function resetForm(event) {
            event.preventDefault();
            window.history.back();
        }
    </script>
@endpush
