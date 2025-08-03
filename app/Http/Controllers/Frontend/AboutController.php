<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Trainer;

class AboutController extends Controller {
    public function index() {

        $trainer = Trainer::where('status', 'active')->get();

        return view('frontend.layouts.about', compact('trainer'));
    }

}
