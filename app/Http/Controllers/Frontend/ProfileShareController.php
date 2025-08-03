<?php

namespace App\Http\Controllers\Frontend;

use App\Models\User;
use Jorenvh\Share\Share;
use App\Models\UserDetail;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class ProfileShareController extends Controller
{


    public function index($id)
    {
        try {

            $decryptedId = Crypt::decrypt($id);

            $user = User::findOrFail($decryptedId);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {

            return redirect('/')->with('t-error', 'Invalid link.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return redirect('/')->with('t-error', 'User not found.');
        }


        $user = User::findOrFail($decryptedId);
        $plan = WorkoutPlan::where('user_id', $decryptedId)->get();
        $userDetails = UserDetail::where('user_id', $decryptedId)->first();

        return view('frontend.layouts.shareprofile', compact('user', 'plan', 'userDetails'));
    }
}
