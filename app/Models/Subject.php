<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'class_id', 'full_marks', 'pass_marks', 'theory_marks', 'practical_marks', 'type'];

    protected $casts = [
        'full_marks' => 'integer',
        'pass_marks' => 'integer',
        'theory_marks' => 'integer',
        'practical_marks' => 'integer',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subject', 'subject_id', 'teacher_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'theory' => 'Theory',
            'practical' => 'Practical',
            'theory_practical' => 'Theory + Practical',
            default => ucfirst($this->type),
        };
    }
}
