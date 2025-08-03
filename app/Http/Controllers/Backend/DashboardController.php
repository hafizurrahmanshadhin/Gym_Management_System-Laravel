<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\DynamicPage;
use App\Models\Question;
use App\Models\Subscribe;
use App\Models\Testimonial;
use App\Models\Trainer;
use App\Models\TrainnerNutrition;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller {
    /**
     * Display the dashboard with key statistics.
     *
     * @return View
     */
    public function index() {

        $trainer = Trainer::get()->count();
        $user = User::get()->count();
        $testimonial = Testimonial::get()->count();
        $pages = DynamicPage::get()->count();
        $subscribes = Subscribe::get()->count();
        $consultation = Consultation::get()->count();
        $consultations = Consultation::with('user')->get()->take(5);
        $question      = Question::get()->count();
        $product       = TrainnerNutrition::get()->count();

        $data = [
            'trainer'       => $trainer,
            'user'          => $user,
            'testimonial'   => $testimonial,
            'pages'         => $pages,
            'subscribes'    => $subscribes,
            'consultation'  => $consultation,
            'consultations' => $consultations,
            'question'      => $question,
            'product'       => $product,
        ];
        return view('backend.layout.home.index', compact('data'));
    }
}
