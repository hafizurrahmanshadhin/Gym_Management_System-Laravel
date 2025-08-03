@extends('frontend.app')

{{-- Title --}}
@section('title')
    About
@endsection

@section('content')
    @include('frontend.components.about.pageHeroContent')
    @include('frontend.components.about.contentCard')
    @include('frontend.components.about.counterContent')
    @include('frontend.components.about.contentCardAlternative')
    @include('frontend.components.about.expertTrainersContent')
@endsection
