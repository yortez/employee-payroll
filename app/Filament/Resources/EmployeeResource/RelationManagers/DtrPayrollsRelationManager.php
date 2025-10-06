<?php

namespace App\Filament\Resources\EmployeeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DtrPayrollsRelationManager extends RelationManager
{
    protected static string $relationship = 'payrolls';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('dtrPayrolls.date')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.shift')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.time_in')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.time_in_break')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.time_out_break')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.time_out')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.break_hours')
                    ->listWithLineBreaks(),
                Tables\Columns\TextColumn::make('dtrPayrolls.hours')
                    ->listWithLineBreaks(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
