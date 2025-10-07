<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Payroll;

class PayrollSummary extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.payroll-summary';

    public $payroll;

    // Display the payroll summary
    public function mount(Payroll $record): void
    {
        $this->payroll = Payroll::all();
    }
}
