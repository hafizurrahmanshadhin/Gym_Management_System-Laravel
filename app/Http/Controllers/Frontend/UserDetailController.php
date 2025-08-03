<?php

namespace App\Http\Controllers\Frontend;

use Exception;
use App\Models\User;
use Jorenvh\Share\Share;
use App\Models\UserDetail;
use App\Models\UserFeedback;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class UserDetailController extends Controller
{
    /**
     * Display the user profile.
     *
     * @return View
     */
    public function showProfile(Request $request)
    {
        // Retrieve user details and user information
        $userDetails = UserDetail::where("user_id", Auth::user()->id)->first();
        $user = User::where("id", Auth::user()->id)->first();
        $userfeedback = UserFeedback::where('user_id', auth()->user()->id)->get();

        $share = new Share();
        $userId = Auth::user()->id;
        $encryptedId = encrypt($userId);
        $shareLinks = $share->page(route('share.profile', ['id' => $encryptedId]))
                    ->facebook()
                    ->twitter()
                    ->linkedin()
                    ->whatsapp()
                    ->getRawLinks();

        return view('frontend.layouts.profile', compact('user', 'userDetails', 'userfeedback', 'shareLinks'));
    }


    /**
     * Store or update the user details.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'age' => 'required|numeric',
                'height_ft' => 'required|string|max:255',
                'height_in' => 'required|string|max:255',
                'weight' => 'required|string|max:255',
                'goal' => 'required|string|max:255',
                'calorie' => 'required|string|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Redirect::back()->withErrors($validator)->withInput();
            }
            $userDetails = UserDetail::firstOrNew(['user_id' => Auth::id()]);

            $userDetails->fill($request->only(array_keys($rules)));
            $userDetails->save();

            return redirect()->back()->with('t-success', 'Profile Updated Successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Failed to update profile: '.$e->getMessage());
        }
    }

    /**
     * Upload and update the user profile picture.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function uploadProfilePicture(Request $request)
    {
        try {
            $request->validate([
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $userDetails = UserDetail::where('user_id', Auth::id())->first();

            // If users detail don't exist, create a new UserDetail instance
            // and assign the authenticated user ID to the user_id attribute
            if (!$userDetails) {
                $userDetails = new UserDetail();
                $userDetails->user_id = Auth::id();
            }

            if ($userDetails && $userDetails->profile_picture) {
                $previousImagePath = public_path($userDetails->profile_picture);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            if ($request->hasFile('profile_picture')) {
                $image = $request->file('profile_picture');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('uploads/profile_pictures'), $imageName);
                $userDetails->profile_picture = 'uploads/profile_pictures/'.$imageName;
            }

            $userDetails->save();

            return redirect()->back()->with('t-success', 'Profile Picture Updated');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Failed to update profile picture: '.$e->getMessage());
        }
    }
}
