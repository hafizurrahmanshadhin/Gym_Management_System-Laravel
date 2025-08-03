@extends('frontend.app')

{{-- Title --}}
@section('title')
    Testimonial
@endsection

@section('content')
    @include('frontend.components.testimonials.pageHeroContent')
    @include('frontend.components.testimonials.testimonialsContent')
@endsection
