<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">Teacher Dashboard Overview</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Teacher</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    Access your registered Disaster Risk Reduction workshops, complete sequential modules, and track classroom implementations.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('teacher.workshops.index') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    Browse workshops
                </a>
                <a href="{{ route('teacher.reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    My reports
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Enrolled Workshops -->
            <a href="{{ route('teacher.workshops.my') }}" class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Enrolled Workshops</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalEnrolled ?? 0 }}</div>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">Registered courses</span>
                    <span class="font-semibold text-slate-500 transition group-hover:text-emerald-700">View &rarr;</span>
                </div>
            </a>

            <!-- Completed Modules -->
            <a href="{{ route('teacher.workshops.my') }}" class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Modules Completed</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $completedModulesCount ?? 0 }}</div>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-600 transition group-hover:bg-sky-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-md bg-sky-50 px-2 py-0.5 font-semibold text-sky-700">Finished units</span>
                    <span class="font-semibold text-slate-500 transition group-hover:text-sky-700">Continue &rarr;</span>
                </div>
            </a>

            <!-- Certifications -->
            <a href="{{ route('teacher.reports.index') }}" class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-amber-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Certifications</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalCertifications ?? 0 }}</div>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 transition group-hover:bg-amber-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">Earned credentials</span>
                    <span class="font-semibold text-slate-500 transition group-hover:text-amber-700">View &rarr;</span>
                </div>
            </a>

            <!-- Classroom Impact -->
            <a href="{{ route('teacher.implementations.index') }}" class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-purple-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Students Reached</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($totalStudentsReached ?? 0) }}</div>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-purple-100 bg-purple-50 text-purple-600 transition group-hover:bg-purple-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-md bg-purple-50 px-2 py-0.5 font-semibold text-purple-700">{{ $overallClassAverage ?? 0 }}% class average</span>
                    <span class="font-semibold text-slate-500 transition group-hover:text-purple-700">View &rarr;</span>
                </div>
            </a>
        </div>

        <!-- Section: Active Workshops Progress -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Your Active Workshops</h2>
                    <p class="text-xs text-slate-500">Pick up where you left off in your disaster preparedness training.</p>
                </div>
                <a href="{{ route('teacher.workshops.my') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                    View all my workshops &rarr;
                </a>
            </div>

            @if ($activeWorkshops->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
                    <h3 class="text-base font-bold text-slate-900">No active workshops yet</h3>
                    <p class="mt-1 text-xs text-slate-500 max-w-md mx-auto">
                        Explore available published disaster preparedness workshops and modules to start your training.
                    </p>
                    <a href="{{ route('teacher.workshops.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700 shadow-sm transition">
                        Browse Workshops
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($activeWorkshops as $item)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between hover:border-emerald-200 transition-all">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <span class="inline-block text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/70 rounded-md px-2.5 py-0.5">
                                            {{ $item->workshop->title }}
                                        </span>
                                        <h3 class="mt-2.5 text-base font-bold text-slate-900 line-clamp-1">
                                            {{ $item->workshop->course->title ?? $item->workshop->title }}
                                        </h3>
                                    </div>
                                    @if ($item->has_certificate)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 shrink-0">
                                            Certified
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800 shrink-0">
                                            In Progress
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-xs text-slate-500 line-clamp-2">
                                    {{ $item->workshop->description ?? 'Learn comprehensive disaster risk reduction principles and student classroom activities.' }}
                                </p>

                                <!-- Visual Progress Bar -->
                                <div class="mt-4">
                                    <div class="flex justify-between text-xs font-medium text-slate-600 mb-1.5">
                                        <span>Course Progress</span>
                                        <span class="font-bold text-slate-800">{{ $item->progress_percentage }}% ({{ $item->completed_modules }}/{{ $item->total_modules }} modules)</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-600 rounded-full transition-all duration-500" style="width: {{ $item->progress_percentage }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action button -->
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div class="text-xs text-slate-500">
                                    Trainer: <span class="font-semibold text-slate-700">{{ $item->workshop->trainer->name ?? 'DRR Expert' }}</span>
                                </div>

                                @if ($item->next_module)
                                    <a href="{{ route('teacher.learning.module', [$item->workshop, $item->next_module]) }}"
                                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl transition-colors shadow-sm">
                                        Continue Module {{ $item->next_module_sequence }}
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @else
                                    <a href="{{ route('teacher.workshops.show', $item->workshop) }}"
                                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-4 py-2 rounded-xl transition-colors border border-emerald-200">
                                        View Workshop
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Available Workshops Discovery Section -->
        @if ($availableWorkshops->isNotEmpty())
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Available Workshops to Register For</h2>
                        <p class="text-xs text-slate-500">Expand your disaster preparedness accreditation.</p>
                    </div>
                    <a href="{{ route('teacher.workshops.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                        Browse all &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($availableWorkshops as $av)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between hover:border-emerald-200 transition">
                            <div>
                                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 rounded-md inline-block">
                                    {{ $av->title }}
                                </span>
                                <h3 class="mt-2.5 text-sm font-bold text-slate-900 line-clamp-1">{{ $av->course->title ?? $av->title }}</h3>
                                <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $av->course->description ?? $av->description }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[11px] text-slate-500">
                                    Starts {{ $av->start_date ? $av->start_date->format('M d') : 'Flexible' }}
                                </span>
                                <form method="POST" action="{{ route('teacher.workshops.register', $av) }}">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors">
                                        Enroll Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-dynamic-component>
