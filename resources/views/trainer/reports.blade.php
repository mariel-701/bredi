<x-layouts.trainer>
    <x-slot name="title">Trainer Reports</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Reporting</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Trainer Reports</h1>
            <p class="mt-1 text-sm text-slate-500">Eight reports based on your authorized workshop and training records.</p>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Workshops</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $workshops->count() }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Assessment Attempts</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalTakers }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Passed Assessments</p>
                <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ $passedCount }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Passing Rate</p>
                <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ $passingRate }}%</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                'enrollment' => 'Teacher Enrollment',
                'participation' => 'Workshop Participation',
                'progress' => 'Teacher Training Progress',
                'assessments' => 'Teacher Assessment',
                'completion' => 'Training Completion',
                'certifications' => 'Teacher Certification',
                'classroom' => 'Classroom Implementation',
                'student-outcomes' => 'Student Learning Outcomes',
            ] as $type => $label)
                <a href="{{ route('trainer.reports.show', $type) }}"
                   class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50/30">
                    <p class="font-bold text-slate-900">{{ $label }}</p>
                    <p class="mt-1 text-xs font-semibold text-emerald-700">Open report →</p>
                </a>
            @endforeach
        </div>

        <section id="module-quiz-results" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-900">Module Quiz Submissions</h2>
            </div>
            @if ($moduleQuizAttempts->isEmpty())
                <p class="px-6 py-8 text-sm text-slate-500">No module quiz submissions have been recorded for your workshops.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($moduleQuizAttempts as $attempt)
                        <article class="px-6 py-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $attempt->assessment->module->title }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $attempt->teacher->name ?? 'Teacher' }} ·
                                        {{ $attempt->assessment->module->course->title }} · Attempt #{{ $attempt->attempt_number }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-slate-900">{{ $attempt->score }} points ({{ number_format($attempt->percentage, 1) }}%)</p>
                                    <span class="text-xs font-semibold {{ $attempt->result === 'passed' ? 'text-emerald-700' : 'text-rose-700' }}">{{ ucfirst($attempt->result) }}</span>
                                </div>
                            </div>
                            <details class="mt-4">
                                <summary class="cursor-pointer text-sm font-semibold text-indigo-700">Review submitted answers</summary>
                                <div class="mt-3 space-y-3">
                                    @foreach ($attempt->answers as $answer)
                                        @php
                                            $correctAnswer = $answer->question->choices->firstWhere('is_correct', true)?->choice_text;
                                        @endphp
                                        <div class="rounded-xl border p-4 {{ $answer->is_correct ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }}">
                                            <p class="text-sm font-semibold text-slate-900">{{ $answer->question->question_text }}</p>
                                            <p class="mt-2 text-xs text-slate-700"><strong>Submitted:</strong> {{ $answer->answer_text ?? $answer->choice?->choice_text ?? 'No answer provided' }}</p>
                                            <p class="mt-1 text-xs text-slate-700"><strong>Correct answer:</strong> {{ $correctAnswer ?? 'Not specified' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.trainer>
