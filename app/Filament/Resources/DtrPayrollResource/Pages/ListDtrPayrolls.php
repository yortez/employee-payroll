<?php

namespace App\Filament\Resources\DtrPayrollResource\Pages;

use App\Filament\Resources\DtrPayrollResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDtrPayrolls extends ListRecords
{
    protected static string $resource = DtrPayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
