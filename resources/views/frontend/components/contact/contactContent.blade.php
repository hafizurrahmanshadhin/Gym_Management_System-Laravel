<div class="contact-us sec-padding-top">
    <div class="container">
        <div class="row contact-form-content">
            <div class="col-lg-6">
                <div class="contact-form-left">
                    <h2 class="heading-two mb-3">CONTACT US</h2>
                    <p>Lorem ipsum dolor sit amet consectetur. Nulla viverra hac lectus offer consequat consectetur.
                    </p>
                    <div class="contact-links-wrapper">
                        <ul class="d-flex social-icons contact-us-icons mb-lg-5 mb-4 justify-content-start">
                            @foreach ($social_link as $index => $item)
                                <li class="cs-social-icon"><a href="{{ $item->profile_link }}" target="blank"><i
                                            style="color: white;" class="bi bi-{{ $item->social_media }}"></i></a></li>
                            @endforeach
                        </ul>
                        <a href="mailto:" class="contact-link-iconbox d-flex gap-4 align-items-center">
                            <div class="contact-icon">
                                <img src="{{ asset('frontend/images/envelope-icon.png') }}" alt="">
                            </div>
                            <div class="contact-link-info">
                                <p class="fw-600 text-color-black ">EMAIL ADDRESS</p>
                                @foreach ($setting as $index => $item)
                                    <p class="p-big">{{ $item->email }}</p>
                                @endforeach
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form-wrapper">
                    <h2 class="heading-two mb-4">GET IN TOUCH</h2>
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <input class="form-input-pri mb-3" type="text" placeholder="Your Full Name" name="fname"
                            id="fname" required>
                        <input class="form-input-pri mb-3" type="email" placeholder="Your Email Address"
                            name="email_addr" id="email_addr" required>
                        <textarea class="form-input-pri mb-2" placeholder="Your Message" name="msg" id="msg" cols="30"
                            rows="10"></textarea>
                        <button type="submit" class="cs-btn-pri w-100">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
