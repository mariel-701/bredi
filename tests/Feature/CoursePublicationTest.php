<?php

use App\Models\Course;
use App\Models\User;
use App\Models\Workshop;

beforeEach(function () {
    $this->seed();
});

test('new courses default to draft', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $course = Course::create([
        'trainer_id' => $trainer->id,
        'title' => 'Draft course',
        'description' => 'Course description',
        'learning_objectives' => 'Course objectives',
        'target_participants' => 'Teachers',
        'estimated_duration' => 1,
    ]);

    expect($course->status)->toBe('draft');

    $this->actingAs($trainer)
        ->get(route('trainer.courses.create'))
        ->assertOk()
        ->assertDontSee('name="status"', false)
        ->assertSee('Publication Status')
        ->assertSee('Draft')
        ->assertSeeInOrder(['Courses', 'Create Course'])
        ->assertSee('Disaster Preparedness for Teachers')
        ->assertSee('A structured disaster preparedness training program')
        ->assertSee('Understand common disaster risks.');

    $response = $this->actingAs($trainer)
        ->post(route('trainer.courses.store'), [
            'title' => 'Course without a status',
            'description' => 'Course description',
            'learning_objectives' => 'Course objectives',
            'target_participants' => 'Teachers',
            'estimated_duration' => 1,
            'status' => 'published',
        ]);

    $createdCourse = Course::where('title', 'Course without a status')->firstOrFail();

    $response->assertRedirect(route('trainer.courses.show', $createdCourse->id));

    $this->assertDatabaseHas('courses', [
        'id' => $createdCourse->id,
        'title' => 'Course without a status',
        'status' => 'draft',
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.courses.show', $createdCourse->id))
        ->assertOk()
        ->assertSee('Publish');
});

test('trainers can publish a draft course explicitly and see unpublish only after publication', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $course->update(['status' => 'draft']);

    $this->actingAs($trainer)
        ->get(route('trainer.courses.show', $course->id))
        ->assertOk()
        ->assertSee('Publish')
        ->assertDontSee('Unpublish Course');

    $this->actingAs($trainer)
        ->post(route('trainer.courses.publish', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'published']);

    $this->actingAs($trainer)
        ->get(route('trainer.courses.show', $course->id))
        ->assertOk()
        ->assertSee('Unpublish Course')
        ->assertDontSee('Publish Course');

    $this->actingAs($trainer)
        ->post(route('trainer.courses.unpublish', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'unpublished']);
});

test('course creation converts entered hours to minutes and ignores submitted publication status', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $response = $this->actingAs($trainer)
        ->post(route('trainer.courses.store'), [
            'title' => 'Disaster Preparedness for Teachers',
            'description' => 'A structured disaster preparedness training program.',
            'learning_objectives' => 'Understand risks and prepare responses.',
            'target_participants' => 'Teachers',
            'estimated_duration' => 8,
            'estimated_duration_unit' => 'hours',
            'status' => 'published',
        ]);

    $course = Course::where('title', 'Disaster Preparedness for Teachers')->firstOrFail();

    $response->assertRedirect(route('trainer.courses.show', $course->id));
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'estimated_duration' => 480,
        'status' => 'draft',
    ]);

    $this->actingAs($trainer)
        ->post(route('trainer.courses.save', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'draft']);

    $this->actingAs($trainer)
        ->post(route('trainer.courses.publish', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'published']);

    $this->actingAs($trainer)
        ->post(route('trainer.courses.save', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'published']);
});

test('manage modules page lists only courses accessible to the trainer', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::forTrainer($trainer)->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.modules.index'))
        ->assertOk()
        ->assertSee('Manage Course Modules')
        ->assertSee($course->title);
});

test('draft courses are hidden from teachers but visible to trainers', function () {
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $course->update(['status' => 'draft']);

    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('course_id', $course->id)->firstOrFail();

    $this->actingAs($teacher)
        ->get(route('teacher.workshops.index'))
        ->assertOk()
        ->assertDontSee($workshop->title);

    $this->actingAs($teacher)
        ->get(route('teacher.workshops.show', $workshop))
        ->assertForbidden();

    $this->actingAs($trainer)
        ->get(route('trainer.courses.index'))
        ->assertOk()
        ->assertSee($course->title)
        ->assertSee('Draft');
});

test('courses with published fill-in-the-blank module quizzes can be published', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $course = Course::create([
        'trainer_id' => $trainer->id,
        'title' => 'Fill Blank Course',
        'description' => 'Course description',
        'learning_objectives' => 'Course objectives',
        'target_participants' => 'Teachers',
        'estimated_duration' => 30,
        'status' => 'draft',
    ]);

    $module = $course->modules()->create([
        'title' => 'Module 1',
        'description' => 'Module description',
        'learning_objectives' => 'Module objectives',
        'estimated_duration' => 15,
        'sequence' => 1,
        'is_required' => true,
    ]);

    $quiz = $module->quiz()->create([
        'trainer_id' => $trainer->id,
        'title' => 'Module 1 Quiz',
        'description' => 'Answer carefully',
        'passing_score' => 75,
        'time_limit' => 30,
        'max_attempts' => 3,
        'is_published' => false,
    ]);

    $question = $quiz->questions()->create([
        'question_text' => 'What stands for DRRM?',
        'question_type' => 'fill_blank',
        'points' => 1,
        'sequence' => 1,
    ]);
    $question->choices()->create([
        'choice_text' => 'Disaster Risk Reduction and Management',
        'is_correct' => true,
        'sequence' => 1,
    ]);

    expect($course->fresh()->hasReadyModuleQuizzes())->toBeFalse();

    $quiz->update(['is_published' => true]);

    expect($course->fresh()->hasReadyModuleQuizzes())->toBeTrue();

    $this->actingAs($trainer)
        ->post(route('trainer.courses.publish', $course->id))
        ->assertRedirect(route('trainer.courses.show', $course->id));

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'status' => 'published']);
});

test('trainers can duplicate a course into a new version draft without modifying the original', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $course->update(['version' => '1.0']);

    $initialCourseCount = Course::count();

    $response = $this->actingAs($trainer)
        ->post(route('trainer.courses.duplicate', $course->id));

    expect(Course::count())->toBe($initialCourseCount + 1);

    $newCourse = Course::latest('id')->firstOrFail();
    expect($newCourse->id)->not->toBe($course->id);
    expect($newCourse->version)->toBe('2.0');
    expect($newCourse->status)->toBe('draft');
    expect($newCourse->modules->count())->toBe($course->modules->count());

    // Check that the original course remains completely untouched
    $original = $course->fresh();
    expect($original->version)->toBe('1.0');
    expect($original->status)->toBe('published');

    $response->assertRedirect(route('trainer.courses.show', $newCourse->id));
});

test('trainers can author a new sub version from an existing main course in create form', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $main = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $main->update(['version' => '1.0']);

    $response = $this->actingAs($trainer)
        ->post(route('trainer.courses.store'), [
            'parent_id' => $main->id,
            'title' => 'School Earthquake & Fire Readiness Protocol (v2.0)',
            'description' => 'Updated syllabus for 2026',
            'learning_objectives' => 'Updated emergency responses',
            'target_participants' => 'Teachers',
            'estimated_duration' => 60,
            'version' => '2.0',
            'copy_modules' => '1',
        ]);

    $sub = Course::where('title', 'School Earthquake & Fire Readiness Protocol (v2.0)')->firstOrFail();
    expect($sub->parent_id)->toBe($main->id);
    expect($sub->version)->toBe('2.0');
    expect($sub->status)->toBe('draft');
    expect($sub->modules->count())->toBe($main->modules->count());

    // Main course remains intact
    expect($main->fresh()->version)->toBe('1.0');
    expect($main->fresh()->status)->toBe('published');

    $response->assertRedirect(route('trainer.courses.show', $sub->id));
});
