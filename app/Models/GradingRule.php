<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradingRule extends Model
{
    protected $fillable = ['academic_year_id', 'name', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(GradingRuleItem::class)->orderByDesc('min_pct');
    }

    public function getGradeForPercentage(float $pct): ?array
    {
        $item = $this->items()
            ->where('min_pct', '<=', $pct)
            ->where('max_pct', '>=', $pct)
            ->first();

        return $item ? [
            'letter' => $item->grade_letter,
            'point' => $item->grade_point,
            'description' => $item->description,
        ] : null;
    }

    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->first();
    }
}
