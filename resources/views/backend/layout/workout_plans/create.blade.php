@extends('backend.app')

{{-- Title --}}
@section('title')
    Create Workout Plans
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
                            onclick="event.preventDefault(); window.history.back();">Plan List</a> /</span> Insert Workout
                    Plans</h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            {{-- <!-- Card header with title and "Add Workout Plan" button --> --}}
                            <div class="card-header">
                                <h5 class="m-0">Workout Plans</h5>
                                <button class="btn btn-primary add-plan-button" type="button"
                                    onclick="addWorkoutPlanField()">
                                    Add Workout Plan
                                </button>
                            </div>
                            <div class="card-body">
                                {{-- <!-- Form for inserting workout plans --> --}}
                                <form action="{{ route('plan.store', ['id' => $id]) }}" method="POST"
                                    enctype="multipart/form-data" id="workout_plan_form">
                                    @csrf
                                    <div id="workout_plans_container">
                                        {{-- <!-- Initial workout plan field --> --}}
                                        <div class="workout-plan-field">
                                            <label for="description_1" class="form-label">Workout Plan Details:</label>
                                            <textarea class="form-control ckeditor" id="description" name="descriptions[]" rows="3"></textarea>

                                            <label for="file_1" class="form-label mt-3">Upload Workout Plan File:</label>
                                            <input type="file" class="form-control dropify" id="file_1"
                                                name="files[]">
                                        </div>
                                    </div>
                                    {{-- <!-- Buttons for saving and resetting the form --> --}}
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary"><i
                                                class="bx bx-save"></i>Save</button>
                                        <button type="submit" class="btn btn-secondary" onclick="resetForm()">
                                            <i class="bx bx-reset"></i> Reset
                                        </button>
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

        let nextFieldId = 1;

        // Function to add a new workout plan field
        function addWorkoutPlanField() {
            var workoutPlansContainer = document.getElementById("workout_plans_container");
            var newWorkoutPlanField = document.createElement("div");
            var fieldId = `workout_plan_${nextFieldId}`;
            newWorkoutPlanField.id = fieldId;
            newWorkoutPlanField.className = "workout-plan-field";
            newWorkoutPlanField.innerHTML = `
                <label for="description_${nextFieldId}" class="form-label">Workout Plan Details:</label>
                <textarea class="form-control ckeditor" id="description_${nextFieldId}" name="descriptions[]" rows="3"></textarea>
                <label for="file_${nextFieldId}" class="form-label mt-3">Upload Workout Plan File:</label>
                <input type="file" class="form-control dropify" id="file_${nextFieldId}" name="files[]">
                <button class="btn btn-danger remove-plan-button" type="button"
                    onclick="removeWorkoutPlanField(this)">Remove Workout Plan</button>`;
            workoutPlansContainer.appendChild(newWorkoutPlanField);




            $(document).ready(function() {
                $('.dropify').dropify();
            });
            // Initialize CKEditor for the new textarea
            ClassicEditor
                .create(newWorkoutPlanField.querySelector('.ckeditor'))
                .then(editor => {
                    console.log('CKEditor initialized successfully');
                })
                .catch(error => {
                    console.error('Error initializing CKEditor:', error);
                });

            nextFieldId++;
        }

        // Function to remove a workout plan field
        function removeWorkoutPlanField(button) {
            var workoutPlanField = button.parentElement;
            workoutPlanField.remove();
            nextFieldId--;
        };

        // Initialize CKEditor for the initial textarea
        ClassicEditor
            .create(document.querySelector('.ckeditor'))
            .then(editor => {
                console.log('CKEditor initialized successfully');
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
            });

        // Function to reset the form
        function resetForm() {
            document.getElementById('workout_plan_form').reset();
        }
    </script>
@endpush
