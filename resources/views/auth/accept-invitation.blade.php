<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">
            Official DRR invitation
        </span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Complete your B-READY account</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('Set your full name and password below to activate your') }} <strong class="font-semibold text-slate-700">{{ ucfirst($user->role) }}</strong> {{ __('account.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('invitation.accept.submit', $token) }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Approved Gmail address')" />
            <input id="email" type="email" value="{{ $user->email }}" readonly
                   class="mt-1.5 block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Full name *')" />
            <x-text-input id="name" class="mt-1.5 block w-full text-sm" type="text" name="name" :value="old('name', $user->name)" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="id_number" :value="__('DepEd / PRC Employee ID Number (optional)')" />
            <x-text-input id="id_number" class="mt-1.5 block w-full text-sm" type="text" name="id_number" :value="old('id_number', $user->id_number)" placeholder="e.g. DEPED-2026-001" />
            <x-input-error :messages="$errors->get('id_number')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Create password *')" />
            <x-text-input id="password" class="mt-1.5 block w-full text-sm" type="password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password *')" />
            <x-text-input id="password_confirmation" class="mt-1.5 block w-full text-sm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center px-6 py-3">
            <span>{{ __('Activate account & enter portal') }}</span>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </x-primary-button>
    </form>
</x-guest-layout>
