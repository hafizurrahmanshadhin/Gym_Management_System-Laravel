@extends('frontend.app')

{{-- Title --}}
@section('title')
    Home
@endsection

@section('content')
    @include('frontend.components.index.heroContent')
    @include('frontend.components.index.subscriptionContent')
    @include('frontend.components.index.scheduleContent')
    @include('frontend.components.index.ageCalculatorContent')
    @include('frontend.components.index.testimonialsContent')
@endsection
