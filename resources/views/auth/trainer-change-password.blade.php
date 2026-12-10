<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            {{ auth()->user()?->role === 'trainer' ? 'DRR Trainer' : (auth()->user()?->role === 'admin' ? 'Super Admin' : 'Teacher') }} Account
        </span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Set your new password</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('Your account was provisioned by an administrator. Please set a new permanent password before continuing to your dashboard.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="current_password" :value="__('Temporary password')" />
            <x-text-input id="current_password" name="current_password" type="password" class="mt-1.5 block w-full"
                required autofocus autocomplete="current-password" placeholder="Enter temporary password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('New password')" />
            <x-text-input id="password" name="password" type="password" class="mt-1.5 block w-full"
                required autocomplete="new-password" placeholder="Minimum 8 characters" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm new password')" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full"
                required autocomplete="new-password" placeholder="Re-type new password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center px-6 py-3">
            {{ __('Save new password & continue') }}
        </x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-5 border-t border-slate-200 pt-5 text-center">
        @csrf
        <button type="submit" class="text-xs font-semibold text-slate-500 transition hover:text-slate-800">
            {{ __('Sign out and do this later') }}
        </button>
    </form>
</x-guest-layout>
