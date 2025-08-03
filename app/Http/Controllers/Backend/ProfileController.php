<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller {
    /**
     * Update the user profile.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function updateProfile(Request $request) {
        try {
            // Update user attributes in the 'users' table
            $user = User::find(auth()->id());
            $user->update([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'email' => $request->input('email'),
            ]);

            if (Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Your current password does not match.']);
            }

            return redirect()->back()->with('t-success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', 'An error occurred while updating the profile.');
        }
    }

    /**
     * Update the user password.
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
            $user = User::find(auth()->user()->id);
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['errors' => ['current_password' => ['Your current password does not match.']]],
                    422);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json(['success' => 'Password updated successfully.']);
        } catch (\Exception $e) {

            return response()->json(['error' => 'Password failed to update.'], 500);
        }
    }


    /**
     * Upload the user profile picture.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function uploadProfilePicture(Request $request) {
        try {
            $request->validate([
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4048',
            ]);

            $userDetails = UserDetail::where('user_id', Auth::id())->first();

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
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', 'An error occurred while uploading the profile picture.');
        }
    }
}
