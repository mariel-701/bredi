<x-layouts.trainer>
    <x-slot name="title">Manage Modules — B-READY</x-slot>

    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Manage Course Modules</h1>
                <p class="text-slate-500 text-sm mt-1">Choose a course to review and organize its modules, materials, and quizzes.</p>
            </div>
            <a href="{{ route('trainer.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
                + Create Course
            </a>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-5">
        @forelse ($courses as $course)
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/60 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <a href="{{ route('trainer.courses.show', $course->id) }}" class="text-lg font-bold text-slate-900 hover:text-emerald-700 hover:underline">
                            {{ $course->title }}
                        </a>
                        <p class="mt-1 text-xs text-slate-500">{{ $course->modules->count() }} {{ Str::plural('module', $course->modules->count()) }} · {{ ucfirst($course->status) }}</p>
                    </div>
                    <a href="{{ route('trainer.courses.show', $course->id) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Open course content &rarr;
                    </a>
                </div>
                @if ($course->modules->isNotEmpty())
                    <ul class="divide-y divide-slate-100">
                        @foreach ($course->modules as $module)
                            <li class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Module {{ $module->sequence }}</p>
                                    <a href="{{ route('trainer.courses.show', $course->id) }}#module-{{ $module->id }}" class="font-semibold text-slate-800 hover:text-emerald-700 hover:underline">
                                        {{ $module->title }}
                                    </a>
                                </div>
                                <a href="{{ route('trainer.modules.edit', [$course->id, $module->id]) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">
                                    Manage module &rarr;
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="px-6 py-5 text-sm text-slate-500">
                        No modules yet.
                        <a href="{{ route('trainer.modules.create', $course->id) }}" class="font-semibold text-emerald-700 hover:underline">Add the first module</a>
                    </p>
                @endif
            </section>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <h2 class="font-bold text-slate-800">No courses to manage yet</h2>
                <p class="mt-1 text-sm text-slate-500">Create a draft course to start organizing modules and learning materials.</p>
                <a href="{{ route('trainer.courses.create') }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    Create New Course
                </a>
            </div>
        @endforelse
    </div>
</x-layouts.trainer>
