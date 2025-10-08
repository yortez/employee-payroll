<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Set;

class Payroll extends Model
{

    protected $casts = [
        'from' => 'date',
        'to' => 'date',
        'release_date' => 'date',
        'amount' => 'decimal:2',
        'total_overtime' => 'decimal:2',
        'base_pay' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'total_hours' => 'decimal:2',
        'holiday_pay' => 'decimal:2',
    ];
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function dtrPayrolls()
    {
        return $this->hasMany(DtrPayroll::class);
    }
    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }
}
