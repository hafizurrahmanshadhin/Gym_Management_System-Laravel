<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Option;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class OptionController extends Controller
{
    /**
     * Display a listing of the options.
     *
     * @param  Request  $request
     * @param  $id
     * @return Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Option::where('question_id', $id)->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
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
                              <a href="'.route('option.edit', ['id' => $data->id]).'" onclick="showEditForm('.$data->id.')" type="button" class="btn btn-success text-white" title="Edit">
                                <i class="bx bxs-edit"></i>
                              </a>

                               <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.layout.question.options_index', compact('id'));
    }

    /**
     * Show the form for creating a new option.
     *
     * @param  $id
     * @return \Illuminate\View\View|Factory
     */
    public function create($id)
    {
        return view('backend.layout.question.create', compact('id'));
    }

    /**
     * Store a newly created option in storage.
     *
     * @param  Request  $request
     * @param  $id
     * @return RedirectResponse
     */
    public function store(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'options.*' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            foreach ($request->options as $key => $option) {
                $newOption = new Option();
                $newOption->option = $option;
                $newOption->question_id = $id;
                $newOption->save();
            }

            return redirect()->route('question.option', ['id' => $newOption->question_id])->with('t-success',
                'Options created successfully.');
        } catch (Exception $e) {
            return redirect()->route('question.option', ['id' => $newOption->question_id])->with('t-error',
                'Options failed to create.');
        }
    }

    /**
     * Show the form for editing the specified option.
     *
     * @param   $id
     * @return \Illuminate\View\View|Factory
     */
    public function edit($id)
    {
        $workoutPlan = Option::findOrFail($id);
        return view('backend.layout.question.edit', compact('workoutPlan', 'id'));
    }

    /**
     * Update the specified option in storage.
     *
     * @param  Request  $request
     * @param  $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'option' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $option = Option::findOrFail($id);
            $option->option = $request->option;

            $option->save();
            return redirect()->route('question.option', ['id' => $option->question_id])->with('success',
                'Option updated successfully.');
        } catch (Exception $e) {
            return redirect()->route('question.option', ['id' => $option->question_id])->with('success',
                'Option failed to update.');
        }
    }

    /**
     * Remove the specified option from storage.
     *
     * @param  Request  $request
     * @param  $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $plan = Option::findOrFail($id);
        $plan->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }

    /**
     * Toggle the status of the specified option.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = Option::where('id', $id)->first();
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
