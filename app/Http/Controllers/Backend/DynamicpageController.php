<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\DynamicPage;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class DynamicpageController extends Controller
{
    /**
     * Display a listing of the dynamic pages.
     *
     * @param  Request  $request
     * @return JsonResponse|View
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DynamicPage::latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('page_title', function ($data) {
                    $page_title = $data->page_title;
                    $status = '<p>'.$page_title.' </p>';
                    return $status;
                })
                ->addColumn('page_content', function ($data) {
                    $page_content = $data->page_content;
                    $status = '<p>'.$page_content.' </p>';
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
                              <a href="'.route('dynamic_page.edit', ['id' => $data->id]).'" type="button" class="btn btn-success text-white" title="Edit">
                                <i class="bx bxs-edit"></i>
                              </a>

                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="btn btn-danger text-white" title="Delete">
                                <i class="bx bxs-trash"></i>
                              </a>

                            </div>';
                })
                ->rawColumns(['page_title', 'page_content', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layout.dynamic_page.index');
    }


    public function dynamicPageCreate()
    {
        if (User::find(auth()->user()->id)->hasPermissionTo('dynamic_page')) {
            return view('backend.layout.dynamic_page.create');
        }
    }

    /**
     * Store a newly created a dynamic page in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function dynamicPageStore(Request $request)
    {
        try {
            if (User::find(auth()->user()->id)->hasPermissionTo('dynamic_page')) {
                $validator = Validator::make($request->all(), [
                    'page_title' => 'required|string|max:100',
                    'page_content' => 'required|string',
                ]);

                // If validation fails, redirect back with errors and input data

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $data = new DynamicPage();
                $data->page_title = $request->page_title;
                $data->page_slug = Str::slug($request->page_title);
                $data->page_content = $request->page_content;
                $data->save();
            }
            return redirect()->route('dynamic_page')->with('t-success', 'Dynamic Page created successfully.');
        } catch (Exception $e) {
            return redirect()->route('dynamic_page')->with('t-success', 'Dynamic Page failed created.');
        }
    }

    /**
     * Show the form for editing the specified dynamic page.
     *
     * @param  $id
     * @return Application|Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|View|void
     */
    public function dynamicPageEdit($id)
    {
        if (User::find(auth()->user()->id)->hasPermissionTo('dynamic_page')) {
            $data = DynamicPage::find($id);
            return view('backend.layout.dynamic_page.update', compact('data'));
        }
    }

    /**
     * Update the specified dynamic page in storage.
     *
     * @param  Request  $request
     * @param  $id
     * @return RedirectResponse|void
     */

    public function dynamicPageUpdate(Request $request, $id)
    {
        try {
            if (User::find(auth()->user()->id)->hasPermissionTo('dynamic_page')) {
                $validator = Validator::make($request->all(), [
                    'page_title' => 'required|string|max:100',
                    'page_content' => 'required|string',
                ]);

                // If validation fails, redirect back with errors and input data
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $data = DynamicPage::findOrFail($id);
                $data->page_title = $request->page_title;
                $data->page_slug = Str::slug($request->page_title);
                $data->page_content = $request->page_content;
                $data->update();

                return redirect()->route('dynamic_page')->with('t-success', 'Dynamic Page Updated Successfully.');
            }
        } catch (Exception $e) {
            return redirect()->route('dynamic_page')->with('t-success', 'Dynamic Page failed to update');
        }
    }

    /**
     * Remove the specified dynamic page from storage.
     *
     * @param  $id
     * @return JsonResponse
     */
    public function dynamicPageDelete($id)
    {
        $page = DynamicPage::find($id);
        if (!$page) {
            return response()->json(['t-success' => false, 'message' => 'Page not found.']);
        }
        $page->delete();
        return response()->json(['t-success' => true, 'message' => 'Deleted successfully.']);
    }

    /**
     * Toggle the status of the specified dynamic page.
     *
     * @param $id
     * @return JsonResponse
     */
    public function status($id)
    {
        $data = DynamicPage::where('id', $id)->first();
        if ($data->status == 'active') {
            // If the current status is active, change it to inactive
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

            // Return JSON response indicating success with a message and updated data.
            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        }
    }
}
