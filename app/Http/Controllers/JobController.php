<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $location = $request->query('location');
        $jobType = $request->query('job_type');
        $minSalary = $request->query('min_salary');

        $jobs = Job::with('employer.employerProfile')
            ->where('status', 'open')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($location, function ($query, $location) {
                $query->where('location', 'like', "%{$location}%");
            })
            ->when($jobType, function ($query, $jobType) {
                $query->where('job_type', $jobType);
            })
            ->when($minSalary, function ($query, $minSalary) {
                $query->where(function ($q) use ($minSalary) {
                    $q->where('salary_max', '>=', $minSalary)
                        ->orWhere(function ($q2) use ($minSalary) {
                            $q2->whereNull('salary_max')->where('salary_min', '>=', $minSalary);
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $appliedJobIds = [];
        if (auth()->user()->hasRole('employee')) {
            $appliedJobIds = Auth::user()->applications()->pluck('job_id')->toArray();
        }

        return view('jobs.index', compact('jobs', 'search', 'location', 'jobType', 'minSalary', 'appliedJobIds'));
    }

    public function show(Job $job)
    {
        $job->load('employer.employerProfile');

        $hasApplied = auth()->user()->hasRole('employee')
            && $job->applications()->where('employee_id', auth()->id())->exists();

        $relatedJobs = Job::with('employer.employerProfile')
            ->where('status', 'open')
            ->where('id', '!=', $job->id)
            ->latest()
            ->take(3)
            ->get();

        return view('jobs.show', compact('job', 'hasApplied', 'relatedJobs'));
    }
}