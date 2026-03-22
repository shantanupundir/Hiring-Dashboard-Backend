<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationRejected;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('job');

        if ($request->job_id) {
            $query->where('job_id', $request->job_id);
        }
        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->college) {
            $query->where('college', 'like', '%' . $request->college . '%');
        }
        if ($request->graduation_year) {
            $query->where('graduation_year', $request->graduation_year);
        }

        return response()->json($query->latest()->paginate(10));
    }

    public function show($id)
    {
        $application = Application::with('job')->findOrFail($id);
        return response()->json($application);
    }

    public function approve(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $application->update([
            'status' => 'approved',
            'actioned_at' => now(),
            'actioned_by' => $request->user()->id
        ]);

        Mail::to($application->email)->send(new ApplicationApproved($application));

        return response()->json(['message' => 'Application approved!']);
    }

    public function reject(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $application->update([
            'status' => 'rejected',
            'actioned_at' => now(),
            'actioned_by' => $request->user()->id
        ]);

        Mail::to($application->email)->send(new ApplicationRejected($application));

        return response()->json(['message' => 'Application rejected!']);
    }
}