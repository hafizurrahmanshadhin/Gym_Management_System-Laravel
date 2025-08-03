<?php

namespace App\Http\Controllers\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\TrainerSocialLink;
use App\Models\TrainnerNutrition;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class TrainerController extends Controller
{
    /**
     * Display a listing of the trainers.
     *
     * @param  Request  $request
     * @return JsonResponse|View
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = Trainer::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = !empty($data->image) ? asset($data->image) : asset('backend/img/no-image.jpg');
                    $status = '<img src="'.$url.'" alt="image" width="50px" height="50px">';
                    return $status;
                })
                ->addColumn('qualification', function ($data) {

                    $qualificationsDescription = $data->qualification;

                    $status = '<p>'.$qualificationsDescription.' </p>';

                    return $status;
                })
                ->addColumn('workout_plan', function ($data) {

                    $workout_plans = $data->workout_plan;

                    $status = '<p>'.$workout_plans.' </p>';

                    return $status;
                })
                ->addColumn('about', function ($data) {

                    $abouts = $data->about;

                    $status = '<p>'.$abouts.' </p>';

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
                            <a href="'.route('trainer.edit', ['id' => $data->id]).'" type="button" class="btn btn-success text-white" title="Edit">
                                <i class="bx bxs-edit"></i>
                              </a>

                            <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bx bxs-trash"></i>
                            </a>

                            </div>';
                })
                ->rawColumns([
                    'image', 'status', 'action', 'qualification', 'workout_plan', 'about', 'product_image',
                    'description'
                ])
                ->make(true);
        }
        return view('backend.layout.trainer.index');
    }

    /**
     * Show the form for creating a new trainer.
     *
     * @return View
     */
    public function create()
    {
        $nutritionPlans = TrainnerNutrition::all();
        return view('backend.layout.trainer.create', compact('nutritionPlans'));
    }

    /**
     * Store a newly created trainer in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trainner_nutrition_id' => 'required',
            'name' => 'required',
            'position' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:4048',
            'about' => 'required',
            'qualification' => 'required',
            'duration' => 'required|in:per-day,per-week,per-month',
            'workout_plan' => 'required',
            'social_media' => 'required',
            'profile_link' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $slug = Helper::makeSlug(Trainer::class, $request->name);

            // Trainer
            $trainer = new Trainer();
            $trainer->trainner_nutrition_id = $request->trainner_nutrition_id;
            $trainer->name = $request->name;
            $trainer->slug = $slug;
            $trainer->position = $request->position;
            $trainer->about = $request->about;
            $trainer->qualification = $request->qualification;
            $trainer->duration = $request->duration;
            $trainer->workout_plan = $request->workout_plan;

            $randomString = Str::random(20);

            $trainer->image = Helper::fileUpload($request->file('image'), 'event-flyer', $slug.'_'.$randomString);

            $trainer->save();

            foreach ($request->social_media as $key => $social) {
                $trainer_social = new TrainerSocialLink();
                $trainer_social->trainer_id = $trainer->id;
                $trainer_social->social_media = $social;
                $trainer_social->profile_link = $request->profile_link[$key];
                $trainer_social->save();
            }
            return redirect()->route('trainer.index')->with('t-success', 'Trainer created successfully.');
        } catch (Exception $e) {
            return redirect()->route('trainer.index')->with('t-error', 'Trainer failed to create');
        }
    }

    /**
     * Display the form for editing a specified trainer resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id)
    {
        // Fetch the trainer by ID with related data. Adjust relationship names as necessary.
        $trainer = Trainer::with(['trainerSocialLink', 'trainerNutritions'])->findOrFail($id);

        // Fetch all nutrition plans for selection in the dropdown.
        $nutritionPlans = TrainnerNutrition::all();
        return view('backend.layout.trainer.edit', compact('trainer', 'nutritionPlans'));
    }

    /**
     * Update the specified trainer resource in storage.
     *
     * @param  Request  $request
     * @param  $id
     * @return RedirectResponse|void
     */

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'trainner_nutrition_id' => 'required',
            'name' => 'nullable',
            'position' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4048',
            'about' => 'nullable',
            'qualification' => 'nullable',
            'duration' => 'nullable|in:per-day,per-week,per-month',
            'workout_plan' => 'nullable',
            'id' => 'required',
            'social_media' => 'nullable',
            'profile_link' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $data = Trainer::where('id', $request->id)->first();

            if ($data) {
                if ($request->has('name')) {
                    $slug = Helper::makeSlug(Trainer::class, $request->name);
                } else {
                    $slug = $data->slug;
                }

                // Trainer Method
                $trainer = Trainer::find($id);
                $trainer->trainner_nutrition_id = $request->trainner_nutrition_id;
                $trainer->slug = $slug;
                $trainer->name = $request->name;
                $trainer->position = $request->position;
                $trainer->about = $request->about;
                $trainer->qualification = $request->qualification;
                $trainer->duration = $request->duration;
                $trainer->workout_plan = $request->workout_plan;

                if ($request->image) {
                    if (File::exists($trainer->image)) {
                        File::delete($trainer->image);
                    }
                    // random string generator
                    $randomString = Str::random(20);

                    $image = Helper::fileUpload($request->file('image'), 'trainer', $request->image.'_'.$randomString);

                    $trainer->image = $image;
                }

                $trainer->save();

                $trainer_social = $request->input('id');
                foreach ($request->social_media as $key => $social) {
                    if (in_array($key, $request->social_id)) {
                        // Update.
                        $trainer_social = TrainerSocialLink::find($key);
                        $trainer_social->trainer_id = $trainer->id;
                        $trainer_social->social_media = $social;
                        $trainer_social->profile_link = $request->profile_link[$key];
                        $trainer_social->save();
                    } else {
                        // Create
                        $trainer_social = new TrainerSocialLink();
                        $trainer_social->trainer_id = $trainer->id;
                        $trainer_social->social_media = $social;
                        $trainer_social->profile_link = $request->profile_link[$key];
                        $trainer_social->save();
                    }
                }
                return redirect()->route('trainer.index')->with('t-success', 'Trainer Updated successfully.');
            }
        } catch (Exception $e) {
            return redirect()->route('trainer.index')->with('t-error', 'Trainer Updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return JsonResponse
     */

    public function destroy($id)
    {
        try {
            Trainer::findOrFail($id)->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Trainer and related data deleted successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete trainer and related data.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function socialLinkDestroy($id)
    {
        try {
            $socialLink = TrainerSocialLink::findOrFail($id);
            $socialLink->delete();

            return response()->json(['message' => 'Social link deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Social link failed delete.']);
        }

    }

    /**
     * Toggle the trainer's status between active and inactive.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = Trainer::where('id', $id)->first();
        if ($data->status == 'active') {
            // If the current status active, change it to inactive
            $data->status = 'inactive';
            $data->save();


            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        } else {
            // If the current status inactive, change it to active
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
