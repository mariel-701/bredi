<x-guest-layout>
    <div class="mb-5 text-center">
        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
            OFFICIAL DRR INVITATION LINK
        </span>
        <h1 class="text-xl font-extrabold text-slate-900 mt-2">Complete Your B-READY Account</h1>
        <p class="mt-1 text-xs text-slate-600 leading-relaxed">
            Set your full name and password below to activate your <strong>{{ ucfirst($user->role) }}</strong> account.
        </p>
    </div>

    <form method="POST" action="{{ route('invitation.accept.submit', $token) }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Approved Gmail Address')" />
            <input id="email" type="email" value="{{ $user->email }}" readonly
                   class="block mt-1 w-full text-sm rounded-md border-slate-200 bg-slate-100 text-slate-600 font-semibold cursor-not-allowed" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Full Name *')" />
            <x-text-input id="name" class="block mt-1 w-full text-sm" type="text" name="name" :value="old('name', $user->name)" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="id_number" :value="__('DepEd / PRC Employee ID Number (Optional)')" />
            <x-text-input id="id_number" class="block mt-1 w-full text-sm" type="text" name="id_number" :value="old('id_number', $user->id_number)" placeholder="e.g. DEPED-2026-001" />
            <x-input-error :messages="$errors->get('id_number')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Create Password *')" />
            <x-text-input id="password" class="block mt-1 w-full text-sm" type="password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password *')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full text-sm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                <span>Activate Account &amp; Enter Portal &rarr;</span>
            </button>
        </div>
    </form>
</x-guest-layout>
