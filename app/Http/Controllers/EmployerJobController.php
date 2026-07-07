<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class EmployerJobController extends Controller
{
    public function dashboard()
    {
        $jobs = Job::where('employer_id', auth()->id())
            ->withCount('applications')
            ->latest()
            ->get();

        return view('employer.dashboard', compact('jobs'));
    }

    public function index()
    {
        return $this->dashboard();
    }

    public function create()
    {
        return view('employer.jobs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'status' => 'nullable|in:open,closed',
        ]);

        $data['employer_id'] = auth()->id();
        $data['status'] = $data['status'] ?? 'open';

        Job::create($data);

        return redirect()->route('employer.dashboard')
            ->with('success', 'Job created successfully.');
    }

    public function edit(Job $job)
    {
        $this->authorizeOwner($job);

        return view('employer.jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        $this->authorizeOwner($job);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'status' => 'nullable|in:open,closed',
        ]);

        $data['status'] = $data['status'] ?? 'open';

        $job->update($data);

        return redirect()->route('employer.dashboard')
            ->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job)
    {
        $this->authorizeOwner($job);

        $job->delete();

        return redirect()->route('employer.dashboard')
            ->with('success', 'Job deleted successfully.');
    }

    private function authorizeOwner(Job $job): void
    {
        abort_if($job->employer_id !== auth()->id(), 403);
    }
}