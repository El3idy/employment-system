<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Applicants for: {{ $job->title }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 text-sm font-medium rounded-md p-4 mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <a href="{{ route('employer.dashboard') }}" class="text-sm font-bold text-gray-600 hover:text-gray-900 transition">&larr; Back to Dashboard</a>
            </div>

            <div class="space-y-6">
                @forelse($applications as $application)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-6">
                            
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900">{{ $application->employee->name }}</h3>
                                <p class="text-sm font-medium text-gray-700 mt-1">{{ $application->employee->email }}</p>
                                
                                <div class="mt-4">
                                    <p class="text-sm font-bold text-gray-900">Bio</p>
                                    <p class="text-sm font-medium text-gray-800 mt-1">{{ $application->employee->employeeProfile->bio ?? 'No bio provided.' }}</p>
                                </div>
                                
                                <div class="mt-4 flex items-center gap-2">
                                    <p class="text-sm font-bold text-gray-900">Status:</p>
                                    <span class="font-bold uppercase px-3 py-1 rounded text-xs {{ $application->status === 'accepted' ? 'bg-green-100 text-green-800' : ($application->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ $application->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-4 items-start sm:items-end min-w-[150px]">
                                @if($application->employee->employeeProfile && $application->employee->employeeProfile->cv_path)
                                    <a href="{{ Storage::url($application->employee->employeeProfile->cv_path) }}" target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-800 underline">
                                        View CV (.pdf)
                                    </a>
                                @endif

                                @if($application->status === 'pending')
                                    <div class="flex gap-2 w-full sm:w-auto">
                                        <form action="{{ route('employer.applications.accept', $application) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition shadow-sm">
                                                Accept
                                            </button>
                                        </form>

                                        <form action="{{ route('employer.applications.reject', $application) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition shadow-sm">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-12 text-gray-900 text-center font-bold text-lg">
                            No applications received yet.
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>