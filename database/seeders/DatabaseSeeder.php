<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentAttempt;
use App\Models\Certification;
use App\Models\Choice;
use App\Models\ClassroomImplementation;
use App\Models\ClassroomMaterial;
use App\Models\ClassroomPackage;
use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Question;
use App\Models\StudentResult;
use App\Models\TeacherAssessmentResult;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopModule;
use App\Models\WorkshopTeacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database without any dummy courses, workshops, or sample records.
     */
    public function run(): void
    {
        // Erase all dummy course/workshop/module/quiz/package/progress data while keeping real user accounts intact
        Schema::disableForeignKeyConstraints();
        StudentResult::truncate();
        ClassroomImplementation::truncate();
        ClassroomMaterial::truncate();
        ClassroomPackage::truncate();
        Certification::truncate();
        AssessmentAnswer::truncate();
        AssessmentAttempt::truncate();
        Choice::truncate();
        Question::truncate();
        Assessment::truncate();
        TeacherAssessmentResult::truncate();
        ModuleProgress::truncate();
        WorkshopTeacher::truncate();
        WorkshopModule::truncate();
        Workshop::truncate();
        Material::truncate();
        Module::truncate();
        Course::truncate();
        DB::table('notifications')->truncate();
        Schema::enableForeignKeyConstraints();

        // Remove any @example.com dummy accounts
        User::where('email', 'like', '%@example.com')->delete();

        // Keep primary system accounts available
        User::updateOrCreate(
            ['email' => 'adminbready@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('adminbready123!'),
                'role' => 'admin',
                'is_active' => true,
                'permissions' => array_keys(User::allAvailablePermissions()),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );

        User::updateOrCreate(
            ['email' => 'trainerbready@gmail.com'],
            [
                'name' => 'Master Trainer',
                'password' => Hash::make('trainerbready123!'),
                'role' => 'trainer',
                'is_active' => true,
                'permissions' => User::defaultPermissionsForRole('trainer'),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );

        User::updateOrCreate(
            ['email' => 'teacherbready@gmail.com'],
            [
                'name' => 'Teacher Lead',
                'password' => Hash::make('teacherbready123!'),
                'role' => 'teacher',
                'is_active' => true,
                'permissions' => User::defaultPermissionsForRole('teacher'),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );
    }
}
