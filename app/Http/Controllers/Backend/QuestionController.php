<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class QuestionController extends Controller
{
    /**
     * Display a listing of questions for the backend.
     *
     * @param  Request  $request
     * @return Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Question::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('add_options', function ($data) {

                    return '<a href="'.route('question.option',
                            ['id' => $data->id]).'" class="btn btn-primary btn-sm">Add Options</a>';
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
                            <a href="javascript:void(0)" onclick="showEditForm('.$data->id.')" type="button" class="btn btn-success text-white" title="Edit">
                            <i class="bx bxs-edit"></i>
                              </a>

                               <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['add_options', 'status', 'action'])
                ->make(true);
        }

        return view('backend.layout.question.index');
    }

    /**
     * Store a new question.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string',
            'id' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ]);
        }

        try {
            $data = Question::updateOrCreate(
                ['id' => $request->id],
                ['question' => $request->question]
            );

            return response()->json([
                'status' => true,
                'message' => 'Question Added Successfully',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Retrieve a question for editing.
     *
     * @param $id
     * @return JsonResponse
     */
    public function edit($id)
    {
        $data = Question::where('id', $id)->first();
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Remove the specified question from storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }

    /**
     * Store the current question ID in the session.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function storeQuestionInSession(Request $request)
    {
        $questionId = $request->input('questionId');
        if ($questionId) {
            $request->session()->put('currentQuestionId', $questionId);

            return response()->json([
                'status' => true,
                'message' => 'Question ID stored in session successfully.',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'No question ID provided.',
        ]);
    }

    /**
     * Toggle the status of the specified question.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = Question::where('id', $id)->first();
        // Check Item Current Status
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
