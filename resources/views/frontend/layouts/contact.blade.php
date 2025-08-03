@extends('frontend.app')

{{-- Title --}}
@section('title')
    Contact
@endsection

@section('content')
    @include('frontend.components.contact.pageHeroContent')
    @include('frontend.components.contact.contactContent')
@endsection
