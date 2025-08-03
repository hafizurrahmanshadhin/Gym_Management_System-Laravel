<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SocialMedia;

class ContactController extends Controller {
    public function index() {

        $setting = Setting::all();

        $social_link = SocialMedia::all();

        return view('frontend.layouts.contact', compact('social_link', 'setting'));
    }
}
