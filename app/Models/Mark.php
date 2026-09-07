<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    protected $fillable = [
        'exam_id', 'student_id', 'subject_id', 'theory_marks', 'mcq_marks',
        'cq_marks', 'practical_marks', 'obtained_marks', 'grade',
        'grade_point', 'remarks', 'entered_by',
    ];

    protected $casts = [
        'theory_marks' => 'integer',
        'mcq_marks' => 'integer',
        'cq_marks' => 'integer',
        'practical_marks' => 'integer',
        'obtained_marks' => 'integer',
        'grade_point' => 'decimal:1',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
