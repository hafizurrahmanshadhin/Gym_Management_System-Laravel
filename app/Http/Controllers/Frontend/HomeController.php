<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use App\Models\SubscriptionService;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\UserDetail;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller {
    public function index() {

        $SubscriptionService = SubscriptionService::all();

        $testimonial = Testimonial::all();

        $social_link = SocialMedia::all();

        return view('frontend.layouts.index', compact('SubscriptionService', 'testimonial', 'social_link'));
    }

    /**
     * Update user information.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function updateUser(Request $request) {
        try {
            // Update user attributes in the 'users' table
            $user = User::find(auth()->id());
            $user->update([
                'first_name' => $request->input('first_name'),
                'last_name'  => $request->input('last_name'),
            ]);

            $userDetails = UserDetail::where('user_id', auth()->id())->first();
            if ($userDetails) {
                $userDetails->update([
                    'weight'    => $request->input('weight'),
                    'height_ft' => $request->input('height_ft'),
                    'height_in' => $request->input('height_in'),
                    'age'       => $request->input('age'),
                    'goal'      => $request->input('goal'),
                    'calorie'   => $request->input('calorie'),
                ]);
            } else {
                UserDetail::create([
                    'user_id'   => auth()->id(),
                    'weight'    => $request->input('weight'),
                    'height_ft' => $request->input('height_ft'),
                    'height_in' => $request->input('height_in'),
                    'age'       => $request->input('age'),
                    'goal'      => $request->input('goal'),
                    'calorie'   => $request->input('calorie'),
                ]);
            }
            return redirect()->back();
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    /**
     * Update user password.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function updatePassword(Request $request) {

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $user = auth()->user();
            if ((!Hash::check($request->current_password, $user->password))) {
                return response()->json(['errors' => ['current_password' => ['Your current password does not match.']]],
                    422);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json(['success' => 'Password updated successfully.']); // Adjusted to return JSON

        } catch (Exception $e) {
            return response()->json(['error' => 'Password failed to update.'], 500);
        }
    }
}
