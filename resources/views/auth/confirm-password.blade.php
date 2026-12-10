<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Secure area</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Confirm your password</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('This is a protected area of the platform. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autofocus autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center px-6 py-3">
            {{ __('Confirm password') }}
        </x-primary-button>
    </form>
</x-guest-layout>
