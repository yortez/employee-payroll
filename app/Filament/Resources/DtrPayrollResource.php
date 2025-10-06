<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DtrPayrollResource\Pages;
use App\Filament\Resources\DtrPayrollResource\RelationManagers;
use App\Models\DtrPayroll;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DtrPayrollResource extends Resource
{
    protected static ?string $model = DtrPayroll::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('payroll_id')
                    ->required()
                    ->numeric(),
                Forms\Components\DatePicker::make('date'),
                Forms\Components\DatePicker::make('time_in'),
                Forms\Components\DatePicker::make('time_out_break'),
                Forms\Components\DatePicker::make('time_in_break'),
                Forms\Components\DatePicker::make('time_out'),
                Forms\Components\TextInput::make('hours')
                    ->numeric(),
                Forms\Components\TextInput::make('break_hours')
                    ->numeric(),
                Forms\Components\TextInput::make('shift'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payroll_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time_in')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time_out_break')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time_in_break')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time_out')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('break_hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('shift')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDtrPayrolls::route('/'),
            'create' => Pages\CreateDtrPayroll::route('/create'),
            'edit' => Pages\EditDtrPayroll::route('/{record}/edit'),
        ];
    }
}
