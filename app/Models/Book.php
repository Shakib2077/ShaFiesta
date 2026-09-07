<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'isbn', 'category', 'location', 'quantity', 'available'];

    protected $casts = [
        'quantity' => 'integer',
        'available' => 'integer',
    ];

    public function issues(): HasMany
    {
        return $this->hasMany(BookIssue::class);
    }

    public function activeIssues(): HasMany
    {
        return $this->hasMany(BookIssue::class)->whereNull('return_date');
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        return $q->when($term, fn ($b) => $b->where('title', 'like', '%'.$term.'%')
            ->orWhere('author', 'like', '%'.$term.'%')
            ->orWhere('isbn', 'like', '%'.$term.'%'));
    }

    public function getCopiesOutAttribute(): int
    {
        return $this->quantity - $this->available;
    }
}
