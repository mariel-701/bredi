<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Workspace</p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-900">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-600">
                    {{ __('You are signed in. Use the navigation above to open your workspace.') }}
                </p>

                @php
                    $workspaceRoute = auth()->user()->role === 'admin'
                        ? 'admin.dashboard'
                        : (auth()->user()->role === 'trainer' ? 'trainer.dashboard' : 'teacher.dashboard');
                @endphp

                <a href="{{ route($workspaceRoute) }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    {{ __('Open my workspace') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
