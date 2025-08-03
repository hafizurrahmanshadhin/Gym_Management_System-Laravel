<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ConsultationController extends Controller
{
    /**
     * Display a listing of users with their consultations.
     *
     * @param  Request  $request
     * @return Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::whereHas('consultations')->with('consultations')->get(['id', 'first_name', 'last_name']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    return $data->first_name.' '.$data->last_name;
                })
                ->addColumn('consultation_date', function ($user) {
                    return $user->consultations->pluck('consultation_date')->implode('<br>');
                })
                ->rawColumns(['name', 'consultation_date'])
                ->make(true);
        }
        return view('backend.layout.consultation.index');
    }

    /**
     * Store a new consultation date.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function storeDate(Request $request)
    {
        $request->validate([
            'consultation_date' => 'required|date',
        ]);

        try {
            $existingConsultation = Consultation::where('user_id', Auth::id())
                ->whereDate('consultation_date', $request->consultation_date)
                ->exists();

            if ($existingConsultation) {
                return response()->json(['error' => 'You already have a consultation booked for this date.'], 401);
            }

            $consultation = new Consultation();
            $consultation->consultation_date = $request->consultation_date;
            $consultation->user_id = Auth::id();
            $consultation->save();

            return response()->json(['t-success' => 'Date stored successfully'], 200);

        } catch (Exception $e) {

            return response()->json(['t-error' => 'Failed to store date'], 500);
        }
    }
}
