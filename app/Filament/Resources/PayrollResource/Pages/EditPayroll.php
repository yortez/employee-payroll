<?php

namespace App\Filament\Resources\PayrollResource\Pages;

use App\Filament\Resources\PayrollResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPayroll extends EditRecord
{
    protected static string $resource = PayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    // In your PayrollResource/Pages/EditPayroll.php
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['employee_id'])) {
            $employee = \App\Models\Employee::find($data['employee_id']);
            if ($employee) {
                $data['rate'] = number_format($employee->rate, 2);
            }
        }

        return $data;
    }
}
