<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class WorkoutPlanController extends Controller
{
    /**
     * Display a listing of users for workout plan management.
     *
     * @param  Request  $request
     * @return JsonResponse|View
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', '!=', 'admin')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('plans', function ($data) {

                    return '<a href="'.route('user.plan',
                            ['id' => $data->id]).'" class="btn btn-primary btn-sm">(Plans) All</a>';
                })
                ->addColumn('name', function ($data) {
                    return $data->first_name.' '.$data->last_name;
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
                ->rawColumns(['plans', 'name', 'status'])
                ->make(true);
        }
        return view('backend.layout.workout_plans.user_list');
    }

    /**
     * Update the users status (active/inactive) for workout plans.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = User::where('id', $id)->first();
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
