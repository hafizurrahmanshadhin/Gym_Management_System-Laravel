<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\UserDetail;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class QuestionAnswerController extends Controller {
    /**
     * Displays the question page to the user.
     *
     * @param  Request
     * @return View
     */
    public function index(Request $request) {
        $questions         = Question::all();
        $user_id           = auth()->id();
        $currentQuestionId = session('currentQuestionId', null);

        return view('frontend.layouts.question', compact('questions', 'user_id', 'currentQuestionId'));
    }

    /**
     * Stores user's answers to the database.
     *
     * @param  Request
     * @return RedirectResponse
     */
    public function store(Request $request) {
        try {
            $request->validate([
                'user_id' => 'required',
            ]);

            foreach ($request->input('answers') as $questionId => $optionIds) {
                foreach ($optionIds as $optionId) {
                    Answer::create([
                        'user_id'     => $request->user_id,
                        'question_id' => $questionId,
                        'option_id'   => $optionId,
                    ]);
                }
            }

            return redirect('profile.show');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to store answers: ' . $e->getMessage());
        }
    }

    /**
     * Displays the measurement page.
     *
     * @return View
     */
    public function measurment() {
        return view('frontend.components.question.measurment');
    }

    /**
     * Stores user's measurement details to the database.
     *
     * @param  Request
     * @return RedirectResponse
     */
    public function measurmentStore(Request $request) {
        try {
            $rules = [
                'age'       => 'nullable|numeric',
                'height_ft' => 'nullable|string|max:255',
                'height_in' => 'nullable|string|max:255',
                'weight'    => 'nullable|string|max:255',
                'goal'      => 'nullable|string|max:255',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Redirect::back()->withErrors($validator)->withInput();
            }

            $userDetails = UserDetail::firstOrNew(['user_id' => Auth::id()]);
            $userDetails->fill($request->only(array_keys($rules)));
            $userDetails->save();

            return redirect()->route('profile.show');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to store measurements: ' . $e->getMessage());
        }
    }
}
