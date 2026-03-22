<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationReceived;

class PublicController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'candidate_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'city' => 'required|string',
            'college' => 'required|string',
            'graduation_year' => 'required|digits:4',
            'job_id' => 'required|exists:job_postings,id',
            'resume' => 'required|file|mimes:pdf|max:2048'
        ]);

        // Resume upload
        $resumePath = $request->file('resume')->store('resumes', 'public');

        // Application save
        $application = Application::create([
            'candidate_name' => $request->candidate_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'college' => $request->college,
            'graduation_year' => $request->graduation_year,
            'job_id' => $request->job_id,
            'resume_path' => $resumePath,
            'status' => 'pending'
        ]);

        // Email bhejo candidate ko
        Mail::to($request->email)->send(new ApplicationReceived($application));

        return response()->json([
            'message' => 'Application submitted successfully!'
        ], 201);
    }
}