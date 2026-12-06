<x-layouts.trainer>
    <x-slot name="title">Final Assessment — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('trainer.workshops.index') }}" class="font-medium hover:text-emerald-700">Workshops</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="max-w-xs truncate font-medium hover:text-emerald-700">{{ $workshop->title }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="font-semibold text-slate-800">Final assessment</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Final Assessment</h1>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $workshop->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($workshop->status === 'unpublished' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                    {{ ucfirst($workshop->status) }}
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">Workshop: {{ $workshop->title }}</p>
        </div>
    </div>

    @include('trainer.workshops._navigation', ['workshop' => $workshop, 'activeTab' => 'assessment'])

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('trainer.workshops.assessment.update', $workshop) }}"
              class="space-y-6" x-data="{ questions: {{ Js::from(old('questions', $assessment->questions->map(fn ($question) => [
                  'question_text' => $question->question_text,
                  'points' => $question->points,
                  'choices' => $question->choices->take(4)->map(fn ($choice) => ['choice_text' => $choice->choice_text])->values()->all(),
                  'correct_choice' => max(0, $question->choices->take(4)->values()->search(fn ($choice) => $choice->is_correct)),
              ])->values()->all())) }} }">
            @csrf
            @method('PUT')

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Assessment Title</label>
                        <input name="title" value="{{ old('title', $assessment->title) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Passing Score (%)</label>
                        <input type="number" name="passing_score" min="1" max="100"
                               value="{{ old('passing_score', $assessment->passing_score) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Time Limit (minutes)</label>
                        <input type="number" name="time_limit" min="1"
                               value="{{ old('time_limit', $assessment->time_limit) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Maximum Attempts</label>
                        <input type="number" name="max_attempts" min="1" max="20"
                               value="{{ old('max_attempts', $assessment->max_attempts) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <label class="flex items-center gap-2 self-end pb-2 text-sm font-semibold text-slate-700">
                        <input type="checkbox" name="is_published" value="1"
                               {{ old('is_published', $assessment->is_published) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-emerald-600">
                        Publish assessment
                    </label>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Description</label>
                        <textarea name="description" rows="3" class="block w-full rounded-xl border-slate-300 text-sm">{{ old('description', $assessment->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <template x-for="(question, questionIndex) in questions" :key="questionIndex">
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="font-bold text-slate-900" x-text="'Question ' + (questionIndex + 1)"></h2>
                            <button type="button" x-show="questions.length > 1" @click="questions.splice(questionIndex, 1)"
                                    class="text-xs font-semibold text-rose-600">Remove</button>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-[1fr_120px]">
                            <input :name="'questions[' + questionIndex + '][question_text]'"
                                   x-model="question.question_text" required placeholder="Question text"
                                   class="rounded-xl border-slate-300 text-sm">
                            <input type="number" :name="'questions[' + questionIndex + '][points]'"
                                   x-model="question.points" min="1" required placeholder="Points"
                                   class="rounded-xl border-slate-300 text-sm">
                        </div>
                        <div class="mt-4 space-y-2">
                            <template x-for="(choice, choiceIndex) in question.choices" :key="choiceIndex">
                                <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-3">
                                    <input type="radio" :name="'questions[' + questionIndex + '][correct_choice]'"
                                           :value="choiceIndex" x-model="question.correct_choice"
                                           class="text-emerald-600">
                                    <input :name="'questions[' + questionIndex + '][choices][' + choiceIndex + '][choice_text]'"
                                           x-model="choice.choice_text" required placeholder="Answer choice"
                                           class="min-w-0 flex-1 border-0 p-0 text-sm focus:ring-0">
                                </label>
                            </template>
                        </div>
                    </div>
                </template>
                <button type="button"
                        @click="questions.push({question_text: '', points: 1, choices: [{choice_text:''},{choice_text:''},{choice_text:''},{choice_text:''}], correct_choice: 0})"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
                    Add Question
                </button>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    Save Final Assessment
                </button>
            </div>
        </form>
    </div>
</x-layouts.trainer>
