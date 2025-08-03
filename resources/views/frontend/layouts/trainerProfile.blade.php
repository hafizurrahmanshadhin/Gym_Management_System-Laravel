@extends('frontend.app')

@section('content')
    {{-- <!--====== Page Hero Starts ======--> --}}

    <div class="page-hero trainer-profile-page sec-padding position-relative">
        <div class="container">
            <div class="page-hero-wrapper position-relative z-1">
                <h1 class="heading-one text-white">TRAINERS PROFILE</h1>
            </div>
        </div>
    </div>

    {{-- <!--====== Page Hero Ends ======--> --}}


    {{-- <!--====== Contact Form Starts ======--> --}}

    <div class="traniner-single-details offwhite-bg sec-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="trainer-single-left position-relative">
                        <img src="{{ asset($trainer->image ?? '') }}" alt="">
                        <div class="trainer-info static-info">
                            <div class="row justify-content-between align-items-center">
                                <div class="col-xl-8">
                                    <p class="text-color-orange fw-500">{{ $trainer->position ?? '' }}</p>
                                    <h3 class="heading-three text-white">{{ $trainer->name ?? '' }}</h3>
                                </div>
                                <div class="col-xl-4">
                                    <ul class="trainer-social-links d-flex justify-content-end gap-3">
                                        @foreach ($trainer->trainerSocialLink as $social)
                                            <li>
                                                <a href="{{ $social->profile_link ?? '' }}" target="blank">
                                                    <i style="color: white;"
                                                        class="bi bi-{{ $social->social_media ?? '' }}"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="traniner-single-right">
                        <div class="biography mb-64px">
                            <h4 class="heading-four mb-4">BIOGRAPHY</h4>
                            <p class="p-big">{!! $trainer->about ?? '' !!}</p>
                        </div>
                        <div class="qualifications mb-64px">
                            <h4 class="heading-four mb-4">QUALIFICATIONS</h4>
                            <div class="trainer-qualifications-list">
                                {!! $trainer->qualification ?? '' !!}
                            </div>
                        </div>
                        <div class="plans-suppliments mb-64px">
                            <h4 class="heading-four mb-4">JOHN'S WORKOUT PLAN AND SUPPLEMENT</h4>
                            <div class="row suppliment-plans-card">
                                <div class="col-xl-6">
                                    <div class="plan-list-wrapper">
                                        <h4 class="heading-four text-color-orange">WORKOUT PLAN</h4>
                                        <p class="p-sm mb-4 fw-500 text-color-black">{{ $trainer->duration ?? '' }}</p>
                                        <P>{!! $trainer->workout_plan ?? '' !!}</P>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="suppliment-card">
                                        <div class="suppliment-card-img d-flex align-items-center justify-content-center">
                                            <img src="{{ asset($trainer->trainerNutritions->product_image ?? '') }}"
                                                alt="">
                                        </div>

                                        <div class="suppliment-card-content">
                                            <h4 class="heading-four mb-2">{{ $trainer->trainerNutritions->title ?? '' }}
                                            </h4>
                                            <p class="mb-3">{!! $trainer->trainerNutritions->description ?? '' !!}</p>
                                            <a href="{{ $trainer->trainerNutritions->link ?? '' }}"
                                                class="fw-500 text-btn arrow-btn text-color-orange">View In
                                                Shop<img class="ms-2" src="{{ asset('frontend/images/arrow-right.png') }}"
                                                    alt=""></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <!--====== Contact Form Ends ======--> --}}
@endsection
@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush
