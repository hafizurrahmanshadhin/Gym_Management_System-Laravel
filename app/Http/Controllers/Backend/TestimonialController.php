<?php

namespace App\Http\Controllers\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\TestimonialSocialLink;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the testimonials.
     *
     * @param  Request  $request
     * @return Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Testimonial::latest();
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
                ->addColumn('testimonial_dsc', function ($data) {
                    $testimonialDescription = $data->testimonial_dsc;

                    $status = '<p>'.$testimonialDescription.' </p>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="'.route('testimonial.edit', ['id' => $data->id]).'" type="button" class="btn btn-success text-white" title="Edit">
                              <i class="bx bxs-edit"></i>
                              </a>

                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['image', 'status', 'action', 'testimonial_dsc'])
                ->make(true);
        }

        return view('backend.layout.testimonial.index');
    }

    /**
     * Show the form for creating a new testimonial.
     *
     * @return Factory|\Illuminate\View\View|View
     */
    public function create()
    {
        return view('backend.layout.testimonial.create');
    }

    /**
     * Store a newly created testimonial in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'testimonial_dsc' => 'required|string',
            'name' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'social_media' => 'required',
            'profile_link' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $testimonial = new Testimonial();
            $testimonial->name = $request->name;
            $testimonial->testimonial_dsc = $request->testimonial_dsc;

            $randomString = Str::random(20);

            $Image = Helper::fileUpload($request->file('image'), 'testimonial', $request->image.'_'.$randomString);

            $testimonial->image = $Image;
            $testimonial->save();

            foreach ($request->social_media as $key => $social) {
                $testimonialSocialLink = new TestimonialSocialLink();
                $testimonialSocialLink->testimonial_id = $testimonial->id;
                $testimonialSocialLink->social_media = $social;
                $testimonialSocialLink->profile_link = $request->profile_link[$key];
                $testimonialSocialLink->save();
            }

            return redirect()->route('testimonial.index')->with('t-success', 'Testimonial created successfully.');
        } catch (Exception $e) {
            return redirect()->route('testimonial.index')->with('t-error', 'Testimonial failed to create.');
        }
    }

    /**
     * Display the form for editing an existing testimonial.
     *
     * @param $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $testimonial = Testimonial::with(['TestimonialSocialLink'])->findOrFail($id);
        return view('backend.layout.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified testimonial in storage.
     *
     * @param  Request  $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'testimonial_dsc' => 'nullable|string',
            'name' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'social_media' => 'nullable',
            'profile_link' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $testimonial = Testimonial::findOrFail($id);
            $testimonial->name = $request->name;
            $testimonial->testimonial_dsc = $request->testimonial_dsc;
            // $testimonial->social_link     = $request->social_link;

            if ($request->image) {
                if (File::exists($testimonial->image)) {
                    File::delete($testimonial->image);
                }
                // random string generator
                $randomString = Str::random(20);

                // Image store in local
                $Image = Helper::fileUpload($request->file('image'), 'testimonial', $request->image.'_'.$randomString);

                $testimonial->image = $Image;
            }

            $testimonial->save();

            $testimonialSocialLink = $request->input('id');
            foreach ($request->social_media as $key => $social) {
                if (in_array($key, $request->social_id)) {
                    // Update.
                    $testimonialSocialLink = TestimonialSocialLink::find($key);
                    $testimonialSocialLink->testimonial_id = $testimonial->id;
                    $testimonialSocialLink->social_media = $social;
                    $testimonialSocialLink->profile_link = $request->profile_link[$key];
                    $testimonialSocialLink->save();
                } else {
                    // Create
                    $testimonialSocialLink = new TestimonialSocialLink();
                    $testimonialSocialLink->testimonial_id = $testimonial->id;
                    $testimonialSocialLink->social_media = $social;
                    $testimonialSocialLink->profile_link = $request->profile_link[$key];
                    $testimonialSocialLink->save();
                }
            }


            return redirect()->route('testimonial.index')->with('t-success', 'Testimonial updated successfully.');
        } catch (Exception $e) {
            return redirect()->route('testimonial.index')->with('t-error', 'Testimonial failed to update.');
        }
    }

    /**
     * Remove the specified testimonial from storage.
     *
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if (File::exists(public_path($testimonial->image))) {
            File::delete(public_path($testimonial->image));
        }
        $testimonial->delete();
        return response()->json([
            'success' => true,
            'message' => 'Testimonial deleted successfully.',
        ]);
    }

    public function socialLinkDestroy($id)
    {
        try {
            $socialLink = TestimonialSocialLink::findOrFail($id);
            $socialLink->delete();

            return response()->json(['message' => 'Social link deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Social link failed to delete.']);
        }

    }

    /**
     * Toggle the status (active/inactive) of the specified testimonial.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = Testimonial::where('id', $id)->first();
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
