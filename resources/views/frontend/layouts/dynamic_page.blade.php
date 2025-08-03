@extends('frontend.app')

{{-- Title --}}
@section('title', "$pageData->page_title")


@section('content')
    <div class="contact-us">
        <div class="container">
            <div class="row contact-form-content">
                <div style="padding-top: 50px;">
                    <h2 class="content-title">{{ $pageData->page_title }}</h2>
                    <p>{!! $pageData->page_content !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
