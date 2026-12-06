<x-layouts.trainer>
    <x-slot name="title">Trainer Dashboard</x-slot>

    <div class="bg-white border-b border-slate-200/80">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-5 px-4 py-7 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Trainer workspace</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Training overview</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    Create courses, run workshops, and review teacher progress from one place.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('trainer.courses.create') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    Create course
                </a>
                <a href="{{ route('trainer.workshops.create') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    Schedule workshop
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-6 w-full max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Courses Stat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-200 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Courses</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $courseCount ?? 0 }}</div>
                    </div>
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                        {{ $publishedCount ?? 0 }} Published
                    </span>
                    <span class="text-slate-400 font-medium">{{ $draftCount ?? 0 }} Drafts</span>
                </div>
            </div>

            <!-- Workshops Stat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-blue-200 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Workshops</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $workshopCount ?? 0 }}</div>
                    </div>
                    <div class="h-10 w-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1 font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">
                        {{ $publishedWorkshopCount ?? 0 }} Published
                    </span>
                    <a href="{{ route('trainer.workshops.index') }}" class="font-semibold text-slate-500 hover:text-emerald-700">View workshops &rarr;</a>
                </div>
            </div>

            <!-- Learning Content Stat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-amber-200 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Learning Modules</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $moduleCount ?? 0 }}</div>
                    </div>
                    <div class="h-10 w-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1 font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md">
                        {{ $quizCount ?? 0 }} Module quizzes
                    </span>
                    <a href="{{ route('trainer.modules.index') }}" class="font-semibold text-slate-500 hover:text-emerald-700">Manage content &rarr;</a>
                </div>
            </div>

            <!-- Monitoring Stat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-purple-200 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Teacher Submissions</span>
                        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $submissionCount ?? 0 }}</div>
                    </div>
                    <div class="h-10 w-10 rounded-xl bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1 font-semibold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md">
                        {{ $pendingCertificatesCount ?? 0 }} certificates to review
                    </span>
                    <a href="{{ route('trainer.certificates.pending') }}" class="text-slate-500 hover:text-emerald-600 font-semibold">Review &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Two-Column Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- Left Main Column -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Main Courses Table Preview -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Recent courses</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Courses and sequential modules designed for teachers.</p>
                        </div>
                        <a href="{{ route('trainer.courses.index') }}" class="shrink-0 text-xs font-semibold text-emerald-700 hover:text-emerald-800">View all</a>
                    </div>

                    @if(isset($courses) && $courses->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50/80 text-slate-500 uppercase text-xs font-semibold">
                                    <tr>
                                        <th class="px-6 py-3.5 text-left">Course Title</th>
                                        <th class="px-6 py-3.5 text-left">Duration</th>
                                        <th class="px-6 py-3.5 text-left">Modules</th>
                                        <th class="px-6 py-3.5 text-left">Status</th>
                                        <th class="px-6 py-3.5 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($courses->take(5) as $course)
                                        <tr class="hover:bg-slate-50/60 transition">
                                            <td class="px-6 py-4">
                                                <a href="{{ route('trainer.courses.show', $course->id) }}" class="font-bold text-slate-900 hover:text-emerald-700">
                                                    {{ $course->title }}
                                                </a>
                                                <div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $course->description }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 font-medium whitespace-nowrap">
                                                {{ $course->estimated_duration }} mins
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                                    {{ $course->modules->count() }} modules
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($course->status === 'published')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                        Published
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                        {{ ucfirst($course->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                                <a href="{{ route('trainer.courses.show', $course->id) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                                    Course Details &rarr;
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-10 text-center">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-800">No training courses created yet.</p>
                            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Start by authoring your first disaster preparedness course and adding sequential learning modules.</p>
                            <div class="mt-4">
                                <a href="{{ route('trainer.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 shadow-xs transition">
                                    Create First Course
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs" aria-labelledby="recent-workshops-heading">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
                        <div>
                            <h2 id="recent-workshops-heading" class="text-base font-bold text-slate-900">Recent workshops</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Upcoming and recently scheduled training.</p>
                        </div>
                        <a href="{{ route('trainer.workshops.index') }}" class="shrink-0 text-xs font-semibold text-emerald-700 hover:text-emerald-800">View all</a>
                    </div>

                    @if(isset($workshops) && $workshops->isNotEmpty())
                        <ul class="divide-y divide-slate-100">
                            @foreach($workshops as $workshop)
                                <li>
                                    <a href="{{ route('trainer.workshops.show', $workshop) }}" class="flex flex-col gap-3 px-6 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $workshop->title }}</p>
                                            <p class="mt-1 truncate text-xs text-slate-500">{{ $workshop->course?->title ?? 'No course assigned' }}</p>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-3 text-xs">
                                            <span class="text-slate-500">{{ $workshop->start_date?->format('M j, Y') ?? 'Date not set' }}</span>
                                            <span class="rounded-full px-2.5 py-1 font-semibold {{ $workshop->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ ucfirst($workshop->status) }}
                                            </span>
                                            <span class="text-slate-500">{{ $workshop->workshop_teachers_count }} teachers</span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="px-6 py-8 text-center">
                            <p class="text-sm font-semibold text-slate-800">No workshops yet</p>
                            <p class="mt-1 text-xs text-slate-500">Schedule a workshop when your course is ready.</p>
                            <a href="{{ route('trainer.workshops.create') }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                Schedule workshop
                            </a>
                        </div>
                    @endif
                </section>

            </div>

            <!-- Right Column: Workflow Guide -->
            <div class="space-y-6">

                <!-- Trainer Workflow Checklist Card -->
                <div class="rounded-2xl bg-gradient-to-br from-emerald-50 to-slate-100 p-6 border border-emerald-200/70">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold text-xs uppercase tracking-wider">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Training workflow
                    </div>

                    <ol class="mt-3.5 space-y-2.5 text-xs text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="h-5 w-5 rounded-full bg-emerald-600 text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span><strong>Build a course:</strong> Set up its information and learning modules.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="h-5 w-5 rounded-full bg-emerald-600 text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span><strong>Prepare content:</strong> Add materials and quizzes to support learning.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="h-5 w-5 rounded-full bg-emerald-600 text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span><strong>Run a workshop:</strong> Schedule it and invite participating teachers.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="h-5 w-5 rounded-full bg-emerald-600 text-white font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">4</span>
                            <span><strong>Review outcomes:</strong> Track progress, submissions, and certificates.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</x-layouts.trainer>
