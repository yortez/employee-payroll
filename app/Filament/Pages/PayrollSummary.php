<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Payroll;
use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Filament\Forms\Components\Section;

class PayrollSummary extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.payroll-summary';
    protected static ?string $navigationLabel = 'Payroll Summary';
    protected static ?string $title = '';
    protected static ?string $slug = 'payroll-summary';

    public ?array $data = [];
    public $payrollData = [];
    public $totalGrossPay = 0;
    public $totalNetPay = 0;
    public $totalDeductions = 0;
    public $totalSSS = 0;
    public $totalPhilhealth = 0;
    public $totalHdmf = 0;
    public $totalOtherDeductions = 0;

    public function mount(): void
    {
        $this->form->fill([
            'from_date' => now()->startOfMonth(),
            'to_date' => now()->endOfMonth(),
        ]);
        $this->loadPayrollData();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                DatePicker::make('from_date')
                    ->label('From Date')
                    ->required()
                    ->native(false)
                    ->displayFormat('Y-m-d')
                    ->reactive()
                    ->afterStateUpdated(fn() => $this->loadPayrollData()),

                DatePicker::make('to_date')
                    ->label('To Date')
                    ->required()
                    ->native(false)
                    ->displayFormat('Y-m-d')
                    ->afterOrEqual('from_date')
                    ->reactive()
                    ->afterStateUpdated(fn() => $this->loadPayrollData()),
            ])->columns(2)


            ->statePath('data');
    }

    public function loadPayrollData(): void
    {
        $fromDate = $this->data['from_date'] ?? now()->startOfMonth();
        $toDate = $this->data['to_date'] ?? now()->endOfMonth();

        // Convert to Carbon instances if they're strings
        $fromDate = Carbon::parse($fromDate);
        $toDate = Carbon::parse($toDate);

        $this->payrollData = Payroll::with(['employee', 'deductions'])
            ->where(function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('from', [$fromDate, $toDate])
                    ->orWhereBetween('to', [$fromDate, $toDate])
                    ->orWhere(function ($q) use ($fromDate, $toDate) {
                        $q->where('from', '<=', $fromDate)
                            ->where('to', '>=', $toDate);
                    });
            })
            ->orderBy('from', 'desc')
            ->get()
            ->map(function ($payroll) {
                $totalDeductions = $payroll->deductions->sum('amount');
                $netPay = $payroll->amount - $totalDeductions;

                // Format period display
                $fromFormatted = $payroll->from instanceof \Carbon\Carbon
                    ? $payroll->from->format('Y-m-d')
                    : Carbon::parse($payroll->from)->format('Y-m-d');

                $toFormatted = $payroll->to instanceof \Carbon\Carbon
                    ? $payroll->to->format('Y-m-d')
                    : Carbon::parse($payroll->to)->format('Y-m-d');

                // Format release date
                $releaseFormatted = $payroll->release_date
                    ? ($payroll->release_date instanceof \Carbon\Carbon
                        ? $payroll->release_date->format('Y-m-d')
                        : Carbon::parse($payroll->release_date)->format('Y-m-d'))
                    : 'Pending';

                // Categorize deductions based on description
                $sss = $payroll->deductions->filter(function ($deduction) {
                    return stripos($deduction->description ?? '', 'sss') !== false;
                })->sum('amount');

                $philhealth = $payroll->deductions->filter(function ($deduction) {
                    return stripos($deduction->description ?? '', 'philhealth') !== false;
                })->sum('amount');

                $hdmf = $payroll->deductions->filter(function ($deduction) {
                    return stripos($deduction->description ?? '', 'hdmf') !== false
                        || stripos($deduction->description ?? '', 'pag-ibig') !== false;
                })->sum('amount');

                $otherDeductions = $payroll->deductions->filter(function ($deduction) {
                    $description = strtolower($deduction->description ?? '');
                    return stripos($description, 'sss') === false
                        && stripos($description, 'philhealth') === false
                        && stripos($description, 'hdmf') === false
                        && stripos($description, 'pag-ibig') === false;
                })->sum('amount');


                return [
                    'id' => $payroll->id,
                    'employee_name' => $payroll->employee->name ?? 'N/A',
                    'period' => $fromFormatted . ' to ' . $toFormatted,
                    'total_hours' => $payroll->total_hours ?? 0,
                    'base_pay' => $payroll->base_pay ?? 0,
                    'overtime_hours' => $payroll->total_overtime ?? 0,
                    'overtime_pay' => $payroll->overtime_pay ?? 0,
                    'holiday_pay' => $payroll->holiday_pay ?? 0,
                    'gross_pay' => $payroll->base_pay + $payroll->overtime_pay + $payroll->holiday_pay,

                    'total_deductions' => $totalDeductions,
                    'net_pay' => $payroll->base_pay + $payroll->overtime_pay + $payroll->holiday_pay - $totalDeductions,
                    'sss' => $sss,
                    'philhealth' => $philhealth,
                    'hdmf' => $hdmf,
                    'other_deductions' => $otherDeductions,
                    'release_date' => $releaseFormatted,
                ];
            });

        $payrollCollection = collect($this->payrollData);
        $this->totalGrossPay = $payrollCollection->sum('gross_pay');
        $this->totalNetPay = $payrollCollection->sum('net_pay');
        $this->totalDeductions = $payrollCollection->sum('total_deductions');
        $this->totalSSS = $payrollCollection->sum('sss');
        $this->totalPhilhealth = $payrollCollection->sum('philhealth');
        $this->totalHdmf = $payrollCollection->sum('hdmf');
        $this->totalOtherDeductions = $payrollCollection->sum('other_deductions');
    }

    public function updatedData(): void
    {
        $this->loadPayrollData();
    }
}
