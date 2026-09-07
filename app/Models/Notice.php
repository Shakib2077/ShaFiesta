<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    protected $fillable = ['title', 'body', 'audience', 'publish_date', 'is_published', 'created_by'];

    protected $casts = [
        'publish_date' => 'date',
        'is_published' => 'boolean',
    ];

    public function getAudienceLabelAttribute(): string
    {
        return ucfirst($this->audience);
    }
}
