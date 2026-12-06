<x-layouts.trainer>
    <x-slot name="title">{{ $title }} — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <a href="{{ route('trainer.reports') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-700">← Trainer Reports</a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ $title }}</h1>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <form method="GET" class="grid gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">Workshop</label>
                <select name="workshop_id" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All workshops</option>
                    @foreach ($workshops as $workshop)
                        <option value="{{ $workshop->id }}" @selected(request('workshop_id') == $workshop->id)>{{ $workshop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">Teacher</label>
                <select name="teacher_id" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All teachers</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(request('teacher_id') == $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white">Apply Filters</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
            @if ($rows->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">No records match the selected filters.</div>
            @else
                <div class="overflow-x-auto">
                    @if ($type === 'progress')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Completed</th><th class="px-5 py-3 text-left">Remaining</th><th class="px-5 py-3 text-left">Progress</th><th class="px-5 py-3 text-left">Status</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->completed }}</td><td class="px-5 py-4">{{ $row->remaining }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ $row->status }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'assessments')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Attempt</th><th class="px-5 py-3 text-left">Score</th><th class="px-5 py-3 text-left">Result</th><th class="px-5 py-3 text-left">Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->attempt_number }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ ucfirst($row->result) }}</td><td class="px-5 py-4">{{ $row->submitted_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif (in_array($type, ['completion', 'certifications']))
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Certificate</th><th class="px-5 py-3 text-left">Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->certificate_number }}</td><td class="px-5 py-4">{{ $row->certified_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'classroom')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Date</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Students Reached</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->implementation_date->format('M d, Y') }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->students_participated }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'student-outcomes')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Student</th><th class="px-5 py-3 text-left">Score</th><th class="px-5 py-3 text-left">Percentage</th><th class="px-5 py-3 text-left">Result</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->classroomImplementation->teacher?->name }}</td><td class="px-5 py-4">{{ $row->classroomImplementation->workshop?->title }}</td><td class="px-5 py-4">{{ $row->student_identifier }}</td><td class="px-5 py-4">{{ $row->score }} / {{ $row->total_questions }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ ucfirst($row->result) }}</td></tr>@endforeach</tbody>
                        </table>
                    @else
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Enrollment Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->created_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.trainer>
