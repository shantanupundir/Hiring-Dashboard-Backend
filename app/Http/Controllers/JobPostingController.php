<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index()
    {
        return response()->json(JobPosting::where('is_active', true)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $job = JobPosting::create($request->only('title', 'description', 'is_active'));
        return response()->json($job, 201);
    }

    public function update(Request $request, $id)
    {
        $job = JobPosting::findOrFail($id);
        $job->update($request->only('title', 'description', 'is_active'));
        return response()->json($job);
    }

    public function destroy($id)
    {
        JobPosting::findOrFail($id)->delete();
        return response()->json(['message' => 'Job deleted']);
    }
}