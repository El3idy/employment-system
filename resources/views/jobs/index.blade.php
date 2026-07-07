<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Jobs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @forelse ($jobs as $job)
                <div class="p-6 bg-white shadow sm:rounded-lg flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            <a href="{{ route('jobs.show', $job) }}" class="hover:underline">
                                {{ $job->title }}
                            </a>
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ $job->employer->employerProfile->company_name ?? $job->employer->name }}
                            @if ($job->location)
                                &middot; {{ $job->location }}
                            @endif
                        </p>

                        @if ($job->salary)
                            <p class="text-sm text-gray-500 mt-1">{{ $job->salary }}</p>
                        @endif

                        <p class="text-gray-700 mt-3">
                            {{ Str::limit($job->description, 150) }}
                        </p>
                    </div>

                    <a href="{{ route('jobs.show', $job) }}"
                       class="ml-4 shrink-0 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('View Details') }}
                    </a>
                </div>
            @empty
                <div class="p-6 bg-white shadow sm:rounded-lg text-gray-600">
                    {{ __('No jobs available at the moment.') }}
                </div>
            @endforelse

            <div>
                {{ $jobs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>