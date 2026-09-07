<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingRuleItem extends Model
{
    protected $fillable = [
        'grading_rule_id', 'min_pct', 'max_pct', 'grade_letter',
        'grade_point', 'description', 'sort_order',
    ];

    protected $casts = [
        'min_pct' => 'decimal:2',
        'max_pct' => 'decimal:2',
        'grade_point' => 'decimal:1',
        'sort_order' => 'integer',
    ];

    public function gradingRule(): BelongsTo
    {
        return $this->belongsTo(GradingRule::class);
    }
}
