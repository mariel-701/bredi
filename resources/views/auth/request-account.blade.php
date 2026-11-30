<x-guest-layout>
    <div class="mb-5 text-center">
        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
            DRR ACCOUNT REQUEST
        </span>
        <h1 class="text-xl font-extrabold text-slate-900 mt-2">Request a B-READY Account</h1>
        <p class="mt-1 text-xs text-slate-600 leading-relaxed">
            Submit your Gmail address to request access from the DRR Administrator. Once approved, DRR will send your unique registration link to your Gmail.
        </p>
    </div>

    @if (session('request_submitted'))
        @php $req = session('request_submitted'); @endphp
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-3">
            <div class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-xs leading-relaxed">
                    <p class="font-bold text-sm text-emerald-950">Account Request Recorded!</p>
                    <p class="mt-1">
                        Your request for <strong>{{ $req['email'] }}</strong> ({{ $req['role'] }}) has been sent to the DRR Super Admin Dashboard.
                    </p>
                </div>
            </div>

            <div class="pt-2 border-t border-emerald-200/80 flex flex-col gap-2">
                <p class="text-[11px] text-emerald-800 font-medium">
                    Want to notify the DRR Admin directly via your Gmail inbox right now? Click below:
                </p>
                <a href="{{ $req['gmail_url'] }}" target="_blank"
                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Send Request Email via Gmail ({{ $req['admin_email'] }})</span>
                </a>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('account.request.store') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full Name *')" />
            <x-text-input id="name" class="block mt-1 w-full text-sm" type="text" name="name" :value="old('name')" required autofocus placeholder="e.g. Maria Santos" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Your Gmail Address *')" />
            <x-text-input id="email" class="block mt-1 w-full text-sm" type="email" name="email" :value="old('email')" required placeholder="e.g. teacher@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="role" :value="__('Account Type *')" />
            <select id="role" name="role" class="block mt-1 w-full text-sm border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-xs">
                <option value="teacher" @selected(old('role', 'teacher') === 'teacher')>Teacher (Educator)</option>
                <option value="trainer" @selected(old('role') === 'trainer')>DRR Trainer / Facilitator</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="id_number" :value="__('School Name or DepEd / PRC ID Number (Optional)')" />
            <x-text-input id="id_number" class="block mt-1 w-full text-sm" type="text" name="id_number" :value="old('id_number')" placeholder="e.g. Quezon High School / DEPED-10293" />
            <x-input-error :messages="$errors->get('id_number')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between pt-3">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 underline">
                &larr; Back to Log in
            </a>

            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 focus:bg-emerald-700">
                {{ __('Submit Account Request') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
