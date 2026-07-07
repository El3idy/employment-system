<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Jobs') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-sm font-medium">
                {{ session('success') }}
            </div>
            @endif

            <div class="mb-6">
                <a href="{{ route('employer.jobs.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-sm text-white tracking-widest hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-900 transition ease-in-out duration-150 shadow-sm">
                    Add New Job
                </a>
            </div>

            <div class="space-y-6">
                @forelse($jobs ?? [] as $job)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6 sm:p-8">

                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $job->title }}</h3>

                        <p class="text-base text-gray-800 mb-6 leading-relaxed">{{ $job->description }}</p>

                        <div class="text-sm font-semibold text-gray-900 space-y-1.5 mb-8">
                            <p>Location: <span class="font-normal text-gray-700">{{ $job->location }}</span></p>
                            <p>Salary: <span class="font-normal text-gray-700">{{ $job->salary }}</span></p>
                            <p>Status: <span class="font-normal text-gray-700">{{ $job->status ?? 'open' }}</span></p>
                            <p>Applicants: <span class="font-normal text-gray-700">{{ $job->applications->count() ?? 0 }}</span></p>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('employer.jobs.edit', $job) }}" class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 transition ease-in-out duration-150 shadow-sm">
                                Edit
                            </a>

                            <a href="{{ route('employer.jobs.applications', $job) }}" class="inline-flex items-center px-6 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-900 transition ease-in-out duration-150 shadow-sm">
                                View Applicants
                            </a>

                            <form action="{{ route('employer.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-6 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 transition ease-in-out duration-150 shadow-sm">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
                @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-12 text-gray-500 text-center font-medium text-lg">
                        You haven't posted any jobs yet. Click "Add New Job" to get started.
                    </div>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>