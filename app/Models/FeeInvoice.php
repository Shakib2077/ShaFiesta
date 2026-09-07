<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeInvoice extends Model
{
    const STATUSES = ['unpaid', 'partial', 'paid'];

    protected $fillable = [
        'invoice_no', 'student_id', 'academic_year_id', 'title', 'amount',
        'due_date', 'status', 'note', 'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(FeePayment::class, 'invoice_id');
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getDueAmountAttribute(): float
    {
        return max(0, (float) $this->amount - $this->paid_amount);
    }

    public function refreshStatus(): void
    {
        $paid = $this->paid_amount;
        $this->status = $paid <= 0 ? 'unpaid' : ($paid >= (float) $this->amount ? 'paid' : 'partial');
        $this->save();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'success',
            'partial' => 'warning',
            default => 'danger',
        };
    }
}
