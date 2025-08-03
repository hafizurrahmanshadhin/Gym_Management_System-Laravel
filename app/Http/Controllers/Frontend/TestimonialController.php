<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonial = Testimonial::with(['TestimonialSocialLink'])->where('status', 'active')->get();

        return view('frontend.layouts.testimonial', compact('testimonial'));
    }
}
