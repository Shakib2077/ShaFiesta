<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    protected $fillable = ['student_id', 'title', 'type', 'description', 'date', 'issued_by'];
    protected $casts = ['date' => 'date'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    const TYPES = ['academic' => 'Academic', 'sports' => 'Sports', 'cultural' => 'Cultural', 'other' => 'Other'];
}
