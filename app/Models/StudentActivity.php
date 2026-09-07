<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentActivity extends Model
{
    protected $fillable = ['student_id', 'type', 'title', 'description', 'user_id'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
