<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name', 'parent_name', 'phone', 'email',
        'desired_class', 'previous_school', 'message',
        'status', 'admin_notes',
    ];

    protected $casts = [
        'status' => 'string',
    ];
}
