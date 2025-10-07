<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollSummaryController extends Controller
{
    protected static string $view = 'filament.pages.general-journal';

    public $payrolls;

    public function mount()
    {
        $this->payrolls = Payroll::all();
    }
}
