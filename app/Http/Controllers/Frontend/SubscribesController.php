<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscribe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscribesController extends Controller
{
    /**
     * Handle a subscription request.
     *
     * @param  Request  $request  The HTTP request containing the user's email address.
     * @return JsonResponse
     */
    public function subscribeRequest(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|unique:subscribes,email',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->messages(),
                ], 422);
            }

            $subscribe = new Subscribe;
            $subscribe->email = $request->email;
            $subscribe->save();

            return response()->json([
                'status' => true,
                'message' => 'You have successfully subscribed to our newsletter.',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
