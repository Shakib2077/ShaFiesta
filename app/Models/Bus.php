<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bus extends Model
{
    protected $fillable = ['bus_number', 'driver_name', 'driver_phone', 'route', 'pickup_points', 'monthly_fee', 'is_active'];
    protected $casts = ['monthly_fee' => 'decimal:2', 'is_active' => 'boolean'];

    public function students(): BelongsToMany {
        return $this->belongsToMany(Student::class, 'bus_assignments');
    }
}
