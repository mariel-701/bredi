# B-READY UI Polish — Changed Files

This document lists the uncommitted files changed during the UI polish, local setup, and data seeding work.

**Summary:** 87 modified files and 2 new files.

## New files

- `resources/views/components/flash-alerts.blade.php`
- `resources/views/vendor/pagination/tailwind.blade.php`

## Config and seed data

- `.env.example`
- `config/app.php`
- `database/seeders/TeacherPackageDemoSeeder.php`

## Shared Breeze components

- `resources/views/components/auth-session-status.blade.php`
- `resources/views/components/danger-button.blade.php`
- `resources/views/components/dropdown-link.blade.php`
- `resources/views/components/dropdown.blade.php`
- `resources/views/components/input-error.blade.php`
- `resources/views/components/input-label.blade.php`
- `resources/views/components/modal.blade.php`
- `resources/views/components/nav-link.blade.php`
- `resources/views/components/primary-button.blade.php`
- `resources/views/components/responsive-nav-link.blade.php`
- `resources/views/components/secondary-button.blade.php`
- `resources/views/components/text-input.blade.php`

## Authentication screens

- `resources/views/auth/accept-invitation.blade.php`
- `resources/views/auth/confirm-password.blade.php`
- `resources/views/auth/forgot-password.blade.php`
- `resources/views/auth/google-prompt.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/auth/request-account.blade.php`
- `resources/views/auth/reset-password.blade.php`
- `resources/views/auth/trainer-change-password.blade.php`
- `resources/views/auth/verify-email.blade.php`

## Layouts and navigation

- `resources/views/dashboard.blade.php`
- `resources/views/layouts/admin-nav-links.blade.php`
- `resources/views/layouts/admin.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/layouts/navigation.blade.php`
- `resources/views/layouts/teacher-nav-links.blade.php`
- `resources/views/layouts/teacher.blade.php`
- `resources/views/layouts/trainer-nav-links.blade.php`
- `resources/views/layouts/trainer.blade.php`

## Profile screens

- `resources/views/profile/edit.blade.php`
- `resources/views/profile/partials/delete-user-form.blade.php`
- `resources/views/profile/partials/update-password-form.blade.php`
- `resources/views/profile/partials/update-profile-information-form.blade.php`

## Admin portal

- `resources/views/admin/courses/index.blade.php`
- `resources/views/admin/courses/show.blade.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/permissions/index.blade.php`
- `resources/views/admin/reports/index.blade.php`
- `resources/views/admin/users/create.blade.php`
- `resources/views/admin/users/edit.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/admin/workshops/index.blade.php`
- `resources/views/admin/workshops/show.blade.php`

## Trainer portal

- `resources/views/trainer/assessments/edit.blade.php`
- `resources/views/trainer/certificates/pending.blade.php`
- `resources/views/trainer/courses/create.blade.php`
- `resources/views/trainer/courses/edit.blade.php`
- `resources/views/trainer/courses/index.blade.php`
- `resources/views/trainer/courses/show.blade.php`
- `resources/views/trainer/dashboard.blade.php`
- `resources/views/trainer/implementations/index.blade.php`
- `resources/views/trainer/implementations/show.blade.php`
- `resources/views/trainer/materials/create.blade.php`
- `resources/views/trainer/materials/edit.blade.php`
- `resources/views/trainer/materials/index.blade.php`
- `resources/views/trainer/modules/create.blade.php`
- `resources/views/trainer/modules/edit.blade.php`
- `resources/views/trainer/modules/index.blade.php`
- `resources/views/trainer/modules/quiz.blade.php`
- `resources/views/trainer/progress/index.blade.php`
- `resources/views/trainer/reports.blade.php`
- `resources/views/trainer/reports/show.blade.php`
- `resources/views/trainer/workshops/_form.blade.php`
- `resources/views/trainer/workshops/create.blade.php`
- `resources/views/trainer/workshops/edit.blade.php`
- `resources/views/trainer/workshops/index.blade.php`
- `resources/views/trainer/workshops/show.blade.php`

## Teacher portal

- `resources/views/teacher/assessments/certificate.blade.php`
- `resources/views/teacher/assessments/final-exam.blade.php`
- `resources/views/teacher/assessments/result.blade.php`
- `resources/views/teacher/dashboard.blade.php`
- `resources/views/teacher/implementation/create.blade.php`
- `resources/views/teacher/implementation/index.blade.php`
- `resources/views/teacher/implementation/show.blade.php`
- `resources/views/teacher/modules/show.blade.php`
- `resources/views/teacher/packages/index.blade.php`
- `resources/views/teacher/packages/show.blade.php`
- `resources/views/teacher/reports/index.blade.php`
- `resources/views/teacher/workshops/index.blade.php`
- `resources/views/teacher/workshops/my-workshops.blade.php`
- `resources/views/teacher/workshops/show.blade.php`

## Local runtime files (gitignored)

These files were created locally for development but are not tracked by Git and therefore do not appear in `git status`:

- `.env`
- `database/database.sqlite`
- `public/build/`
- `public/storage` (symlink)
- `vendor/`
- `node_modules/`

## Verification

- `php artisan test`: 114 passed, 0 failed, 714 assertions
- App running at `http://127.0.0.1:8000`
