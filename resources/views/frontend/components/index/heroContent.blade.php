<div class="homepage-hero offwhite-bg">
    <div class="container">
        <div class="row align-items-center homepage-hero-content">
            <div class="col-lg-7">
                <div class="hero-left-content">
                    <div class="hero-left-title">
                        <h1 class="heading-one mb-3">START YOUR <span class="text-color-orange">FITNESS
                                JOURNEY</span> TODAY FOR <span class="text-color-orange">FREE</span><span
                                class=""><img src="{{ asset('frontend/images/title-bg.png') }}"
                                    alt=""></span></h1>
                        <p>Lorem ipsum dolors sit amet consectetur. Nulla viverra hac lectus consequat consectetur.
                        </p>
                    </div>
                    {{--  <div class="hero-subscribe-form mt-5 mb-4">
                        <form action="" method="" id="contactForm">
                            <input type="email" id="email" placeholder="Enter Your Email Address" name="email"
                                required>
                            <button type="submit" for = "email" class="cs-btn-pri subscribe-btn">Get your free plan
                                today</button>

                        </form>
                    </div>  --}}
                    <a href="{{ url('/login') }}"">
                        <button type="submit" for="email" class="cs-btn-pri subscribe-btn"
                            style="font-size: 20px; padding: 20px 30px; margin: 10px 0;">Get your free plan
                            today</button>
                    </a>

                    <div class="hero-left-bottom">
                        <p class="mb-3">Join the 30,000 users that receive our weekly newsletter</p>
                        <ul class="d-flex social-icons ">
                            @foreach ($social_link as $index => $item)
                                <li class="cs-social-icon"><a href="{{ $item->profile_link }}" target="blank"><i
                                            style="color: white;" class="bi bi-{{ $item->social_media }}"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-right-slider">
                    <div class="swiper-slider-wrapper">
                        <div class="swiper mySwiper-wrapper">
                            <div class="swiper-wrapper hero-swiper-slider">
                                <div class="swiper-slide cursor-grab">
                                    <a href="{{ asset('frontend/images/header-image.jpg') }}"
                                        data-lightbox="hero-slider"><img
                                            src="{{ asset('frontend/images/header-image.jpg') }}"
                                            class="d-block w-100"></a>
                                </div>
                                <div class="swiper-slide cursor-grab">
                                    <a href="{{ asset('frontend/images/hero-slide-2.jpg') }}"
                                        data-lightbox="hero-slider"><img
                                            src="{{ asset('frontend/images/hero-slide-2.jpg') }}"
                                            class="d-block w-100"></a>
                                </div>
                                <div class="swiper-slide cursor-grab">
                                    <a href="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                        data-lightbox="hero-slider"><img
                                            src="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                            class="d-block w-100"></a>
                                </div>
                                <div class="swiper-slide cursor-grab">
                                    <a href="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                        data-lightbox="hero-slider"><img
                                            src="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                            class="d-block w-100"></a>
                                </div>
                                <div class="swiper-slide cursor-grab">
                                    <a href="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                        data-lightbox="hero-slider"><img
                                            src="{{ asset('frontend/images/hero-slide-3.jpg') }}"
                                            class="d-block w-100"></a>
                                </div>
                            </div>
                            <div class="swiper-pagination">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{--  @push('scripts')
    <script>
        let contactForm = document.getElementById('contactForm')
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            let email = document.getElementById('email').value;

            let formData = {
                email: email,
            }

            let URl = "{{ route('subscribe.request') }}";

            try {
                let result = await axios.post(URl, formData);
                if (result.status === 201 && result.data.status === true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'You have successfully subscribed to our newsletter!',
                        text: 'Thank you for subscribing to our newsletter. You will now receive updates and news from us.',
                        showCancelButton: false,
                        showConfirmButton: true,
                        confirmButtonText: 'Great!',
                        confirmButtonColor: '#3085d6',
                    });
                    contactFormtwo.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong! Please try again later.',
                        showCancelButton: false,
                        showConfirmButton: true,
                        confirmButtonText: 'Try Again',
                        confirmButtonColor: '#3085d6',
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: error.response.data.error ??
                        'You have already subscribed to our newsletter!',
                    showCancelButton: false,
                    showConfirmButton: true,
                    confirmButtonText: 'Try Again',
                    confirmButtonColor: '#3085d6',
                });
            }
        })
    </script>
@endpush  --}}
