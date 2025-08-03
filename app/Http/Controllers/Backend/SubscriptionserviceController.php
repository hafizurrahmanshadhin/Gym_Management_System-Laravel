<?php

namespace App\Http\Controllers\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\SubscriptionService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class SubscriptionserviceController extends Controller {
    /**
     * Display a listing of the subscription services.
     *
     * @param  Request  $request
     * @return JsonResponse|View
     * @throws Exception
     */
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = SubscriptionService::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = !empty($data->image) ? asset($data->image) : asset('backend/img/no-image.jpg');
                    $status = '<img src="'.$url.'" alt="image" width="50px" height="50px">';
                    return $status;
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert('.$data->id.')" type="checkbox" class="form-check-input" id="customSwitch'.$data->id.'" getAreaid="'.$data->id.'" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch'.$data->id.'" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="'.route('subscription.edit', ['id' => $data->id]).'" type="button" class="btn btn-success text-white" title="Edit">
                                <i class="bx bxs-edit"></i>
                              </a>

                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['image', 'status', 'action', 'description'])
                ->make(true);
        }

        return view('backend.layout.subscription.index');
    }

    /**
     * Show the form for creating a new subscription service.
     *
     * @return View
     */
    public function create() {
        return view('backend.layout.subscription.create');
    }

    /**
     * Store a newly created subscription service in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request) {

        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|string',
                'title' => 'required|string',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
                'price' => 'nullable|string',
                'package_duration' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            $subscription = new SubscriptionService();
            $subscription->type = $request->type;
            $subscription->title = $request->title;
            $subscription->description = $request->description;
            $subscription->price = $request->price;
            $subscription->package_duration = $request->package_duration;

            $randomString = Str::random(20);

            if ($request->image) {
                $Image = Helper::fileUpload($request->file('image'), 'subscription', $request->image.'_'.$randomString);
                $subscription->image = $Image;
            }

            $subscription->save();

            return redirect()->route('subscription.index')->with('t-success', 'Testimonial Created successfully.');
        } catch (Exception $e) {
            return redirect()->route('subscription.index')->with('t-error', 'Testimonial failed to create.');
        }
    }

    /**
     * Display the edit form for a subscription service.
     *
     * @param $id
     * @return View
     */
    public function edit($id) {
        $subscription = SubscriptionService::findOrFail($id);

        return view('backend.layout.subscription.update', compact('subscription'));
    }

    /**
     * Update a subscription service in storage.
     *
     * @param  Request  $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'price' => 'nullable|string',
            'package_duration' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $subscription = SubscriptionService::findOrFail($id);
            $subscription->type = $request->type;
            $subscription->title = $request->title;
            $subscription->description = $request->description;
            $subscription->price = $request->price;
            $subscription->package_duration = $request->package_duration;

            if ($request->image) {
                if (File::exists($subscription->image)) {
                    File::delete($subscription->image);
                }

                // Image store in local
                $Image = Helper::fileUpload($request->file('image'), 'subscription', $request->image.'_'.$randomString);

                $subscription->image = $Image;
            }

            $subscription->save();
            return redirect()->route('subscription.index')->with('t-success', 'Testimonial updated successfully.');
        } catch (Exception $e) {
            return redirect()->route('subscription.index')->with('t-error', 'Testimonial failed to update.');
        }
    }

    /**
     * Delete a subscription service.
     *
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id) {
        $subscription = SubscriptionService::findOrFail($id);
        if (File::exists(public_path($subscription->image))) {
            File::delete(public_path($subscription->image));
        }
        $subscription->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }

    /**
     * Toggle the status (active/inactive) of a subscription service.
     *
     * @param  int  $id  ID of the subscription to toggle
     * @return JsonResponse
     */
    public function status($id) {
        $data = SubscriptionService::where('id', $id)->first();
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        }
    }
}
