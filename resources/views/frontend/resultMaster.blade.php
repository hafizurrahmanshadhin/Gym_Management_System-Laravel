<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Result</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/datepicker/datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/flatpicker/flatpicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/nice-select/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/swiper-slider/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <!-- Loader -->
    @include('frontend.components.pageloader.pageloader')

    @include('frontend.components.result.navbar')

    @yield('content')

    @include('frontend.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="{{ asset('frontend/js/jquery.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/swiper-slider/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/datepicker/bootstrap-datepicker.js') }}" charset="UTF-8"></script>
    <script src="{{ asset('frontend/vendor/nice-select/jquery.nice-select.min.js') }}" charset="UTF-8"></script>
    <script src="{{ asset('frontend/vendor/flatpicker/flatpicker.js') }}" charset="UTF-8"></script>
    <script src="{{ asset('frontend/vendor/counter-up/waypoints.js') }}"></script>
    <script src="{{ asset('frontend/vendor/counter-up/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    <script src="{{ asset('frontend/js/axios.min.js') }}"></script>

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

</body>

</html>
