<?php

use App\Models\User;

beforeEach(function () {
    $this->seed();
});

test('trainer report hub exposes all eight required reports', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.reports'))
        ->assertOk()
        ->assertSee('Teacher Enrollment')
        ->assertSee('Workshop Participation')
        ->assertSee('Teacher Training Progress')
        ->assertSee('Teacher Assessment')
        ->assertSee('Training Completion')
        ->assertSee('Teacher Certification')
        ->assertSee('Classroom Implementation')
        ->assertSee('Student Learning Outcomes');

    foreach ([
        'enrollment',
        'participation',
        'progress',
        'assessments',
        'completion',
        'certifications',
        'classroom',
        'student-outcomes',
    ] as $type) {
        $this->actingAs($trainer)
            ->get(route('trainer.reports.show', $type))
            ->assertOk();
    }
});

test('teachers cannot access trainer report routes', function () {
    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();

    $this->actingAs($teacher)
        ->get(route('trainer.reports'))
        ->assertForbidden();

    $this->actingAs($teacher)
        ->get(route('trainer.reports.show', 'progress'))
        ->assertForbidden();
});
