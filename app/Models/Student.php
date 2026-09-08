<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    const STATUSES = ['applied', 'admitted', 'active', 'promoted', 'transferred', 'graduated', 'inactive'];

    protected $fillable = [
        'student_id', 'admission_number', 'name', 'photo', 'dob', 'gender',
        'blood_group', 'religion', 'phone', 'address', 'emergency_contact',
        'admission_date', 'academic_year_id', 'class_id', 'section_id', 'roll',
        'previous_school', 'status',
    ];

    protected $casts = [
        'dob' => 'date',
        'admission_date' => 'date',
        'roll' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(StudentActivity::class)->latest();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StudentStatusHistory::class)->latest();
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(FeeInvoice::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function bookIssues(): HasMany
    {
        return $this->hasMany(BookIssue::class);
    }

    public function bus()
    {
        return $this->belongsToMany(Bus::class, 'bus_assignments')->first();
    }

    public function busAssignment()
    {
        return $this->belongsToMany(Bus::class, 'bus_assignments');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function feeAssignments(): HasMany
    {
        return $this->hasMany(FeeAssignment::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'applied' => 'info',
            'admitted' => 'primary',
            'active' => 'success',
            'promoted' => 'warning',
            'transferred' => 'secondary',
            'graduated' => 'dark',
            'inactive' => 'danger',
            default => 'secondary',
        };
    }

    public function getClassNameAttribute(): ?string
    {
        return $this->schoolClass?->name;
    }

    public function getFullClassNameAttribute(): ?string
    {
        if (! $this->schoolClass) {
            return null;
        }

        return $this->schoolClass->name.($this->section ? ' - '.$this->section->name : '');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->dob?->age;
    }

    public function scopeActive($q)
    {
        return $q->whereIn('status', ['active', 'promoted']);
    }

    public function logActivity(string $type, string $title, ?string $description = null): void
    {
        $this->activities()->create([
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'user_id' => auth()->id(),
        ]);
    }
}
