<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'name', 'exam_type', 'academic_year_id', 'class_id', 'section_id',
        'starts_on', 'ends_on', 'status', 'description', 'created_by',
    ];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function examSubjects(): HasMany
    {
        return $this->hasMany(ExamSubject::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'exam_subjects')
            ->withPivot(['exam_date', 'start_time', 'end_time', 'full_marks', 'pass_marks', 'theory_marks', 'mcq_marks', 'practical_marks']);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'running' => 'primary',
            'completed' => 'success',
            default => 'warning',
        };
    }

    public function getExamTypeLabelAttribute(): ?string
    {
        return $this->exam_type ? ucwords(str_replace('_', ' ', $this->exam_type)) : null;
    }
}
