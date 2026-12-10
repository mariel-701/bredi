<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Account recovery</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Forgot your password?</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('Enter the email address linked to your B-READY account and we will send you a secure password reset link.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center px-6 py-3">
            {{ __('Email password reset link') }}
        </x-primary-button>

        <div class="border-t border-slate-200 pt-5 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 transition hover:text-slate-900">Back to sign in</a>
        </div>
    </form>
</x-guest-layout>
