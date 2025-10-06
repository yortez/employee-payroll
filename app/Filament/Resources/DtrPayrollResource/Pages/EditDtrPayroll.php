<?php

namespace App\Filament\Resources\DtrPayrollResource\Pages;

use App\Filament\Resources\DtrPayrollResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDtrPayroll extends EditRecord
{
    protected static string $resource = DtrPayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
