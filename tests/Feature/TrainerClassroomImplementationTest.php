<?php

use App\Models\ClassroomImplementation;
use App\Models\User;

beforeEach(function () {
    $this->seed();
});

test('trainers can view classroom implementation records owned by their workshops', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.implementations.index'))
        ->assertOk()
        ->assertSee('Classroom Implementations');

    $implementation = ClassroomImplementation::whereHas('workshop', function ($query) use ($trainer) {
        $query->where('trainer_id', $trainer->id);
    })->first();

    if ($implementation) {
        $this->actingAs($trainer)
            ->get(route('trainer.implementations.show', $implementation))
            ->assertOk()
            ->assertSee('Student Assessment Results');
    }
});

test('other trainers cannot view another trainer classroom implementation', function () {
    $implementation = ClassroomImplementation::with('workshop')->firstOrFail();
    $otherTrainer = User::factory()->create(['role' => 'trainer']);

    $this->actingAs($otherTrainer)
        ->get(route('trainer.implementations.show', $implementation))
        ->assertNotFound();
});
