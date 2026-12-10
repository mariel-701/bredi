<x-guest-layout>
    <div class="mb-7 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">New account</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Create your B-READY account</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">
            {{ __('Join the B-READY Disaster Preparedness learning and training platform.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input
                id="name"
                class="mt-1.5 block w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Maria Santos"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input
                id="email"
                class="mt-1.5 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="name@example.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="mt-1.5 block w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Minimum 8 characters"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input
                id="password_confirmation"
                class="mt-1.5 block w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Re-enter your password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role -->
        <div x-data="{ selectedRole: '{{ old('role', '') }}' }">
            <x-input-label for="role" :value="__('Register as')" />

            <select
                id="role"
                name="role"
                x-model="selectedRole"
                class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-sm transition focus:border-emerald-500 focus:ring-emerald-500/20"
                required
            >
                <option value="">Select your role</option>
                <option value="teacher">Teacher</option>
                <option value="trainer">DRR Trainer / Expert</option>
            </select>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />

            <!-- Teacher ID Verification Fields -->
            <div x-show="selectedRole === 'teacher'" x-cloak class="mt-4 rounded-2xl border border-sky-200/80 bg-sky-50/60 p-4 transition-all">
                <div class="mb-4 flex items-center gap-2.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-sky-950">Teacher professional verification</p>
                        <p class="text-xs text-sky-700">Required to validate your school account.</p>
                    </div>
                </div>

                <div>
                    <x-input-label for="id_number" :value="__('PRC License / DepEd Employee ID Number')" />
                    <x-text-input
                        id="id_number"
                        class="mt-1.5 block w-full bg-white"
                        type="text"
                        name="id_number"
                        :value="old('id_number')"
                        placeholder="e.g. 1234567 or DEPED-98765"
                    />
                    <x-input-error :messages="$errors->get('id_number')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="id_document" :value="__('Upload Teacher ID (photo or PDF)')" />
                    <input
                        id="id_document"
                        name="id_document"
                        type="file"
                        accept="image/*,.pdf"
                        class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white p-1 text-sm text-slate-500 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-sky-100 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-sky-800 hover:file:bg-sky-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                    />
                    <p class="mt-1.5 text-xs text-slate-500">Proof that you are a verified school teacher (JPG, PNG, or PDF, max 5MB).</p>
                    <x-input-error :messages="$errors->get('id_document')" class="mt-2" />
                </div>
            </div>

            <!-- DRR Trainer ID Verification Fields -->
            <div x-show="selectedRole === 'trainer'" x-cloak class="mt-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/60 p-4 transition-all">
                <div class="mb-4 flex items-center gap-2.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-emerald-950">DRR Trainer / Expert accreditation</p>
                        <p class="text-xs text-emerald-700">Required to validate your trainer credentials.</p>
                    </div>
                </div>

                <div>
                    <x-input-label for="trainer_id_number" :value="__('DRR Accreditation / Organization ID Number')" />
                    <x-text-input
                        id="trainer_id_number"
                        class="mt-1.5 block w-full bg-white"
                        type="text"
                        name="trainer_id_number"
                        :value="old('trainer_id_number')"
                        placeholder="e.g. NDRRMC-DRR-2026-001"
                    />
                    <x-input-error :messages="$errors->get('trainer_id_number')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="trainer_id_document" :value="__('Upload DRR Trainer ID or Certificate (photo or PDF)')" />
                    <input
                        id="trainer_id_document"
                        name="trainer_id_document"
                        type="file"
                        accept="image/*,.pdf"
                        class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white p-1 text-sm text-slate-500 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-emerald-800 hover:file:bg-emerald-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                    />
                    <p class="mt-1.5 text-xs text-slate-500">Proof of accreditation as a DRR Trainer or Expert (JPG, PNG, or PDF, max 5MB).</p>
                    <x-input-error :messages="$errors->get('trainer_id_document')" class="mt-2" />
                </div>
            </div>
        </div>

        <!-- Register Button -->
        <x-primary-button class="w-full justify-center px-6 py-3">
            {{ __('Create account') }}
        </x-primary-button>

        <p class="text-center text-xs text-slate-500">
            {{ __('Already registered?') }}
            <a href="{{ route('login') }}" class="font-semibold text-emerald-700 transition hover:text-emerald-800">
                {{ __('Sign in') }}
            </a>
        </p>
    </form>

    <!-- Google Sign-in Option at the bottom -->
    <div class="mt-6">
        <div class="relative my-5">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white px-3 font-medium text-slate-400">Or</span>
            </div>
        </div>

        <a href="{{ route('auth.google') }}" class="flex w-full items-center justify-center gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50 focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
            </svg>
            <span>Sign in with Google</span>
        </a>
    </div>
</x-guest-layout>
