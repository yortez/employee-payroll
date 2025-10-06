<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DtrPayroll;
use App\Models\Employee;
use App\Models\Deduction;

class Payroll extends Component
{
    public $dtrPayrolls;
    public $employee;
    public $deductions;

    public function mount($employeeId = null)
    {
        // Fetch DtrPayrolls related to the given employee, or all if no ID is provided
        $this->dtrPayrolls = $employeeId
            ? DtrPayroll::whereHas('payroll', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })->get()
            : DtrPayroll::all();
        // Fetch the employee record
        $this->employee = $employeeId
            ? Employee::find($employeeId)
            : null;
        // Fetch Deductions related to the given employee, or all if no ID is provided
        $this->deductions = $employeeId
            ? Deduction::whereHas('payroll', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })->get()
            : Deduction::all();
    }

    public function render()
    {
        return view('livewire.payroll', [
            'dtrPayrolls' => $this->dtrPayrolls,
            'employee' => $this->employee,
        ]);
    }
}
