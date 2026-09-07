<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeStructure extends Model
{
    protected $fillable = ['name', 'type', 'academic_year_id', 'class_id', 'amount', 'description', 'is_active'];
    protected $casts = ['amount' => 'decimal:2', 'is_active' => 'boolean'];

    public function academicYear(): BelongsTo { return $this->belongsTo(AcademicYear::class); }
    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function assignments(): HasMany { return $this->hasMany(FeeAssignment::class); }

    const TYPES = ['admission' => 'Admission Fee', 'monthly' => 'Monthly Fee', 'exam' => 'Exam Fee', 'library' => 'Library Fee', 'transport' => 'Transport Fee', 'other' => 'Other Fee'];
}
