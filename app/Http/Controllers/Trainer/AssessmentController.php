<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Choice;
use App\Models\Question;
use App\Models\Workshop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function edit(Workshop $workshop): View
    {
        $this->authorizeTrainer($workshop);
        $assessment = $workshop->assessment ?? $this->ensureAssessment($workshop);
        $assessment->load('questions.choices');

        return view('trainer.assessments.edit', compact('workshop', 'assessment'));
    }

    public function update(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);
        $assessment = $workshop->assessment ?? $this->ensureAssessment($workshop);

        if ($assessment->attempts()->exists()) {
            return back()->withErrors([
                'assessment' => 'This final assessment cannot be changed after a teacher has attempted it.',
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'passing_score' => ['required', 'integer', 'min:1', 'max:100'],
            'time_limit' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:20'],
            'is_published' => ['nullable', 'boolean'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question_text' => ['required', 'string', 'max:5000'],
            'questions.*.points' => ['required', 'integer', 'min:1'],
            'questions.*.choices' => ['required', 'array', 'size:4'],
            'questions.*.choices.*.choice_text' => ['required', 'string', 'max:1000'],
            'questions.*.correct_choice' => ['required', 'integer', 'between:0,3'],
        ]);

        DB::transaction(function () use ($assessment, $validated, $request) {
            $assessment->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'passing_score' => $validated['passing_score'],
                'time_limit' => $validated['time_limit'],
                'max_attempts' => $validated['max_attempts'],
                'is_published' => $request->boolean('is_published'),
            ]);

            $assessment->questions()->delete();

            foreach ($validated['questions'] as $questionIndex => $questionData) {
                $question = $assessment->questions()->create([
                    'question_text' => $questionData['question_text'],
                    'question_type' => 'multiple_choice',
                    'points' => $questionData['points'],
                    'sequence' => $questionIndex + 1,
                ]);

                foreach ($questionData['choices'] as $choiceIndex => $choiceData) {
                    $question->choices()->create([
                        'choice_text' => $choiceData['choice_text'],
                        'is_correct' => $choiceIndex === (int) $questionData['correct_choice'],
                        'sequence' => $choiceIndex + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('trainer.workshops.assessment.edit', $workshop)
            ->with('success', 'Final assessment saved successfully.');
    }

    private function ensureAssessment(Workshop $workshop): Assessment
    {
        return Assessment::firstOrCreate(
            [
                'workshop_id' => $workshop->id,
                'module_id' => null,
            ],
            [
                'trainer_id' => $workshop->trainer_id,
                'title' => 'Final Examination: '.$workshop->title,
                'description' => 'Comprehensive final competency examination.',
                'passing_score' => 75,
                'time_limit' => 30,
                'max_attempts' => 3,
                'is_published' => false,
            ]
        );
    }

    private function authorizeTrainer(Workshop $workshop): void
    {
        $accessibleIds = auth()->user()->accessibleTrainerIds();
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);
    }
}
