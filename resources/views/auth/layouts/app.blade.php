@php
    $setting = App\Models\Setting::first();
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="{{ $setting->favicon ?? '' }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/datepicker/datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/flatpicker/flatpicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/nice-select/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/swiper-slider/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/lightbox/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/photogallery.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    @include('frontend.partials.navbar')

    @yield('content')

    @include('frontend.partials.footer')


    <script src="{{ asset('frontend/js/axios.min.js') }}"></script>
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


</body>

</html>
