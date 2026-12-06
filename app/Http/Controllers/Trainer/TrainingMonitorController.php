<?php

namespace App\Http\Controllers\Trainer;

use App\Models\AssessmentAttempt;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingMonitorController
{
    public function progress(Request $request, Workshop $workshop): View
    {
        $accessibleIds = $request->user()->accessibleTrainerIds();
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);

        $workshop->load([
            'workshopTeachers.teacher',
            'course.modules',
            'modules',
            'certifications.teacher',
            'assessments.attempts.teacher',
        ]);

        $modules = $workshop->ordered_modules;
        $requiredModules = $modules
            ->where('is_required', true)
            ->values();
        $participants = $workshop->workshopTeachers->map(function ($enrollment) use ($workshop, $modules, $requiredModules) {
            $teacher = $enrollment->teacher;
            if (! $teacher) {
                return null;
            }

            $progressRecords = $workshop->moduleProgress()
                ->where(function ($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                })
                ->get()
                ->keyBy('module_id');

            $completedRequired = $progressRecords
                ->where('status', 'completed')
                ->filter(fn ($record) => $requiredModules->contains('id', $record->module_id))
                ->count();

            $requiredCount = $requiredModules->count();
            $modulePercentage = $requiredCount > 0
                ? round(($completedRequired / $requiredCount) * 100, 1)
                : ($modules->isNotEmpty() ? 100 : 0);

            $finalAssessment = $workshop->assessment;
            $assessmentPublished = (bool) ($finalAssessment?->is_published ?? false);
            $attempts = $finalAssessment
                ? AssessmentAttempt::where('assessment_id', $finalAssessment->id)
                    ->where('workshop_id', $workshop->id)
                    ->where(function ($query) use ($teacher) {
                        $query->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                    })
                    ->latest('attempt_number')
                    ->get()
                : collect();

            $latestAttempt = $attempts->first();
            $certification = $workshop->certifications
                ->first(fn ($item) => (int) $item->teacher_id === (int) $teacher->id);

            return (object) [
                'teacher' => $teacher,
                'enrollment' => $enrollment,
                'completed_required' => $completedRequired,
                'required_count' => $requiredCount,
                'module_percentage' => $modulePercentage,
                'assessment_published' => $assessmentPublished,
                'eligible_for_final' => $modules->isNotEmpty()
                    && $completedRequired >= $requiredCount
                    && $assessmentPublished,
                'latest_attempt' => $latestAttempt,
                'attempt_count' => $attempts->count(),
                'certification' => $certification,
                'training_status' => $certification
                    ? 'Completed'
                    : ($modulePercentage >= 100
                        ? ($assessmentPublished ? 'Assessment Pending' : 'Assessment Unpublished')
                        : 'In Progress'),
            ];
        })->filter()->values();

        return view('trainer.progress.index', compact('workshop', 'participants'));
    }
}
