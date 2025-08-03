<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use App\Models\Setting;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactFormController extends Controller {
    public function sendContactForm(Request $request) {
        $request->validate([
            'fname'      => 'required',
            'email_addr' => 'required|email',
            'msg'        => 'required|string',
        ]);

        $name    = $request->input('fname');
        $email   = $request->input('email_addr');
        $message = $request->input('msg');

        try {
            $settingEmail = Setting::latest('id')->first()->email;

            Mail::to($settingEmail)->send(new ContactFormMail($name, $email, $message, $settingEmail));

            return redirect()->back()->with('t-success', 'Message sent successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Failed to send message: ' . $e->getMessage());
        }
    }
}
