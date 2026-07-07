<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-200">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-800 text-sm font-medium rounded-md p-3 mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('employer.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="flex gap-6">
                        <div class="w-32 text-center">
                            @if ($profile && $profile->logo_path)
                                <img src="{{ asset('storage/' . $profile->logo_path) }}" alt="Company logo"
                                     class="w-32 h-24 object-cover rounded-md border border-gray-200 mb-2">
                            @endif
                            <label for="logo" class="block text-sm font-bold text-gray-900 mb-1">Logo</label>
                            <input type="file" id="logo" name="logo" accept="image/*" class="mt-1 text-sm text-gray-900">
                            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                        </div>

                        <div class="flex-1 space-y-4">
                            <div>
                                <label for="company_name" class="block text-sm font-bold text-gray-900 mb-1">Company Name</label>
                                <input type="text" id="company_name" name="company_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 font-medium bg-white"
                                    value="{{ old('company_name', $profile->company_name ?? '') }}" required />
                                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                            </div>

                            <div>
                                <label for="about" class="block text-sm font-bold text-gray-900 mb-1">About</label>
                                <textarea id="about" name="about" rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 text-gray-900 font-medium bg-white"
                                >{{ old('about', $profile->about ?? '') }}</textarea>
                                <x-input-error :messages="$errors->get('about')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="inline-flex items-center px-6 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-900 transition ease-in-out duration-150 shadow-sm">
                            Save Profile
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>