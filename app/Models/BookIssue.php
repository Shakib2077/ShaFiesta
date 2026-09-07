<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookIssue extends Model
{
    protected $fillable = ['book_id', 'student_id', 'issue_date', 'due_date', 'return_date', 'issued_by'];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeOutstanding(Builder $q): Builder
    {
        return $q->whereNull('return_date');
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->outstanding()->whereDate('due_date', '<', Carbon::today());
    }

    public function isOverdue(): bool
    {
        return $this->return_date === null && $this->due_date->lt(Carbon::today());
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->return_date) {
            return 'success';
        }

        return $this->isOverdue() ? 'danger' : 'primary';
    }
}
