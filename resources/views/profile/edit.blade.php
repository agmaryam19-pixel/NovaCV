<x-app-layout>
    <style>
        .profile-page {
            max-width: 980px;
            margin: 0 auto;
        }

        .profile-intro {
            text-align: center;
            margin-bottom: 1rem;
        }

        .profile-intro h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .profile-intro p {
            color: #64748b;
            margin-bottom: 0;
        }

        .profile-card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            background: #ffffff;
        }
    </style>

    <div class="py-8">
        <div class="profile-page px-2 px-md-0">
            <div class="profile-intro">
                <h1>{{ __('messages.profile_menu') }}</h1>
                <p>{{ __('messages.profile_information_help') }}</p>
            </div>

            <div class="p-4 sm:p-8 profile-card mb-4">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 profile-card mb-4">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 profile-card">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
