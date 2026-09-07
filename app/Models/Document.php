<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    protected $fillable = [
        'documentable_type', 'documentable_id', 'category', 'title',
        'path', 'original_name', 'mime', 'size', 'uploaded_by',
    ];

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getSizeLabelAttribute(): string
    {
        if ($this->size >= 1048576) {
            return round($this->size / 1048576, 1).' MB';
        }

        return round($this->size / 1024, 1).' KB';
    }
}
