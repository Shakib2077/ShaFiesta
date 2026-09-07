<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = ['employee_id', 'employee_type', 'month', 'basic_salary', 'allowance', 'bonus', 'deduction', 'advance', 'net_salary', 'payment_date', 'status'];
    protected $casts = ['basic_salary' => 'decimal:2', 'allowance' => 'decimal:2', 'bonus' => 'decimal:2', 'deduction' => 'decimal:2', 'advance' => 'decimal:2', 'net_salary' => 'decimal:2', 'payment_date' => 'date'];

    public function employee() {
        return $this->employee_type === 'teacher'
            ? $this->belongsTo(Teacher::class, 'employee_id')
            : $this->belongsTo(Staff::class, 'employee_id');
    }

    public function getEmployeeNameAttribute(): string {
        return $this->employee?->name ?? '—';
    }

    public function getStatusBadgeAttribute(): string {
        return match($this->status) { 'paid' => 'success', 'partial' => 'warning', default => 'info' };
    }

    public static function calculateNet(array $d): float {
        return ($d['basic_salary'] ?? 0) + ($d['allowance'] ?? 0) + ($d['bonus'] ?? 0) - ($d['deduction'] ?? 0) - ($d['advance'] ?? 0);
    }
}
