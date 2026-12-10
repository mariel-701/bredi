<x-layouts.trainer>
    <x-slot name="title">Classroom Implementations</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Classroom program</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Classroom Implementations</h1>
            <p class="mt-1 text-sm text-slate-500">Review certified teachers’ classroom submissions and student outcomes.</p>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Submitted Records</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalSubmitted }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Students Reached</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalStudentsReached }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            @if ($implementations->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">No classroom implementation records have been submitted.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Teacher</th>
                                <th class="px-5 py-3.5 text-left">Workshop</th>
                                <th class="px-5 py-3.5 text-left">Implementation Date</th>
                                <th class="px-5 py-3.5 text-left">Students</th>
                                <th class="px-5 py-3.5 text-left">Pass / Fail</th>
                                <th class="px-5 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($implementations as $implementation)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $implementation->teacher->name }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $implementation->workshop->title }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $implementation->implementation_date->format('M d, Y') }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $implementation->students_completed_assessment }} assessed</td>
                                    <td class="px-5 py-4">
                                        <span class="font-semibold text-emerald-700">{{ $implementation->students_passed }} passed</span>
                                        <span class="text-slate-400">/</span>
                                        <span class="font-semibold text-rose-700">{{ $implementation->students_failed }} failed</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('trainer.implementations.show', $implementation) }}"
                                           class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Review →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.trainer>
