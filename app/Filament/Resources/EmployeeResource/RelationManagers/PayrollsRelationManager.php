<?php

namespace App\Filament\Resources\EmployeeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\DatePicker as InfolistDatePicker;
use App\Models\Payroll;

class PayrollsRelationManager extends RelationManager
{
    protected static string $relationship = 'payrolls';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TableRepeater::make('DTR')
                    ->relationship('dtrPayrolls')
                    ->schema([
                        Forms\Components\DatePicker::make('date'),
                        Forms\Components\TextInput::make('shift'),
                        Forms\Components\TimePicker::make('time_in')
                            ->seconds(false) // 👈 hide seconds
                            ->displayFormat('h:i A') // 👈 how it looks in the UI (12-hour with AM/PM)
                            ->format('H:i'), // 👈 how it’s saved in the DB (24-hour clean format)

                        Forms\Components\TimePicker::make('time_out_break')
                            ->seconds(false) // 👈 hide seconds
                            ->displayFormat('h:i A') // 👈 how it looks in the UI (12-hour with AM/PM)
                            ->format('H:i'), // 👈 how it’s saved in the DB (24-hour clean format)
                        Forms\Components\TimePicker::make('time_in_break')
                            ->seconds(false) // 👈 hide seconds
                            ->displayFormat('h:i A') // 👈 how it looks in the UI (12-hour with AM/PM)
                            ->format('H:i'), // 👈 how it’s saved in the DB (24-hour clean format)
                        Forms\Components\TimePicker::make('time_out')
                            ->seconds(false) // 👈 hide seconds
                            ->displayFormat('h:i A') // 👈 how it looks in the UI (12-hour with AM/PM)
                            ->format('H:i'), // 👈 how it’s saved in the DB (24-hour clean format)
                        Forms\Components\TextInput::make('break_hours')
                            ->label('Break'),
                        Forms\Components\TextInput::make('hours')
                            ->label('Total Hours'),
                    ])
                    ->columnSpan('full')
                    ->colStyles([
                        'date' => 'width: 135px;',
                        'shift' => 'width: 80px;',
                        'time_in' => 'width: 135px;',
                        'time_out_break' => 'width: 135px;',
                        'time_in_break' => 'width: 135px;',
                        'time_out' => 'width: 135px;',
                        'break_hours' => 'width: 100px;',
                        'hours' => 'width: 135px;',

                    ]),



            ]);
    }


    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('release_date')
            ->columns([
                Tables\Columns\TextColumn::make('release_date')
                    ->label('Payroll Date')
                    ->date('F d, Y'),
                Tables\Columns\TextColumn::make('from')
                    ->label('From'),
                Tables\Columns\TextColumn::make('to')
                    ->label('To'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('PHP')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('view')
                        ->label('Payroll New')
                        ->icon('heroicon-o-eye')
                        ->url(fn(Payroll $record) => route('payroll.view', $record))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('print')
                        ->label('Print Payroll')
                        ->icon('heroicon-o-printer')
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('edit')
                        ->label('Edit')
                        ->icon('heroicon-o-pencil')
                        ->url(fn($record) => url("/admin/payrolls/{$record->id}/edit"))
                        ->openUrlInNewTab(),
                ])
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
