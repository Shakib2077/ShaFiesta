<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'start_time', 'location', 'is_published', 'created_by'];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
    ];
}
