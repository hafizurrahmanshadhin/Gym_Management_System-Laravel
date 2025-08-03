{{-- <!--====== fitness tiles Starts ======--> --}}
@php
    $social_link = App\Models\SocialMedia::all();
@endphp

<style>
    a:link {
        text-decoration: none
    }

    .back_button {
        background: transparent;
        font-size: 18px;
        color: #FF5520;
        padding: 8px;
        border-style: solid;
        border-width: 1px;
        border-color: #FF5520;
        border-radius: 10px;
        font-weight: 500;
        transition: 0.5s all;
    }

    .back_button:hover {
        background: #FF5520;
        color: #ffffff
    }
</style>

<div class="fitness-tiles">
    <div class="container">
        <div class="fitness-tiles-top">
            <h2 class="heading-two text-center">yOUR PERSONALIZED FITNESS JOURNEY BEGINS HERE</h2>
        </div>
        <div style="display: flex;justify-content: end;">
            <a class="back_button" href="{{ route('question') }}"><svg xmlns="http://www.w3.org/2000/svg" width="18"
                    height="18" fill="currentColor" class="bi bi-arrow-bar-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M12.5 15a.5.5 0 0 1-.5-.5v-13a.5.5 0 0 1 1 0v13a.5.5 0 0 1-.5.5M10 8a.5.5 0 0 1-.5.5H3.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L3.707 7.5H9.5a.5.5 0 0 1 .5.5" />
                </svg>Back to the, Question</a></a>
        </div>
        <div class="fitness-tiles-grid d-flex flex-column" id="contentToDownload">
            <div class="row itness-tiles-row row-one">
                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Your Genic Age</h4>
                        <h3 class="heading-three text-white">{{ $data['userDetails']->age ?? '--' }} years</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Your Body age</h4>
                        <h3 class="heading-three text-white">{{ $data['bodyAge'] ?? '--' }} years</h3>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Weight (KG)</h4>
                        <h3 class="heading-three text-white">{{ number_format($data['weightInKg'] ?? '--', 2) }}</h3>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between position-relative">
                        <h4 class="heading-four fw-400 text-white">Need To
                            @if ($data['weightStatus'] === 'Underweight')
                                Gain
                            @elseif ($data['weightStatus'] === 'Overweight')
                                Lose
                            @else
                                Maintain
                            @endif
                        </h4>
                        <h3 class="heading-three text-white">
                            {{ $data['weightToChange'] ? number_format($data['weightToChange'], 2) : number_format($data['weightInKg'], 2) ?? '--' }}
                            kg</h3>
                        <div class="circular bg-orange position-absolute"></div>
                    </div>
                </div>

            </div>
            <div class="row itness-tiles-row row-two">
                <div class="col-lg-6 col-sm-12">
                    <div class="fitness-tile has-image d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Your Daily Fluid Intake</h4>
                        <h3 class="heading-three text-white">{{ $data['fluidIntake']->option ?? '--' }}</h3>
                        <img src="{{ asset('frontend/images/bottle group.png') }}" alt=""
                            class="fitness-tiles-img">
                    </div>
                </div>


                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Normal Daily Fluid Intake</h4>
                        <h3 class="heading-three text-white">
                            {{ $data['normalFluidIntake'] ? number_format($data['normalFluidIntake'], 2) : '--' }}</h3>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between position-relative">
                        <h4 class="heading-four fw-400 text-white">Need To Drink</h4>
                        <h3 class="heading-three text-white">
                            {{ $data['needToDrink'] ? number_format($data['needToDrink'], 2) : '--' }} litres</h3>
                        <div class="circular bg-orange position-absolute"></div>
                    </div>
                </div>

            </div>
            <div class="row itness-tiles-row row-two">
                <div class="col-lg-6 col-sm-12">
                    <div class="fitness-tile has-image d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">Your Daily amount of sleep</h4>
                        <h3 class="heading-three text-white">{{ $data['sleepDuration']->option ?? '--' }}</h3>
                        <img src="{{ asset('frontend/images/sleeping.png') }}" alt=""
                            class="fitness-tiles-img">
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between">
                        <h4 class="heading-four fw-400 text-white">recommended amount of sleep</h4>
                        <h3 class="heading-three text-white">{{ $data['recommendedSleepDuration'] ?? '--' }}</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="fitness-tile d-flex flex-column justify-content-between position-relative">
                        <h4 class="heading-four fw-400 text-white">Need To sleep</h4>
                        <h3 class="heading-three text-white">{{ $data['sleepNeed'] ?? '--' }} Hours</h3>
                        <div class="circular bg-orange position-absolute"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fitness-tiles-bottom d-flex justify-content-between">
            <div class="download-details d-flex align-items-center">
                <button class="cs-btn-pri download-btn" id="downloadPdfButton"><img
                        src="{{ asset('frontend/images/download-btn.png') }}" alt=""></button>
                <p class="text-color-orange fw-700">Download This Details</p>
            </div>
            <div class="fitness-social-links d-flex align-items-center">
                <ul class="d-flex social-icons footer-social-icons ">
                    @foreach ($social_link as $index => $item)
                        <li class="cs-social-icon"><a href="{{ $item->profile_link }}" target="blank"><i
                                    style="color: white;" class="bi bi-{{ $item->social_media }}"></i></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var element = document.getElementById('contentToDownload');
        var button = document.getElementById('downloadPdfButton');

        button.addEventListener('click', function() {

            var headerText = "Your Fitness Journey Report";

            var headerElement = document.createElement("div");
            headerElement.style.textAlign = "center";
            headerElement.style.marginBottom = "20px";
            headerElement.style.fontSize = "40px";
            headerElement.style.color = "#FF5520";
            headerElement.textContent = headerText;

            element.prepend(headerElement);


            html2pdf().from(element).set({
                margin: 1,
                filename: 'fitness-details.pdf',
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    orientation: 'portrait',
                    unit: 'in',
                    format: 'letter',
                    compressPDF: true
                }
            }).save().then(() => {
                // Remove the custom text elements after download to reset the page layout
                headerElement.remove();
                footerElement.remove();
            });
        });
    });
</script>
