<div class="testimonial-area offwhite-bg">
    <div class="container">
        <div class="overflow-hidden testimonial-slider-overflow">
            <div class="sec-heading mb-64px">
                <h2 class="heading-two">TESTIMONIALS</h2>
            </div>
            <div class="testimonial-slider-wrapper">
                <div class="swiper testimonial-Swiper-wrapper">
                    <div class="swiper-wrapper">
                        @foreach ($testimonial as $index => $item)
                            <div class="swiper-slide cursor-pointer">
                                <div class="row testimonial-slider-item align-items-center">
                                    <div class="col-lg-6 g-0 testimonial-slider-img">
                                        <img src="{{ asset($item->image ?? 'frontend/images/no-image.jpg') }}"
                                            alt="">
                                    </div>
                                    <div class="col-lg-6 g-0 testimonial-content-wrapper">
                                        <div class="testimonial-content mb-64px">
                                            <p>{!! $item->testimonial_dsc !!}</p>
                                        </div>
                                        <div
                                            class="testimonial-author d-flex justify-content-between align-items-center">
                                            <div class="author-details">
                                                <p class="p-big fw-700">{{ $item->name }}</p>
                                            </div>
                                            <ul class="trainer-social-links d-flex justify-content-end gap-3">
                                                @foreach ($item->testimonialSocialLink as $social)
                                                    <li>
                                                        <a href="{{ $social->profile_link ?? '' }}" target="blank">
                                                            <i style="color: #FF5520;"
                                                                class="bi bi-{{ $social->social_media ?? '' }}"></i>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="testimonial-pagination">
                        <div class="swiper-pagination">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <style>
        .swiper-pagination-bullet {
            background-color: orange;
            /* Change the dot color to orange */
        }
    </style>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            var swiper = new Swiper('.testimonial-Swiper-wrapper', {
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                speed: 800,
            });
        });
    </script>
@endpush
