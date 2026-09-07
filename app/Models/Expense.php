<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['date', 'category', 'title', 'amount', 'description', 'attachment', 'created_by'];
    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];

    const CATEGORIES = ['salary' => 'Salary', 'electricity' => 'Electricity', 'internet' => 'Internet', 'maintenance' => 'Maintenance', 'stationery' => 'Stationery', 'transport' => 'Transport', 'events' => 'Events', 'other' => 'Other'];
}
