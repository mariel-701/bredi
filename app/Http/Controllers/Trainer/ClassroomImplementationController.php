<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\ClassroomImplementation;
use App\Services\ClassroomImplementationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomImplementationController extends Controller
{
    public function __construct(
        protected ClassroomImplementationService $implementationService
    ) {}

    public function index(Request $request): View
    {
        $trainerIds = $request->user()->accessibleTrainerIds();

        $implementations = ClassroomImplementation::whereHas('workshop', function ($query) use ($trainerIds) {
                $query->whereIn('trainer_id', $trainerIds);
            })
            ->with(['teacher', 'workshop', 'classroomPackage', 'studentResults'])
            ->latest('implementation_date')
            ->get();

        $totalStudentsReached = $implementations->sum('students_participated');
        $totalSubmitted = $implementations->count();

        return view('trainer.implementations.index', compact(
            'implementations',
            'totalStudentsReached',
            'totalSubmitted'
        ));
    }

    public function show(Request $request, ClassroomImplementation $implementation): View
    {
        $trainerIds = $request->user()->accessibleTrainerIds();
        abort_unless(
            $implementation->workshop
            && in_array((int) $implementation->workshop->trainer_id, $trainerIds, true),
            404
        );

        $implementation->load([
            'teacher',
            'workshop',
            'classroomPackage',
            'studentResults',
        ]);

        $analytics = $this->implementationService->getAnalyticsSummary($implementation);

        return view('trainer.implementations.show', compact('implementation', 'analytics'));
    }
}
