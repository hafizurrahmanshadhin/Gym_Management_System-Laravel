<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Subscribe;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class SubscribesController extends Controller
{
    /**
     * Display a listing of all subscribes.
     *
     * @param  Request  $request
     * @return JsonResponse|View
     * @throws Exception
     */

    public function index(Request $request)
    {
        // return Subscribe::all();
        if ($request->ajax()) {
            $data = Subscribe::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('email', function ($data) {
                    $email = $data->email;

                    $status = $email;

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

                               <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.layout.subscribes.index');
    }

    /**
     * Remove a subscribe from storage.
     *
     * @param  Request  $request
     * @param $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $subscribe = Subscribe::findOrFail($id);
        $subscribe->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }

    /**
     * Toggle the status (active/inactive) of a specific subscribe.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = Subscribe::where('id', $id)->first();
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
