<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $job->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-6 bg-white shadow sm:rounded-lg">

                <div class="flex items-start justify-between">

                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">
                            {{ $job->title }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $job->employer->employerProfile->company_name ?? $job->employer->name }}

                            @if($job->location)
                                &middot; {{ $job->location }}
                            @endif
                        </p>

                        @if($job->salary)
                            <p class="text-sm text-gray-500 mt-2">
                                {{ $job->salary }}
                            </p>
                        @endif
                    </div>

                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        {{ $job->status === 'open'
                            ? 'bg-green-100 text-green-800'
                            : 'bg-gray-200 text-gray-700' }}">
                        {{ ucfirst($job->status) }}
                    </span>

                </div>

                <div class="mt-6 text-gray-700 leading-7">
                    {!! nl2br(e($job->description)) !!}
                </div>

                @auth

                    <div class="mt-8 border-t pt-6">

                        @if($hasApplied)

                            <button
                                class="px-5 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed"
                                disabled>
                                ✔ Already Applied
                            </button>

                        @elseif($job->status !== 'open')

                            <button
                                class="px-5 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed"
                                disabled>
                                Job Closed
                            </button>

                        @else

                            <form action="{{ route('applications.store', $job) }}" method="POST">
                                @csrf

                                <button
                                    type="submit"
                                    class="px-6 py-2 rounded-lg text-white font-semibold hover:opacity-90"
                                    style="background:#4A6FA5;">
                                    Apply Now
                                </button>

                            </form>

                        @endif

                    </div>

                @endauth

            </div>

            <a href="{{ route('jobs.index') }}"
               class="text-sm text-gray-600 hover:underline">
                ← Return To All Jobs
            </a>

        </div>
    </div>
</x-app-layout>