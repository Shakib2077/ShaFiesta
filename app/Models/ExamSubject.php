<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamSubject extends Model
{
    protected $fillable = [
        'exam_id', 'subject_id', 'exam_date', 'start_time', 'end_time',
        'full_marks', 'pass_marks', 'theory_marks', 'mcq_marks', 'practical_marks',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'full_marks' => 'integer',
        'pass_marks' => 'integer',
        'theory_marks' => 'integer',
        'mcq_marks' => 'integer',
        'practical_marks' => 'integer',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
