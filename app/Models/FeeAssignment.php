<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeAssignment extends Model
{
    protected $fillable = ['fee_structure_id', 'student_id', 'amount', 'discount', 'paid', 'status', 'due_date'];
    protected $casts = ['amount' => 'decimal:2', 'discount' => 'decimal:2', 'paid' => 'decimal:2', 'due_date' => 'date'];

    public function feeStructure(): BelongsTo { return $this->belongsTo(FeeStructure::class); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }

    public function getDueAttribute(): float { return $this->amount - $this->discount - $this->paid; }

    public function getStatusBadgeAttribute(): string {
        return match($this->status) { 'paid' => 'success', 'partial' => 'warning', 'overdue' => 'danger', default => 'info' };
    }
}
