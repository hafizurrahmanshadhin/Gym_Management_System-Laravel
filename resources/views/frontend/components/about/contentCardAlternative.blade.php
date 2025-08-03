@php

    $social_link = App\Models\SocialMedia::all();

@endphp
<div class="content-card position-relative">
    <img class="content-card-bg alternative-style position-absolute"
        src="{{ asset('frontend/images/card-content-alt-img.jpg') }}" alt="">
    <div class="container">
        <div class="card-content-wrapper instructor-content-wrapper d-flex justify-content-end">
            <div class="card-content z-2">
                <h2 class="heading-two mb-3">WHO'S bEHIND the PLAN150 GYM</h2>
                <p class="mb-md-5 mb-4">Lorem ipsum dolor sit amet consectetur. Nulla viverra hac lectus offer
                    consequat consectetur. Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit amet
                    consectetur. Lorem ipsum dolor sit amet consectet ur. Nulla viverra hac lectus offer.</p>
                <div class="instructor-content d-flex justify-content-between align-items-end">
                    <div class="instructor-details">
                        <p class="text-color-orange fw-500">Kris Dickerson</p>
                        <p class="p-sm mb-2">Fitness Owner & Coach</p>
                        <ul class="d-flex social-icons about-card-icons">
                            @foreach ($social_link as $index => $item)
                                <li class="cs-social-icon"><a href="{{ $item->profile_link }}" target="blank"><i
                                            style="color: white;" class="bi bi-{{ $item->social_media ?? '' }}"></i></a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
