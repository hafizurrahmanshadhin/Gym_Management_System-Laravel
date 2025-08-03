<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserFeedback;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserFeedbackController extends Controller
{
    /**
     * Store user feedback with an uploaded file.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:jpg,png,jpeg,mp4,mov,avi',
            ]);

            if ($request->hasFile('file')) {
                $feedback = $request->file('file');
                $fileName = time().'.'.$feedback->getClientOriginalExtension();
                $feedback->move(public_path('uploads/user_feedback/'), $fileName);

                $userfeedback = new UserFeedback([
                    'user_id' => auth()->user()->id,
                    'file' => 'uploads/user_feedback/'.$fileName,
                ]);
                $userfeedback->save();
            }
            return redirect()->route('profile.show');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to store feedback: '.$e->getMessage());
        }
    }
}
