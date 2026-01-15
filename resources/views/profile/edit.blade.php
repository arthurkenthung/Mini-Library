<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-base text-purple-300 tracking-wide">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-slate-900 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Update Profile --}}
            <div class="p-4 sm:p-6 bg-indigo-950
                        border border-purple-700/30
                        rounded-lg shadow-lg shadow-purple-900/10">
                <div class="max-w-xl text-gray-200">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="p-4 sm:p-6 bg-indigo-950
                        border border-purple-700/30
                        rounded-lg shadow-lg shadow-purple-900/10">
                <div class="max-w-xl text-gray-200">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="p-4 sm:p-6 bg-indigo-950
                        border border-red-700/30
                        rounded-lg shadow-lg shadow-red-900/10">
                <div class="max-w-xl text-gray-200">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
