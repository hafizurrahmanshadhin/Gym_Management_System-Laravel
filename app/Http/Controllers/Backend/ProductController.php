<?php

namespace App\Http\Controllers\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\TrainnerNutrition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ProductController extends Controller {
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = TrainnerNutrition::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    // Assuming $data contains the testimonial description

                    $status = $data->title;

                    return $status;
                })
                ->addColumn('description', function ($data) {
                    // Assuming $data contains the testimonial description

                    $nutritionDescription = $data->description;

                    $status = '<p>'.$nutritionDescription.' </p>';

                    return $status;
                })
                ->addColumn('link', function ($data) {
                    // Assuming $data contains the testimonial description

                    $status = $data->link;

                    return $status;
                })
                ->addColumn('product_image', function ($data) {
                    $url = !empty($data->product_image) ? asset($data->product_image) : asset('backend/img/no-image.jpg');
                    return '<img src="'.$url.'" alt="image" width="50px" height="50px">';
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
                    <a href="'.route('product.edit', ['id' => $data->id]).'" type="button" class="btn btn-success text-white" title="Edit">
                        <i class="bx bxs-edit"></i>

                      </a>

                    <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                      <i class="bx bxs-trash"></i>
                    </a>

                    </div>';
                })
                ->rawColumns(['title', 'description', 'link', 'product_image', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layout.product.index');
    }

    public function create() {
        return view('backend.layout.product.create');
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'link' => 'required|url',
            'product_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:4048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Trainer Nutrition
            $trainer_nutrition = new TrainnerNutrition();
            $trainer_nutrition->title = $request->title;
            $trainer_nutrition->description = $request->description;
            $trainer_nutrition->link = $request->link;

            $randomString = Str::random(20);
            $Image = Helper::fileUpload($request->file('product_image'), 'trainer_nutrition',
                $request->product_image.'_'.$randomString);

            $trainer_nutrition->product_image = $Image;
            $trainer_nutrition->save();
            return redirect()->route('product.index')->with('t-success', 'Product created successfully.');
        } catch (Exception $e) {
            return redirect()->route('product.index')->with('t-error', 'Product failed to create');
        }
    }

    public function edit($id) {
        $trainer_nutrition = TrainnerNutrition::findOrFail($id);
        return view('backend.layout.product.edit', compact('trainer_nutrition'));
    }

    public function update(Request $request, $id) {

        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'description' => 'nullable',
            'link' => 'nullable|url',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Trainer Nutrition Method
            $trainer_nutrition = TrainnerNutrition::find($id);
            $trainer_nutrition->title = $request->title;
            $trainer_nutrition->description = $request->description;
            $trainer_nutrition->link = $request->link;

            if ($request->product_image) {

                // Remove old image
                if (File::exists($trainer_nutrition->product_image)) {
                    File::delete($trainer_nutrition->product_image);
                }
                // random string generator
                $randomString = Str::random(20);

                $Image = Helper::fileUpload($request->file('product_image'), 'trainer_nutrition',
                    $request->product_image.'_'.$randomString);

                $trainer_nutrition->product_image = $Image;
            }

            $trainer_nutrition->save();

            return redirect()->route('product.index')->with('t-success', 'Product updated successfully.');
        } catch (Exception $e) {
            return redirect()->route('product.index')->with('t-error', 'Product failed to update.');
        }
    }

    public function destroy($id)
    {

        try {
            // Delete related TrainerNutrition records
            TrainnerNutrition::findOrFail($id)->delete();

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

    public function status($id)
    {
        $data = TrainnerNutrition::where('id', $id)->first();
        // Check Item Current Status
        if ($data->status == 'active') {
            // If the current status is active, change it to inactive
            $data->status = 'inactive';
            $data->save();

            // Return JSON response indicating success with message and updated data
            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        } else {
            // If the current status is inactive, change it to active
            $data->status = 'active';
            $data->save();

            // Return JSON response indicating success with message and updated data
            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        }
    }
}
