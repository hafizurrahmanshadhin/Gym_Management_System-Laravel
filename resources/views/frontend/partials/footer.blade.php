@php
    $pageData = App\Models\DynamicPage::all();

    $setting = App\Models\Setting::first();

    $social_link = App\Models\SocialMedia::all();
@endphp

<footer>
    {{--  <div class="footer-top sec-padding-top">
        <div class="container">
            <div class="row footer-newsletter align-items-center">
                <div class="col-lg-6">
                    <h2 class="heading-two">SUBSCRIBE tO OUR NEWSLETTER</h2>
                </div>
                <div class="col-lg-6 footer-newsletter-form-wrapper d-flex">
                    <div class="hero-subscribe-form">
                        <form action="" method="" id="contactFormtwo">
                            <input type="email" id="email2" placeholder="Enter Your Email Address" name="email"
                                required>
                            <button type="submit" for = "email2" class="cs-btn-pri subscribe-btn">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>  --}}
    <div class="footer-widgets">
        <div class="container">
            <div class="row">
                <div class="col-md-4">

                    <div class="footer-logo d-flex flex-column">
                        {{-- <img class="mb-3" src="{{ asset($setting->logo) }}" alt="" /> --}}
                        <img src="{{ asset($setting->logo ?? 'frontend/images/logo.png') }}" width="200px"
                            height="35px"="logo" />

                        <p class="p-big text-tabletsm-center mt-4">
                            {{ $setting->description ?? 'It is a long established fact that a reader will be distracted.' }}
                        </p>
                    </div>

                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="footer-list-wrapper d-flex flex-column align-items-center">
                        <ul class="footer-list">
                            <li>
                                <h4 class="heading-four fw-500">Menu</h4>
                            </li>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ url('/about') }}">About</a></li>
                            <li><a href="{{ url('/contact') }}">Contact</a></li>
                            <li><a href="{{ url('/testimonials') }}">Testimonials</a></li>
                            @foreach ($pageData as $index => $item)
                                <li><a
                                        href="{{ route('custom.page', ['page_slug' => $item->page_slug]) }}">{{ $item->page_title }}</a>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="footer-social-wrapper d-flex flex-column">

                        <a href="mailto:{{ $setting->email ?? '' }}"
                            class="footer-contact-link mb-4 d-flex align-items-center"><img
                                src="{{ asset('frontend/images/envelope-icon.png') ?? '' }}"
                                alt="">{{ $setting->email ?? 'example@example.com' }}</a>


                        <ul class="d-flex social-icons footer-social-icons ">
                            @foreach ($social_link as $index => $item)
                                <li class="cs-social-icon"><a href="{{ $item->profile_link }}" target="blank"><i
                                            style="color: white;"
                                            class="bi bi-{{ $item->social_media ?? '' }}"></i></a></li>
                            @endforeach
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom d-flex justify-content-center align-items-center gap-4">
        <p class="footer-copyright-text">{{ $setting->copyright ?? '' }}</p>
    </div>
</footer>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        let contactFormtwo = document.getElementById('contactFormtwo')
        contactFormtwo.addEventListener('submit', async (event) => {
            event.preventDefault();
            let email = document.getElementById('email2').value;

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
@endpush
