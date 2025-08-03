<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WorkoutPlan;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;

class PlanController extends Controller
{
    /**
     * Display a listing of workout plans for a specific user.
     *
     * @param  Request  $request
     * @param  $id
     * @return Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = WorkoutPlan::where('user_id', $id)->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('description', function ($data) {

                    $description = $data->description;

                    $status = '<p>'.$description.' </p>';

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
                              <a href="'.route('plan.edit', ['id' => $data->id]).'" onclick="showEditForm('.$data->id.')" type="button" class="btn btn-success text-white" title="Edit">
                                <i class="bx bxs-edit"></i>
                              </a>

                               <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['status', 'action', 'description'])
                ->make(true);
        }
        return view('backend.layout.workout_plans.index', compact('id'));
    }

    /**
     * Show the form for creating a new workout plan for a specific user.
     *
     * @param $id
     * @return \Illuminate\View\View
     */
    public function create($id)
    {
        return view('backend.layout.workout_plans.create', compact('id'));
    }

    /**
     * Store multiple workout plans for a specific user.
     *
     * @param  Request  $request
     * @param $id
     * @return RedirectResponse
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'descriptions.*' => 'nullable|string',
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:2048',
        ]);

        foreach ($request->descriptions as $key => $description) {
            $workoutPlan = new WorkoutPlan();
            $workoutPlan->description = $description;
            $workoutPlan->user_id = $id;

            if ($request->hasFile('files.'.$key)) {
                $file = $request->file('files.'.$key);
                $fileName = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads/workout_plans'), $fileName);
                $workoutPlan->file = 'uploads/workout_plans/'.$fileName;
            }

            $workoutPlan->save();
        }

        return redirect()->route('user.plan', ['id' => $workoutPlan->user_id])->with('success',
            'Workout plans created successfully!');
    }

    /**
     * Show the form for editing a specific workout plan.
     *
     * @param $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $workoutPlan = WorkoutPlan::findOrFail($id);
        return view('backend.layout.workout_plans.edit', compact('workoutPlan', 'id'));
    }

    /**
     * Update a specific workout plan.
     *
     * @param  Request  $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:2048',
        ]);

        $workoutPlan = WorkoutPlan::findOrFail($id);
        $workoutPlan->description = $request->description;

        if ($request->hasFile('file')) {
            if ($workoutPlan->file) {
                File::delete(public_path($workoutPlan->file));
            }

            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/workout_plans'), $fileName);
            $workoutPlan->file = 'uploads/workout_plans/'.$fileName;
        }

        $workoutPlan->save();

        return redirect()->route('user.plan', ['id' => $workoutPlan->user_id])->with('success',
            'Workout plan updated successfully!');
    }

    /**
     * Remove a workout plan from storage.
     *
     * @param  Request  $request
     * @param $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $plan = WorkoutPlan::findOrFail($id);
        $plan->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }

    /**
     * Toggle the status (active/inactive) of a specific workout plan.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = WorkoutPlan::where('id', $id)->first();
        if ($data->status == "active") {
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
