<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'user_id',
        'workshop_id',
        'assessment_attempt_id',
        'certificate_number',
        'badge_name',
        'certificate_file',
        'certified_at',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $certification) {
            if (empty($certification->user_id) && ! empty($certification->teacher_id)) {
                $certification->user_id = $certification->teacher_id;
            } elseif (empty($certification->teacher_id) && ! empty($certification->user_id)) {
                $certification->teacher_id = $certification->user_id;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'certified_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(
            User::class,
            'teacher_id'
        );
    }

    public function workshop()
    {
        return $this->belongsTo(
            Workshop::class,
            'workshop_id'
        );
    }

    public function assessmentAttempt()
    {
        return $this->belongsTo(
            AssessmentAttempt::class,
            'assessment_attempt_id'
        );
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
