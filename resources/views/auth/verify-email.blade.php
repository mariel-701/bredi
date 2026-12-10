<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Email verification</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Verify your email address</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('Thanks for signing up! Before getting started, please verify your email address by clicking the link we just emailed to you.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-5" :status="__('A new verification link has been sent to the email address you provided during registration.')" />
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full justify-center px-6 py-3">
                {{ __('Resend verification email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-secondary-button class="w-full justify-center px-6 py-3" type="submit">
                {{ __('Sign out') }}
            </x-secondary-button>
        </form>
    </div>

    <p class="mt-5 border-t border-slate-200 pt-5 text-center text-xs leading-5 text-slate-500">
        {{ __("Didn't receive the email? Check your spam folder before requesting a new link.") }}
    </p>
</x-guest-layout>
