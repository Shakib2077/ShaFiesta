<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'description', 'ip_address'];
    protected static function booted(): void
    {
        static::creating(function (ActivityLog $log) {
            if (!$log->ip_address && request()) {
                $log->ip_address = request()->ip();
            }
        });
    }

    public function user() { return $this->belongsTo(User::class); }

    public static function log(string $action, string $description, $subject = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->id,
            'description' => $description,
        ]);
    }
}
