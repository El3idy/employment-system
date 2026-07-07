<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;

class EmployerApplicationController extends Controller
{
    public function index(Job $job)
    {
        if ($job->employer_id !== auth()->id()) {
            abort(403);
        }

        $applications = $job->applications()->with('user.employeeProfile')->get();

        return view('employer.applications.index', compact('job', 'applications'));
    }

    public function update(Request $request, Application $application)
    {
        if ($application->job->employer_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected'
        ]);

        $application->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Application status updated successfully.');
    }
}