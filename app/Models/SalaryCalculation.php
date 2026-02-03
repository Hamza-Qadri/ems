<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SalaryCalculation extends Model
{
    protected $fillable = [
        'staff_id',
        'month',
        'year',
        'basic_salary',
        'allowances',
        'deductions',
        'total_salary',
        'status',
        'forwarded_to_accountant_at',
        'forwarded_by',
        'notes',
    ];

    protected $casts = [
        'forwarded_to_accountant_at' => 'datetime',
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'total_salary' => 'decimal:2',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function forwardedBy()
    {
        return $this->belongsTo(User::class, 'forwarded_by');
    }
}
