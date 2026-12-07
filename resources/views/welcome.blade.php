<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>B-READY — Disaster Preparedness</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-800 antialiased">
    <main class="relative min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_20%,rgba(52,211,153,.16),transparent_28%),radial-gradient(circle_at_82%_68%,rgba(56,189,248,.10),transparent_24%),linear-gradient(135deg,#020617,#0f172a_58%,#064e3b)]"></div>
        <div class="absolute inset-0 opacity-[0.05]" style="background-image: linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px); background-size: 44px 44px;"></div>

        <div class="relative mx-auto flex min-h-screen max-w-7xl items-center px-6 py-12 lg:px-10">
            <div class="grid w-full items-center gap-12 lg:grid-cols-[1fr_.72fr]">
                <section>
                    <a href="/" class="inline-flex items-center rounded-2xl bg-white/95 p-3 shadow-2xl shadow-emerald-950/20">
                        <x-application-logo class="h-16 w-auto sm:h-20" />
                    </a>
                    <span class="mt-8 inline-flex rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">
                        Disaster preparedness platform
                    </span>
                    <h1 class="mt-5 max-w-3xl text-5xl font-extrabold leading-[1.02] tracking-tight text-white sm:text-6xl lg:text-7xl">
                        Prepare today.<br><span class="text-emerald-300">Protect tomorrow.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                        Build readiness through structured courses, practical workshops, teacher progress monitoring, and classroom implementation.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-6 py-3.5 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-950/30 transition hover:-translate-y-0.5 hover:bg-emerald-400">Log in</a>
                        <a href="{{ route('account.request.create') }}" class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/15">Request account</a>
                    </div>
                </section>

                <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.07] p-5 backdrop-blur-md">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-300">Train</p>
                        <p class="mt-2 text-lg font-bold text-white">Courses and workshops</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Organize learning materials and prepare participants.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.07] p-5 backdrop-blur-md">
                        <p class="text-xs font-bold uppercase tracking-wider text-sky-300">Monitor</p>
                        <p class="mt-2 text-lg font-bold text-white">Progress and assessments</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Review results and certify teacher completion.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.07] p-5 backdrop-blur-md">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Implement</p>
                        <p class="mt-2 text-lg font-bold text-white">Classroom readiness</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Document classroom drills and practical activities.</p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>