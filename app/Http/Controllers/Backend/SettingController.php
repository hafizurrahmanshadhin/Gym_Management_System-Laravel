<?php

namespace App\Http\Controllers\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    /**
     * Display the system settings page.
     *
     * @return View
     */
    public function index()
    {
        // Assuming 'setting' is the correct table name
        $setting = Setting::latest('id')->first();
        return view('backend.layout.setting.systemsetting', compact('setting'));
    }

    /**
     * Update the system settings.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'email' => 'nullable',
            'description' => 'nullable',
            'logo' => 'nullable',
            'favicon' => 'nullable',
            'copyright' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $setting = Setting::firstOrNew();
            $setting->title = $request->title;
            $setting->email = $request->email;
            $setting->description = $request->description;
            $setting->copyright = $request->copyright;

            if (!empty($request['logo'])) {
                if (empty($setting->logo)) {
                    $logo = Helper::fileUpload($request->logo, 'setting', 'logo');
                } else {
                    // Remove Old File
                    @unlink(public_path('/').$setting->logo);

                    // Upload New Logo
                    $logo = Helper::fileUpload($request->logo, 'setting', 'logo');
                }
                $setting->logo = $logo;
            }

            if (!empty($request['favicon'])) {
                if (empty($setting->favicon)) {
                    $favicon = Helper::fileUpload($request->favicon, 'setting', 'favicon');
                } else {
                    // Remove Old File
                    @unlink(public_path('/').$setting->favicon);

                    // Upload New Logo
                    $favicon = Helper::fileUpload($request->favicon, 'setting', 'favicon');
                }
                $setting->favicon = $favicon;
            }

            $setting->save();
            return back()->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return back()->with('t-error', 'Failed to update');
        }
    }

    /**
     * Display the profile settings page.
     *
     * @return View
     */
    public function profileindex()
    {
        return view('backend.layout.setting.profile_setting.index');
    }

    /**
     * Display Mail resource.
     *
     * @return Factory|View
     */
    public function mailSetting()
    {
        if (User::find(auth()->user()->id)->hasPermissionTo('mail_setting')) {
            return view('backend.layout.setting.profile_setting.mail_setting');
        }
        return redirect()->back();
    }

    /**
     * Update Mail Setting
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function mailSettingUpdate(Request $request)
    {
        if (User::find(auth()->user()->id)->hasPermissionTo('mail_setting')) {
            $request->validate([
                'mail_mailer' => 'required|string',
                'mail_host' => 'required|string',
                'mail_port' => 'required|string',
                'mail_username' => 'nullable|string',
                'mail_password' => 'nullable|string',
                'mail_encryption' => 'nullable|string',
                'mail_from_address' => 'required|string',
            ]);
            try {
                $envContent = File::get(base_path('.env'));
                $lineBreak = "\n";
                $envContent = preg_replace([
                    '/MAIL_MAILER=(.*)\s/',
                    '/MAIL_HOST=(.*)\s/',
                    '/MAIL_PORT=(.*)\s/',
                    '/MAIL_USERNAME=(.*)\s/',
                    '/MAIL_PASSWORD=(.*)\s/',
                    '/MAIL_ENCRYPTION=(.*)\s/',
                    '/MAIL_FROM_ADDRESS=(.*)\s/',
                ], [
                    'MAIL_MAILER='.$request->mail_mailer.$lineBreak,
                    'MAIL_HOST='.$request->mail_host.$lineBreak,
                    'MAIL_PORT='.$request->mail_port.$lineBreak,
                    'MAIL_USERNAME='.$request->mail_username.$lineBreak,
                    'MAIL_PASSWORD='.$request->mail_password.$lineBreak,
                    'MAIL_ENCRYPTION='.$request->mail_encryption.$lineBreak,
                    'MAIL_FROM_ADDRESS='.'"'.$request->mail_from_address.'"'.$lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                return redirect()->back()->with('t-success', 'Update successfully');
            } catch (\Throwable $th) {
                return redirect(route('home'))->with('t-error', 'Failed to Update');
            }
        }
        return redirect()->back();
    }
}
