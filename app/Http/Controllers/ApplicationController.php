<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Job $job)
    {
        abort_if($job->employer_id !== auth()->id(), 403);

        $applications = $job->applications()
            ->with('employee.employeeProfile')
            ->latest()
            ->get();

        return view('employer.applications.index', compact('job', 'applications'));
    }

    public function accept(Application $application)
    {
        $this->authorizeEmployer($application);

        $application->update(['status' => 'accepted']);

        return back()->with('success', 'Applicant accepted.');
    }

    public function reject(Application $application)
    {
        $this->authorizeEmployer($application);

        $application->update(['status' => 'rejected']);

        return back()->with('success', 'Applicant rejected.');
    }

    private function authorizeEmployer(Application $application): void
    {
        abort_if($application->job->employer_id !== auth()->id(), 403);
    }

    public function store(Job $job)
    {
        $application = Application::firstOrCreate(
            [
                'job_id' => $job->id,
                'employee_id' => Auth::id(),
            ],
            [
                'status' => 'pending',
            ]
        );

        if (!$application->wasRecentlyCreated) {
            return redirect()->route('employee.applications')
                ->with('success', 'You have already applied for this job.');
        }

        return redirect()->route('employee.applications')
            ->with('success', 'Application submitted successfully.');
    }

    public function myApplications()
    {
        $applications = Application::with('job')
            ->where('employee_id', Auth::id())
            ->latest()
            ->get();

        return view('employee.applications.index', compact('applications'));
    }
}