<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\AssessmentAttempt;
use App\Models\Certification;
use App\Models\ClassroomImplementation;
use App\Models\ModuleProgress;
use App\Models\StudentResult;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $trainerIds = $request->user()->accessibleTrainerIds();

        $workshops = Workshop::whereIn('trainer_id', $trainerIds)
            ->withCount('workshopTeachers')
            ->latest('start_date')
            ->get();

        $moduleQuizAttempts = AssessmentAttempt::whereHas('assessment.module.course', function ($query) use ($trainerIds) {
                $query->whereIn('trainer_id', $trainerIds);
            })
            ->whereNotNull('assessment_id')
            ->with([
                'teacher',
                'assessment.module.course',
                'answers.question.choices',
                'answers.choice',
            ])
            ->latest('submitted_at')
            ->get();

        $results = AssessmentAttempt::whereHas('assessment', function ($query) use ($trainerIds) {
                $query->whereIn('trainer_id', $trainerIds);
            })
            ->with(['teacher', 'workshop', 'assessment'])
            ->latest('submitted_at')
            ->get();

        $totalTakers = $results->count();
        $passedCount = $results->where('result', 'passed')->count();
        $passingRate = $totalTakers > 0 ? round(($passedCount / $totalTakers) * 100, 1) : 0;

        $implementations = ClassroomImplementation::whereHas('workshop', function ($query) use ($trainerIds) {
                $query->whereIn('trainer_id', $trainerIds);
            })
            ->with(['teacher', 'workshop', 'studentResults'])
            ->latest('implementation_date')
            ->get();

        return view('trainer.reports', compact(
            'workshops',
            'moduleQuizAttempts',
            'results',
            'totalTakers',
            'passedCount',
            'passingRate',
            'implementations'
        ));
    }

    public function show(Request $request, string $type): View
    {
        $trainerIds = $request->user()->accessibleTrainerIds();
        $workshopId = $request->integer('workshop_id') ?: null;
        $teacherId = $request->integer('teacher_id') ?: null;
        $from = $request->date('from');
        $to = $request->date('to');

        $workshops = Workshop::whereIn('trainer_id', $trainerIds)
            ->orderBy('title')
            ->get();
        $participantIds = WorkshopTeacher::whereIn('workshop_id', $workshops->pluck('id'))
            ->get(['teacher_id', 'user_id'])
            ->flatMap(fn ($enrollment) => [$enrollment->teacher_id, $enrollment->user_id])
            ->filter()
            ->unique()
            ->values();
        $teachers = \App\Models\User::where('role', 'teacher')
            ->whereIn('id', $participantIds)
            ->orderBy('name')
            ->get();

        $rows = collect();

        if ($type === 'enrollment') {
            $rows = $this->filterEnrollments($workshops, $workshopId, $teacherId, $from, $to);
        } elseif ($type === 'participation') {
            $rows = $this->filterEnrollments($workshops, $workshopId, $teacherId, $from, $to);
        } elseif ($type === 'progress') {
            $rows = $this->progressRows($workshops, $workshopId, $teacherId);
        } elseif ($type === 'assessments') {
            $rows = AssessmentAttempt::whereIn('workshop_id', $workshops->pluck('id'))
                ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
                ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
                ->when($from, fn ($query) => $query->whereDate('submitted_at', '>=', $from))
                ->when($to, fn ($query) => $query->whereDate('submitted_at', '<=', $to))
                ->with(['teacher', 'workshop', 'assessment'])
                ->latest('submitted_at')
                ->get();
        } elseif ($type === 'completion') {
            $rows = Certification::whereIn('workshop_id', $workshops->pluck('id'))
                ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
                ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
                ->when($from, fn ($query) => $query->whereDate('certified_at', '>=', $from))
                ->when($to, fn ($query) => $query->whereDate('certified_at', '<=', $to))
                ->with(['teacher', 'workshop'])
                ->latest('certified_at')
                ->get();
        } elseif ($type === 'certifications') {
            $rows = Certification::whereIn('workshop_id', $workshops->pluck('id'))
                ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
                ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
                ->when($from, fn ($query) => $query->whereDate('certified_at', '>=', $from))
                ->when($to, fn ($query) => $query->whereDate('certified_at', '<=', $to))
                ->with(['teacher', 'workshop', 'assessmentAttempt'])
                ->latest('certified_at')
                ->get();
        } elseif ($type === 'classroom') {
            $rows = ClassroomImplementation::whereIn('workshop_id', $workshops->pluck('id'))
                ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
                ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
                ->when($from, fn ($query) => $query->whereDate('implementation_date', '>=', $from))
                ->when($to, fn ($query) => $query->whereDate('implementation_date', '<=', $to))
                ->with(['teacher', 'workshop'])
                ->latest('implementation_date')
                ->get();
        } else {
            $rows = StudentResult::whereHas('classroomImplementation', function ($query) use ($workshops, $workshopId, $teacherId, $from, $to) {
                    $query->whereIn('workshop_id', $workshops->pluck('id'))
                        ->when($workshopId, fn ($q) => $q->where('workshop_id', $workshopId))
                        ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId))
                        ->when($from, fn ($q) => $q->whereDate('implementation_date', '>=', $from))
                        ->when($to, fn ($q) => $q->whereDate('implementation_date', '<=', $to));
                })
                ->with(['classroomImplementation.teacher', 'classroomImplementation.workshop'])
                ->get();
        }

        $titles = [
            'enrollment' => 'Teacher Enrollment Report',
            'participation' => 'Workshop Participation Report',
            'progress' => 'Teacher Training Progress Report',
            'assessments' => 'Teacher Assessment Report',
            'completion' => 'Training Completion Report',
            'certifications' => 'Teacher Certification Report',
            'classroom' => 'Classroom Implementation Report',
            'student-outcomes' => 'Student Learning Outcome Summary',
        ];

        return view('trainer.reports.show', [
            'type' => $type,
            'title' => $titles[$type],
            'rows' => $rows,
            'workshops' => $workshops,
            'teachers' => $teachers,
        ]);
    }

    private function filterEnrollments($workshops, ?int $workshopId, ?int $teacherId, $from, $to)
    {
        return WorkshopTeacher::whereIn('workshop_id', $workshops->pluck('id'))
            ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
            ->when($teacherId, fn ($query) => $query->where(function ($participantQuery) use ($teacherId) {
                $participantQuery->where('teacher_id', $teacherId)
                    ->orWhere('user_id', $teacherId);
            }))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->with(['teacher', 'workshop'])
            ->latest('created_at')
            ->get();
    }

    private function progressRows($workshops, ?int $workshopId, ?int $teacherId)
    {
        $rows = collect();

        WorkshopTeacher::whereIn('workshop_id', $workshops->pluck('id'))
            ->when($workshopId, fn ($query) => $query->where('workshop_id', $workshopId))
            ->when($teacherId, fn ($query) => $query->where(function ($participantQuery) use ($teacherId) {
                $participantQuery->where('teacher_id', $teacherId)->orWhere('user_id', $teacherId);
            }))
            ->with(['teacher', 'workshop.course.modules'])
            ->get()
            ->each(function ($enrollment) use (&$rows) {
                $requiredModules = $enrollment->workshop->ordered_modules
                    ->where('is_required', true);
                $completed = ModuleProgress::where('workshop_id', $enrollment->workshop_id)
                    ->where(function ($query) use ($enrollment) {
                        $query->where('teacher_id', $enrollment->teacher_id)
                            ->orWhere('user_id', $enrollment->user_id);
                    })
                    ->where('status', 'completed')
                    ->whereIn('module_id', $requiredModules->pluck('id'))
                    ->count();
                $requiredCount = $requiredModules->count();

                $rows->push((object) [
                    'teacher' => $enrollment->teacher,
                    'workshop' => $enrollment->workshop,
                    'completed' => $completed,
                    'remaining' => max(0, $requiredCount - $completed),
                    'percentage' => $requiredCount > 0 ? round(($completed / $requiredCount) * 100, 1) : 0,
                    'status' => $requiredCount > 0 && $completed >= $requiredCount ? 'Completed' : 'In Progress',
                ]);
            });

        return $rows;
    }
}
