<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'student_id', 'title', 'type', 'description', 'issued_date',
        'issued_by', 'attachment', 'certificate_number', 'entity_type',
        'entity_id', 'issued_to_name', 'reason', 'certificate_type',
    ];

    protected $casts = ['issued_date' => 'date'];

    const TYPES = [
        'academic' => 'Academic',
        'completion' => 'Completion',
        'participation' => 'Participation',
        'other' => 'Other',
    ];

    const CERTIFICATE_TYPES = [
        'character' => 'Character Certificate',
        'transfer' => 'Transfer Certificate',
        'bonafide' => 'Bonafide Certificate',
        'achievement' => 'Achievement Certificate',
        'study' => 'Study Certificate',
        'merit' => 'Merit Certificate',
    ];

    protected static function booted(): void
    {
        static::creating(function (Certificate $model) {
            if (empty($model->certificate_number)) {
                $model->certificate_number = self::generateNumber();
            }
            if (empty($model->issued_date)) {
                $model->issued_date = now();
            }
        });
    }

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $last = static::where('certificate_number', 'like', "CERT-{$year}-%")
            ->orderByDesc('certificate_number')
            ->value('certificate_number');

        if ($last) {
            $seq = (int) substr($last, -5) + 1;
        } else {
            $seq = 1;
        }

        return sprintf('CERT-%s-%05d', $year, $seq);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }

    public function getIssuedToAttribute(): string
    {
        if ($this->issued_to_name) {
            return $this->issued_to_name;
        }
        if ($this->student) {
            return $this->student->name;
        }
        return 'N/A';
    }

    public function getVerifyUrlAttribute(): string
    {
        return route('verify.certificate', $this->certificate_number);
    }
}
