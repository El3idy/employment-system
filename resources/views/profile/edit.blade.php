<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(auth()->user()->hasRole('employer'))
            {{ __('Account Settings') }}
            @else
            {{ __('Edit Profile') }}
            @endif
        </h2>
    </x-slot>

    <div class="page-wrapper">

        <h1 class="page-title">
            @if(auth()->user()->hasRole('employer'))
            My Account
            @else
            Edit Profile
            @endif
        </h1>
        <p class="page-subtitle">
            @if(auth()->user()->hasRole('employer'))
            Update your account login information and password
            @else
            Update your personal information and CV
            @endif
        </p>

        @if (session('status') === 'profile-updated' || session('status') === 'employee-profile-updated')
        <div id="flash-message" class="alert alert--success">
            <div class="alert-content">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span>Account updated successfully.</span>
            </div>
            <button type="button" onclick="document.getElementById('flash-message').remove()" class="alert-close">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert--warning">
            <ul class="alert-list">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(auth()->user()->hasRole('employer'))
        <form action="{{ route('profile.update') }}" method="POST" class="profile-card">
            @csrf
            @method('PATCH')

            <div class="profile-grid">
                <div class="photo-column">
                    <span class="field-label" style="font-size: 1.125rem;">Basic Info</span>
                    <span class="hint-text" style="display: block; margin-top: 0.5rem;">Update your personal login details.</span>
                </div>

                <div class="fields-column">
                    <div class="two-col">
                        <div>
                            <label class="field-label">Full Name</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" required class="field-input text-gray-900 font-medium bg-white">
                        </div>
                        <div>
                            <label class="field-label">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" readonly class="field-input field-input--disabled cursor-not-allowed"> <span class="hint-text">Email cannot be changed</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">
                    Save Info
                </button>
            </div>
        </form>
        @else
        <form action="{{ route('profile.update-employee') }}" method="POST" enctype="multipart/form-data" class="profile-card">
            @csrf
            @method('PATCH')

            <div class="profile-grid">
                <div class="photo-column">
                    <span class="field-label">Profile Photo</span>

                    <div class="profile-avatar" id="avatar-preview">
                        @if (auth()->user()->employeeProfile?->photo_path)
                        <img src="{{ asset('storage/' . auth()->user()->employeeProfile->photo_path) }}" alt="Profile photo">
                        @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        @endif
                    </div>

                    <label class="choose-photo-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        Choose Photo
                        <input type="file" name="photo" id="photo-input" accept="image/png, image/jpeg" class="hidden-input">
                    </label>
                    <span class="hint-text">JPG, PNG up to 2MB</span>
                </div>

                <div class="fields-column">
                    <div class="two-col">
                        <div>
                            <label class="field-label">Full Name</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" required class="field-input text-gray-900 font-medium bg-white">
                        </div>
                        <div>
                            <label class="field-label">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" readonly class="field-input field-input--disabled cursor-not-allowed"> <span class="hint-text">Email cannot be changed</span>
                        </div>
                    </div>

                    <div class="field-block">
                        <label class="field-label">CV Upload (.pdf)</label>
                        <label class="file-input">
                            <span class="file-input-btn">Choose File</span>
                            <span class="file-input-name" id="cv-filename">
                                @if (auth()->user()->employeeProfile?->cv_path)
                                Current CV uploaded
                                @else
                                No file chosen
                                @endif
                            </span>
                            <input type="file" name="cv" id="cv-input" accept="application/pdf" class="hidden-input">
                        </label>
                        <div class="file-meta-row">
                            <span class="hint-text">PDF up to 5MB</span>
                            @if (auth()->user()->employeeProfile?->cv_path)
                            <a href="{{ asset('storage/' . auth()->user()->employeeProfile->cv_path) }}" target="_blank" class="view-cv-link">View current CV</a>
                            @endif
                        </div>
                    </div>

                    <div class="field-block">
                        <label class="field-label">Bio</label>
                        <div class="textarea-wrap">
                            <textarea name="bio" id="bio-input" maxlength="500" class="field-textarea text-gray-900 font-medium bg-white">{{ old('bio', auth()->user()->employeeProfile->bio ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">
                    Save Profile
                </button>
            </div>
        </form>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="profile-card" style="margin-top: 2rem;">
            @csrf
            @method('PUT')

            <div class="profile-grid">
                <div class="photo-column">
                    <span class="field-label" style="font-size: 1.125rem;">Update Password</span>
                    <span class="hint-text" style="display: block; margin-top: 0.5rem;">Ensure your account is using a long, random password to stay secure.</span>
                </div>

                <div class="fields-column">
                    <div class="field-block">
                        <label class="field-label">Current Password</label>
                        <input type="password" name="current_password" required class="field-input text-gray-900 font-medium bg-white">
                    </div>

                    <div class="field-block">
                        <label class="field-label">New Password</label>
                        <input type="password" name="password" required class="field-input text-gray-900 font-medium bg-white">
                    </div>

                    <div class="field-block">
                        <label class="field-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="field-input text-gray-900 font-medium bg-white">
                    </div>
                </div>
            </div>

            <div class="form-actions" style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem;">
                @if (session('status') === 'password-updated')
                <span class="hint-text" style="color: #10b981; font-weight: 600;">Saved.</span>
                @endif
                <button type="submit" class="btn btn--primary">
                    Save Password
                </button>
            </div>
        </form>

    </div>
</x-app-layout>