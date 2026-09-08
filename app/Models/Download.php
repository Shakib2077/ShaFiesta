<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'file_path', 'original_name', 'category',
        'description', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
