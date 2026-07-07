<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Applications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-gray-900">
                <div class="p-6 sm:p-10 border-b border-gray-200">
                    <h3 class="text-2xl font-serif font-bold text-gray-900 mb-6">Application History</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider border-b-2 border-gray-200">
                                    <th class="py-4 px-6 font-semibold">Job Title</th>
                                    <th class="py-4 px-6 font-semibold">Location</th>
                                    <th class="py-4 px-6 font-semibold">Salary</th>
                                    <th class="py-4 px-6 font-semibold">Applied On</th>
                                    <th class="py-4 px-6 font-semibold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($applications as $application)
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="py-4 px-6 text-gray-900 font-bold">{{ $application->job->title }}</td>
                                        <td class="py-4 px-6 text-gray-600 font-medium">{{ $application->job->location ?? '-' }}</td>
                                        <td class="py-4 px-6 text-gray-600 font-medium">{{ $application->job->salary ? number_format($application->job->salary) . ' EGP' : '-' }}</td>
                                        <td class="py-4 px-6 text-gray-500">{{ $application->created_at->format('M d, Y') }}</td>
                                        <td class="py-4 px-6 text-center">
                                            @if($application->status == 'pending')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">Pending</span>
                                            @elseif($application->status == 'accepted')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">Accepted</span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">Rejected</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-gray-500 font-medium bg-gray-50 rounded-b-lg">
                                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                            </svg>
                                            You haven't applied for any jobs yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>