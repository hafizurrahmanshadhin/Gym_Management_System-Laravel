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
                            onclick="event.preventDefault(); window.history.back();">Questions</a>/</span> Insert Options
                </h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="m-0">Question Options</h5>
                                <button class="btn btn-primary add-option-button" type="button" onclick="addOptionField()">
                                    Add Option
                                </button>
                            </div>
                            <div class="card-body">
                                {{-- <!-- Form for inserting options --> --}}
                                <form action="{{ route('option.store', ['id' => $id]) }}" method="POST"
                                    enctype="multipart/form-data" id="options_form">
                                    @csrf
                                    <div id="options_container">
                                        {{-- <!-- Initial option field --> --}}
                                        <div class="option-field">
                                            <label for="option_1" class="form-label">Option:</label>
                                            <input type="text"
                                                class="form-control @error('options') is-invalid @enderror" id="option_1"
                                                name="options[]" value="{{ old('options[]') }}" placeholder="Enter Option">
                                            @error('options')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <button class="btn btn-danger remove-option-button" type="button"
                                                onclick="removeOptionField(this)">Remove Option</button>
                                        </div>
                                    </div>
                                    {{-- <!-- Buttons for saving and resetting the form --> --}}
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary"><i
                                                class="bx bx-save"></i>Save</button>
                                        <button type="button" class="btn btn-secondary" onclick="resetForm()">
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
    <script>
        let nextFieldId = 1;

        function addOptionField() {
            var optionsContainer = document.getElementById("options_container");
            var newOptionField = document.createElement("div");
            var fieldId = `option_${nextFieldId}`;
            newOptionField.id = fieldId;
            newOptionField.className = "option-field";
            newOptionField.innerHTML = `
                <label for="${fieldId}" class="form-label">Option:</label>
                <input type="text" class="form-control @error('options') is-invalid @enderror" id="${fieldId}" name="options[]" value="{{ old('options[]') }}" placeholder="Enter Option">
                @error('options')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <button class="btn btn-danger remove-option-button" type="button"
                    onclick="removeOptionField(this)">Remove Option</button>`;
            optionsContainer.appendChild(newOptionField);
            nextFieldId++;
        }

        function removeOptionField(button) {
            var optionField = button.parentElement;
            optionField.remove();
            nextFieldId--;
        }

        function resetForm() {
            document.getElementById('options_form').reset();
        }
    </script>
@endpush
