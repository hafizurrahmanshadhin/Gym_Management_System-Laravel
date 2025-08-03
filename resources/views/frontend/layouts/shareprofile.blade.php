

@extends('frontend.app')

{{-- Title --}}
@section('title')


@section('content')

    @include('frontend.components.profile.profileHeroContent')

    <div class="profile-details offwhite-bg position-relative">
        <div class="container">
            <div class="profile-top d-flex gap-3 align-items-center">

                <div class="profile-img-wrapper position-relative">
                    @isset($userDetails)

                        @if ($userDetails->profile_picture)
                            <img class="profile-img" src="{{ asset($userDetails->profile_picture) }}" alt="Profile Picture">
                        @else
                            <img class="profile-img" src="{{ asset('frontend/images/profile-avatar.png') }}"
                                alt="Default Profile Picture">
                        @endif
                    @else
                        <img class="profile-img" src="{{ asset('frontend/images/profile-avatar.png') }}"
                            alt="Default Profile Picture">
                    @endisset
                </div>

                <div class="profile-author-intro">
                    <h1 class="heading-one text-white mb-md-4 mb-3">{{ $user->first_name }}
                        {{ $user->last_name }}</h1>
                </div>

            </div>

            <div class="row profile-info-wrapper d-flex">
                <div class="col-lg-4">
                    <div class="profile-info-left">
                        <div class="profile-basic">
                            <div class="single-profile-basic d-flex align-items-center justify-content-between">
                                <p><img class="profile-basic-icon" src="{{ asset('frontend/images/avatar.png') }}"
                                        alt="">Age *
                                </p>
                                <p>{{ $userDetails->age ?? '--' }}</p>
                            </div>
                            <div class="single-profile-basic d-flex align-items-center justify-content-between">
                                <p><svg class="profile-basic-icon" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" fill="#464444" stroke="#464444"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><defs><style>.a{fill:none;stroke:#464444;stroke-linecap:round;stroke-linejoin:round;}</style></defs><path class="a" d="M42.2012,12.5933l1.1506-5.8648A2.1153,2.1153,0,0,0,40.621,4.31l-4.99,1.6252a21.5781,21.5781,0,1,0,6.57,6.658Z"></path><path class="a" d="M24,12.3162c9.2732,0,11.9444,8.9257,11.9444,14.203S32.057,35.64,24,35.64s-11.9445-3.8439-11.9445-9.1212S14.7267,12.3162,24,12.3162Z"></path><path class="a" d="M24,31.6662c3.3243,0,6.2837-1.6288,7.5-5.7985A16.5445,16.5445,0,0,1,24,27.2359a16.5442,16.5442,0,0,1-7.5-1.3682C17.7162,30.0374,20.6756,31.6662,24,31.6662Z"></path></g></svg>Name</p>

                                <p>{{ $user->first_name }} {{ $user->last_name }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="profile-info-right">
                        <div class="your-plans">
                            <h2 class="heading-two">WORKOUT PLANS</h2>
                            <div class="plan-cards d-flex flex-column gap-3">
                                @forelse ($plan as $index => $item)
                                    <div class="plan-card d-flex">
                                        <div class="plan-no">
                                            <h2 class="fw-700">{{ sprintf('%02d', $index + 1) }}</h2>
                                        </div>
                                        <div class="plan-content d-flex gap-3 align-items-center">
                                            <p>{!! $item->description ?? '' !!}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p style="display: flex; justify-content: center; margin-top: 100px;">There are no plans for you.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
