<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Trainer;

class TrainerController extends Controller {
    public function index($slug) {

        $trainer = Trainer::with('trainerNutritions', 'trainerSocialLink')->where('slug', $slug)->first();

        return view('frontend.layouts.trainerProfile', compact('trainer'));
    }
}
