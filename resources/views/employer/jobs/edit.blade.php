<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 sm:p-10">
                    <form method="POST" action="{{ route('employer.jobs.update', $job) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="title" class="block text-sm font-bold text-gray-900 mb-2">Job Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $job->title) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 bg-white placeholder-gray-400">
                        </div>

                        <div class="mb-6">
                            <label for="description" class="block text-sm font-bold text-gray-900 mb-2">Description</label>
                            <textarea name="description" id="description" rows="5" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 bg-white placeholder-gray-400">{{ old('description', $job->description) }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label for="location" class="block text-sm font-bold text-gray-900 mb-2">Location</label>
                            <input type="text" name="location" id="location" value="{{ old('location', $job->location) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 bg-white placeholder-gray-400">
                        </div>

                        <div class="mb-8">
                            <label for="salary" class="block text-sm font-bold text-gray-900 mb-2">Salary (EGP)</label>
                            <input type="number" name="salary" id="salary" value="{{ old('salary', $job->salary) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 bg-white placeholder-gray-400">
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('employer.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cancel</a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-900 transition ease-in-out duration-150 shadow-sm">
                                Update Job
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>