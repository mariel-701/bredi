@php
    if (auth()->user()->role === 'admin') {
        $portalLayout = 'layouts.admin';
    } elseif (auth()->user()->role === 'trainer') {
        $portalLayout = 'layouts.trainer';
    } else {
        $portalLayout = 'layouts.teacher';
    }
@endphp

<x-dynamic-component :component="$portalLayout">
    <x-slot name="title">Profile &amp; Change Password</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Account security</p>

            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Profile &amp; Change Password
            </h1>

            <p class="text-slate-500 text-sm mt-1">
                Manage your account details, email address, password credentials, and active login session.
            </p>
        </div>
    </div>

    <!-- Profile Settings -->
    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <!-- Profile Information -->
            <div class="p-6 sm:p-7 bg-white border border-slate-200/80 shadow-sm rounded-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password -->
            <div class="p-6 sm:p-7 bg-white border border-slate-200/80 shadow-sm rounded-2xl">
                @include('profile.partials.update-password-form')
            </div>

        </div>

        <!-- Delete Account -->
        <div class="p-6 sm:p-7 bg-white border border-rose-200/80 shadow-sm rounded-2xl">
            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-dynamic-component>
