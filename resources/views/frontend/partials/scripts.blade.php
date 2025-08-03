{{-- All the asset links for Back-end --}}

<script src="{{ asset('frontend/js/jquery.js') }}"></script>

<script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('frontend/vendor/swiper-slider/swiper-bundle.min.js') }}"></script>

<script src="{{ asset('frontend/vendor/datepicker/bootstrap-datepicker.js') }}" charset="UTF-8"></script>

<script src="{{ asset('frontend/vendor/flatpicker/flatpicker.js') }}" charset="UTF-8"></script>

<script src="{{ asset('frontend/vendor/nice-select/jquery.nice-select.min.js') }}" charset="UTF-8"></script>

<script src="{{ asset('frontend/vendor/counter-up/waypoints.js') }}"></script>

<script src="{{ asset('frontend/vendor/counter-up/jquery.counterup.min.js') }}"></script>

<script src="{{ asset('frontend/vendor/lightbox/magnific-popup.js') }}"></script>

<script src="{{ asset('frontend/js/main.js') }}"></script>

<script src="{{ asset('frontend/js/axios.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).ready(function() {
        toastr.options.timeOut = 10000;
        toastr.options.positionClass = 'toast-top-right';

        @if (Session::has('t-success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.success("{{ session('t-success') }}");
            console.log('test 1');
        @endif

        @if (Session::has('t-error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.error("{{ session('t-error') }}");
        @endif

        @if (Session::has('t-info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.info("{{ session('t-info') }}");
        @endif

        @if (Session::has('t-warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.warning("{{ session('t-warning') }}");
        @endif
    });
</script>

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
