@extends('frontend.app')
@section('content')
    <div class="offwhite-bg multistep-form-area">
        <div class="multistep-form-content-wrapper">


            <form action="{{ route('measurment.store') }}" method="post" class="multistep-form">
                @csrf
                <div class="form-block position-relative">

                    <div class="position-absolute form-block-inner form-block-nine">
                        <div class="form-step-progress">
                            <div class="form-header-line"></div>
                            <div class="form-step-wrapper d-flex justify-content-center overflow-hidden">
                                <div class="form-step-no d-flex justify-content-center align-items-center">
                                    <p class="text-center text-white fw-600">10/10</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-header">
                            <h3 class="heading-three mb-1">MEASUREMENTS</h3>
                        </div>
                        <div class="multistep-form-wrapper">

                            <div class="multistep-end-form">
                                <div class="endstep-input-row position-relative mb-lg-4 mb-3">
                                    <label class="label-midtop" for="end-input-age">Age</label>
                                    <input class="form-input-pri border-gray endstep" type="text" name="age"
                                        id="end-input-age" placeholder="Enter your age" required>
                                </div>
                                <div class="endstep-input-row position-relative mb-lg-4 mb-3 d-flex">
                                    <div class="w-50 pr-1">
                                        <label class="label-midtop" for="end-input-height-ft">Height (ft)</label>
                                        <input class="form-input-pri border-gray endstep" type="text" name="height_ft"
                                            id="end-input-height-ft" placeholder="Feet" required>
                                    </div>
                                    <div class="w-50 pl-1">
                                        <label class="label-midtop" for="end-input-height-in">Height (in)</label>
                                        <input class="form-input-pri border-gray endstep" type="text" name="height_in"
                                            id="end-input-height-in" placeholder="Inches" required>
                                    </div>
                                </div>
                                <div class="endstep-input-row position-relative mb-lg-4 mb-3">
                                    <label class="label-midtop" for="end-input-weight">Weight (lbs)</label>
                                    <input class="form-input-pri border-gray endstep" type="text" name="weight"
                                        id="end-input-weight" placeholder="Enter your weight in lbs" required>
                                </div>
                                <div class="endstep-input-row position-relative mb-lg-4 mb-3">
                                    <label class="label-midtop" for="end-target-weight">Target weight (lbs)</label>
                                    <input class="form-input-pri border-gray endstep" type="text" name="goal"
                                        id="end-target-weight" placeholder="Enter your target weight in lbs" required>
                                </div>
                            </div>

                            <div class="multistep-form-btns">
                                <button type="submit" value="Submit" class="w-100 cs-btn cs-btn-pri">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection
