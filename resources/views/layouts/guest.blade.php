<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'B-READY') }} — Disaster Preparedness Training</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,1.08fr)_minmax(420px,520px)]">
            <aside class="relative hidden overflow-hidden bg-slate-950 lg:flex lg:flex-col lg:justify-between lg:p-12">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(52,211,153,.18),_transparent_38%),linear-gradient(145deg,_rgba(15,23,42,.2),_rgba(6,78,59,.72))]"></div>
                <div class="relative flex items-center gap-3">
                    <x-application-logo class="h-16 w-auto" />
                    <div class="border-l border-white/15 pl-3">
                        <p class="text-sm font-extrabold text-white">B-READY</p>
                        <p class="text-xs text-slate-300">Disaster Preparedness</p>
                    </div>
                </div>
                <div class="relative max-w-xl">
                    <span class="inline-flex items-center rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-200">Learning • Training • Readiness</span>
                    <h1 class="mt-6 text-5xl font-extrabold leading-[1.08] tracking-tight text-white">Prepare today.<br><span class="text-emerald-300">Protect tomorrow.</span></h1>
                    <p class="mt-5 max-w-md text-base leading-7 text-slate-300">A unified platform for disaster preparedness knowledge, training coordination, and classroom implementation.</p>
                </div>
                <p class="relative text-xs text-slate-400">B-READY Disaster Preparedness Learning and Training Platform</p>
            </aside>

            <main class="relative flex min-h-screen items-center justify-center bg-slate-50 px-4 py-8 sm:px-8">
                <div class="pointer-events-none absolute inset-0 overflow-hidden">
                    <div class="absolute right-[-7rem] top-[-7rem] h-64 w-64 rounded-full bg-emerald-100/50 blur-3xl"></div>
                </div>
                <div class="relative w-full max-w-md">
                    <div class="mb-6 flex justify-center lg:hidden">
                        <a href="/" aria-label="{{ __('B-READY home') }}"><x-application-logo class="h-20 w-auto max-w-[280px]" /></a>
                    </div>
                    <div class="rounded-3xl border border-slate-200/90 bg-white/95 p-6 shadow-[0_20px_60px_-24px_rgba(15,23,42,.28)] backdrop-blur sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
