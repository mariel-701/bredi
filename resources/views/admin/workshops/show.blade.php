<x-layouts.admin>
    <x-slot name="title">Workshop Oversight — {{ $workshop->title }}</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.workshops.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 mb-2">
                    &larr; Back to Workshops Oversight
                </a>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $workshop->title }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $workshop->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $workshop->status }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Trainer Facilitator: <strong class="text-slate-800">{{ $workshop->trainer?->name ?? 'Unassigned' }}</strong> &bull; 
                    Course: <strong class="text-slate-800">{{ $workshop->course?->title ?? 'None' }}</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            <!-- Details Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Cohort Description &amp; Schedule</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $workshop->description ?? 'No detailed workshop description provided.' }}</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-xs uppercase font-bold text-slate-400">Start Date</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">{{ $workshop->start_date ? $workshop->start_date->format('F d, Y') : 'TBD' }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-xs uppercase font-bold text-slate-400">End Date</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">{{ $workshop->end_date ? $workshop->end_date->format('F d, Y') : 'TBD' }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-xs uppercase font-bold text-slate-400">Registration Deadline</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">{{ $workshop->registration_deadline ? $workshop->registration_deadline->format('F d, Y') : 'TBD' }}</p>
                    </div>
                </div>
            </div>

            <!-- Registered Teachers Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden" x-data="{ showRegisterModal: false }">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Registered Teachers ({{ $workshop->teachers->count() }})</h2>
                        <p class="text-xs sm:text-sm text-slate-500">Teachers actively registered for this training cohort.</p>
                    </div>

                    @if (isset($availableTeachers) && $availableTeachers->isNotEmpty())
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.workshops.register-teacher', $workshop) }}" class="flex items-center gap-2">
                                @csrf
                                <select name="teacher_id" required class="text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-3">
                                    <option value="" disabled selected>Select Teacher to Register...</option>
                                    @foreach ($availableTeachers as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition cursor-pointer shrink-0">
                                    <span>+ Register Teacher</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-500 uppercase tracking-wider font-bold text-xs">
                                <th class="py-3.5 px-5">Teacher</th>
                                <th class="py-3.5 px-5">Registered At</th>
                                <th class="py-3.5 px-5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($workshop->teachers as $teacher)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            <span class="h-8 w-8 rounded-xl bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center text-xs shrink-0 border border-emerald-200">
                                                {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm">{{ $teacher->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $teacher->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600 text-xs">
                                        {{ $teacher->pivot->joined_at ? \Carbon\Carbon::parse($teacher->pivot->joined_at)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800">
                                            {{ in_array(strtolower($teacher->pivot->status ?? ''), ['registered', 'enrolled']) ? 'Registered' : ucfirst($teacher->pivot->status ?? 'Registered') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-slate-400 text-sm">
                                        No teachers registered for this workshop yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Classroom Package Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">Linked Classroom Package</h3>
                @if ($workshop->classroomPackage)
                    <div class="mt-3">
                        <p class="text-sm font-bold text-slate-900">{{ $workshop->classroomPackage->title }}</p>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $workshop->classroomPackage->description }}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <span class="text-xs uppercase font-bold text-slate-400">Materials ({{ $workshop->classroomPackage->materials->count() }})</span>
                            <ul class="mt-2 space-y-2 text-xs text-slate-700">
                                @foreach ($workshop->classroomPackage->materials as $mat)
                                    <li class="flex items-center gap-2 p-2 rounded-lg bg-slate-50 border border-slate-100">
                                        <span class="text-emerald-600 font-bold">&bull;</span>
                                        <span class="truncate font-medium">{{ $mat->title }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-slate-400 mt-3 italic">No classroom package generated yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
