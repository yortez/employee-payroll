<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayrollResource\Pages;
use App\Filament\Resources\PayrollResource\RelationManagers;
use App\Models\Payroll;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Carbon\Carbon;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Tabs;
use Illuminate\Support\HtmlString;

class PayrollResource extends Resource
{
    protected static ?string $model = Payroll::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Group::make(
                    [
                        Forms\Components\Section::make('Payroll Details')
                            ->schema([
                                Forms\Components\DatePicker::make('release_date')
                                    ->required()
                                    ->columnSpanFull(),
                                Forms\Components\DatePicker::make('from')
                                    ->required(),
                                Forms\Components\DatePicker::make('to')
                                    ->required(),
                                Forms\Components\Select::make('employee_id')
                                    ->required()
                                    ->relationship('employee', 'name')
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')
                                            ->required(),
                                        Forms\Components\Select::make('position')
                                            ->options([
                                                'Staff' => 'Staff',
                                                'Electrician' => 'Electrician',
                                            ])
                                            ->required(),
                                        Forms\Components\Select::make('department')
                                            ->options([
                                                'Kitchen' => 'Kitchen',
                                                'Dining' => 'Dining',
                                                'Restaurant' => 'Restaurant',
                                            ])
                                            ->required(),
                                        Forms\Components\TextInput::make('rate')
                                            ->default(53.75)
                                            ->required()
                                            ->numeric(),
                                    ])
                                    ->editOptionForm([
                                        Forms\Components\TextInput::make('name')->required(),
                                        Forms\Components\TextInput::make('position')->required(),
                                        Forms\Components\TextInput::make('department')->required(),
                                        Forms\Components\TextInput::make('rate')->numeric()->required(),
                                    ])
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        $employee = Employee::find($state);
                                        if ($employee) {
                                            $set('rate', number_format($employee->rate, 2));
                                        }
                                    })
                                    ->columnSpanFull(),

                            ])
                            ->columnSpan(2)
                            ->columns(2),
                        Forms\Components\Section::make('Summary')
                            ->schema([

                                Forms\Components\Placeholder::make('')
                                    ->label('Salary')

                                    ->content(function (Get $get) {
                                        return new HtmlString(
                                            'Base pay ' . '---------' . ' ₱' . number_format(($get('base_pay') ?? 0), 2)  . '<br>' .
                                                'Overtime pay ' . '-------' . ' ₱' . number_format(($get('overtime_pay') ?? 0), 2)  . '<br>' .
                                                'Holiday pay ' . '--------' . ' ₱' . number_format(($get('holiday_pay') ?? 0), 2)
                                        );
                                    })
                                    ->columnSpanFull()
                                    ->extraAttributes(attributes: [
                                        'class' => 'text-right font-bold text-lg leading-tight flex justify-end justify-content-space-evenly',
                                        'style' => 'margin:0; padding:0;',
                                    ])
                                    ->columns(2),
                                Forms\Components\Placeholder::make('')
                                    ->label('Gross Pay')
                                    ->content(function (Get $get) {
                                        return new HtmlString(
                                            ' ₱' . number_format(($get('base_pay') + $get('overtime_pay') + $get('holiday_pay') ?? 0), 2)
                                        );
                                    })
                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'class' => 'text-right font-bold text-lg leading-tight',
                                        'style' => 'margin:0; padding:0;',
                                    ]),
                                Forms\Components\Placeholder::make('')
                                    ->label('Deduction')
                                    ->content(function (Get $get) {
                                        return new HtmlString(
                                            ' ₱' . number_format(($get('total_deductions') ?? 0), 2)
                                        );
                                    })
                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'class' => 'text-right font-bold text-lg leading-tight',
                                        'style' => 'margin:0; padding:0;',
                                    ]),

                                Forms\Components\Placeholder::make('')
                                    ->label('Total Pay')
                                    ->content(function (Get $get) {
                                        return new HtmlString(
                                            '₱' . number_format(($get('amount') ?? 0), 2)
                                        );
                                    })
                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'class' => 'text-right font-bold text-xl leading-tight',
                                        'style' => 'margin:0; padding:0;',
                                    ]),
                            ])
                            ->columnSpan(1),







                    ]
                )
                    ->columnSpanFull()
                    ->columns(3),

                Tabs::make()
                    ->tabs([
                        Tabs\Tab::make('Daily Time Record')




                            ->schema([
                                Repeater::make('dtrPayrolls')
                                    ->label('')
                                    ->extraItemActions([
                                        Forms\Components\Actions\Action::make('add')
                                            ->keyBindings(['ctrl+enter'])

                                    ])
                                    ->relationship()
                                    ->schema([
                                        Forms\Components\DatePicker::make('date')
                                            ->displayFormat('F d, Y')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(Set $set, Get $get) => self::updateHours($set, $get))
                                            ->required(),

                                        Forms\Components\Group::make([

                                            Forms\Components\Radio::make('shift')
                                                ->options([
                                                    'opener' => 'Opener',
                                                    'opener-lb' => 'Opener - LB',
                                                    'closer' => 'Closer',
                                                    'overtime' => 'Overtime',
                                                    'rest day' => 'Rest Day',
                                                    'absent' => 'Absent',
                                                ])
                                                ->live()
                                                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                                    if ($state === 'opener') {
                                                        $set('time_in', '10:00');
                                                        $set('time_out_break', '14:00');
                                                        $set('time_in_break', '16:00');
                                                        $set('time_out', '20:00');
                                                    } elseif ($state === 'opener-lb') {
                                                        $set('time_in', '10:00');
                                                        $set('time_out_break', '13:00');
                                                        $set('time_in_break', '17:00');
                                                        $set('time_out', '22:00');
                                                    } elseif ($state === 'closer') {
                                                        $set('time_in', '12:00');
                                                        $set('time_out_break', '16:00');
                                                        $set('time_in_break', '18:00');
                                                        $set('time_out', '22:00');
                                                    } elseif ($state === 'overtime') {
                                                        $set('time_in', null);
                                                        $set('time_out_break', null);
                                                        $set('time_in_break', null);
                                                        $set('time_out', null);
                                                    }
                                                    self::updateHours($set, $get);
                                                })
                                                ->dehydrated(),

                                            Forms\Components\Group::make([
                                                Forms\Components\Radio::make('type')
                                                    ->options([
                                                        'regular' => 'Regular',
                                                        'special holiday' => 'Special Holiday',
                                                        'legal holiday' => 'Legal Holiday',
                                                    ])
                                                    ->default('regular'),

                                            ])->columns(2)
                                                ->columnSpan(2)
                                        ])->columns(3),

                                        Forms\Components\TimePicker::make('time_in')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(Set $set, Get $get) => self::updateHours($set, $get))
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent'),

                                        Forms\Components\TimePicker::make('time_out_break')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(Set $set, Get $get) => self::updateHours($set, $get))
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent' || $get('shift') === 'overtime'),
                                        Forms\Components\TimePicker::make('time_in_break')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(Set $set, Get $get) => self::updateHours($set, $get))
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent' || $get('shift') === 'overtime'),
                                        Forms\Components\TimePicker::make('time_out')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn(Set $set, Get $get) => self::updateHours($set, $get))
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent'),

                                        Forms\Components\TextInput::make('hours')
                                            ->suffixAction(
                                                Action::make('getHours')
                                                    ->icon('heroicon-m-check')
                                                    ->action(function ($state, Set $set, Get $get) {
                                                        self::updateHours($set, $get);
                                                    })
                                            )
                                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                                self::updateAmount($state, $set, $get);
                                            })
                                            ->numeric()
                                            ->readOnly()
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent'),

                                        Forms\Components\TextInput::make('break_hours')
                                            ->numeric()
                                            ->readOnly()
                                            ->hidden(fn(Get $get) => $get('shift') === 'rest day' || $get('shift') === 'absent' || $get('shift') === 'overtime'),
                                    ])
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        self::updateAmount($state, $set, $get);
                                    })

                                    ->collapsed()
                                    ->collapsible()
                                    ->itemLabel(
                                        fn(array $state): ?string =>
                                        isset($state['date'], $state['shift'])
                                            ? "{$state['date']} - " . ucfirst($state['shift']) . ' - ' . ucfirst($state['type']) . ' ' . ucfirst($state['hours'])
                                            : 'New Record'
                                    )
                                    ->addActionLabel('Add Record'),


                            ])->columns(2)
                            ->columnSpanFull(),
                        Tabs\Tab::make('Salary Deduction')
                            ->schema([
                                Repeater::make('deductions')
                                    ->relationship()
                                    ->label('')
                                    ->schema([
                                        Forms\Components\DatePicker::make('date'),
                                        Forms\Components\Textarea::make('description')
                                            ->required(),
                                        Forms\Components\TextInput::make('amount')
                                            ->required()
                                            ->default(0)
                                            ->numeric()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                                $set('total_deductions', number_format(collect($get('deductions'))->sum('amount'), 2));
                                            }),
                                    ])
                                    ->collapsed()
                                    ->collapsible()
                                    ->itemLabel(
                                        fn(array $state): ?string =>
                                        isset($state['date'], $state['description'])
                                            ? "{$state['date']} - " . ucfirst($state['description']) . ' - ' . $state['amount']
                                            : 'New Record'
                                    )->addActionLabel('Add Record')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $set('total_deductions', number_format(collect($get('deductions'))->sum('amount'), 2));
                                        self::updateAmount($state, $set, $get);
                                    })
                                    ->columns(1)
                                    ->columnSpanFull()
                            ])->columns(2)
                            ->columnSpanFull(),
                        Tabs\Tab::make('Computaion')
                            ->schema([

                                Forms\Components\TextInput::make('rate')
                                    ->numeric()
                                    ->disabled()
                                    ->readOnly()
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('total_hours')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true), // ensure it persists

                                Forms\Components\TextInput::make('base_pay')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),

                                Forms\Components\TextInput::make('total_overtime')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),

                                Forms\Components\TextInput::make('overtime_pay')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),
                                Forms\Components\TextInput::make('total_holiday')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),
                                Forms\Components\TextInput::make('holiday_pay')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),


                                Forms\Components\TextInput::make('total_deductions')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(true),
                                Forms\Components\TextInput::make('amount')
                                    ->label('Total Pay')
                                    ->required()
                                    ->numeric()
                                    ->default(0.00)
                                    ->readOnly()
                                    ->dehydrated(true) // this one is critical
                            ])
                            ->hidden(fn() => false) // you can conditionally hide
                            ->columns(2)

                    ])->columnSpanFull(),



            ])->columns(4);
    }


    private static function updateHours(Set $set, Get $get): void
    {
        $timeIn = $get('time_in');
        $timeOut = $get('time_out');
        $timeInBreak = $get('time_in_break');
        $timeOutBreak = $get('time_out_break');

        if ($get('shift') === 'overtime') {
            $timeIn = Carbon::parse($timeIn);
            $timeOut = Carbon::parse($timeOut);
            $timeInBreak = Carbon::parse(null);
            $timeOutBreak = Carbon::parse(null);

            $hoursWorked = ((abs($timeOut->diffInMinutes($timeIn))) / 60);
            $set('hours', number_format($hoursWorked, 2));
        } elseif ($get('type') === 'special holiday') {
            $timeIn = Carbon::parse($timeIn);
            $timeOut = Carbon::parse($timeOut);
            $timeInBreak = Carbon::parse($timeInBreak);
            $timeOutBreak = Carbon::parse($timeOutBreak);

            $breakHours = (abs($timeInBreak->diffInMinutes($timeOutBreak))) / 60;
            $set('break_hours', number_format($breakHours, 2));

            $hoursWorked = ((abs($timeOut->diffInMinutes($timeIn))) / 60) - $breakHours;
            $set('hours', number_format($hoursWorked, 2));
        } elseif ($timeIn && $timeOut && $timeInBreak && $timeOutBreak) {
            $timeIn = Carbon::parse($timeIn);
            $timeOut = Carbon::parse($timeOut);
            $timeInBreak = Carbon::parse($timeInBreak);
            $timeOutBreak = Carbon::parse($timeOutBreak);

            $breakHours = (abs($timeInBreak->diffInMinutes($timeOutBreak))) / 60;
            $set('break_hours', number_format($breakHours, 2));

            $hoursWorked = ((abs($timeOut->diffInMinutes($timeIn))) / 60) - $breakHours;
            $set('hours', number_format($hoursWorked, 2));
        }
    }

    private static function updateAmount($state, Set $set, Get $get): void
    {
        $totalHours = collect($get('dtrPayrolls'))->where('shift', '!=', 'overtime')->sum('hours');
        $totalHoursOT = collect($get('dtrPayrolls'))->where('shift', 'overtime')->sum('hours');
        $totalHoursSpecialHoliday = collect($get('dtrPayrolls'))->where('shift', '!=', 'overtime')->where('type', 'special holiday')->sum('hours');
        $totalHoursLegalHoliday = collect($get('dtrPayrolls'))->where('shift', '!=', 'overtime')->where('type', 'legal holiday')->sum('hours');

        $set('total_hours', number_format($totalHours, 2));
        $set('total_overtime', number_format($totalHoursOT, 2));
        $set('total_holiday', number_format($totalHoursSpecialHoliday + $totalHoursLegalHoliday, 2));



        $rate = (float) $get('rate');
        $totalHours = (float) $get('total_hours');
        // Calculate overtime hours for each type
        $dtrPayrolls = collect($get('dtrPayrolls'));
        $totalHoursOT = $dtrPayrolls->where('shift', 'overtime')->where('type', 'regular')->sum('hours');
        $totalHoursOTSpecial = $dtrPayrolls->where('shift', 'overtime')->where('type', 'special holiday')->sum('hours');
        $totalHoursOTLegal = $dtrPayrolls->where('shift', 'overtime')->where('type', 'legal holiday')->sum('hours');
        // Regular overtime
        $overtimePay = round(($rate * 1.25) * $totalHoursOT, 2);
        // Special holiday overtime
        $overtimePaySpecial = round(($rate * 1.69) * $totalHoursOTSpecial, 2 ?? 0);
        // Legal holiday overtime
        $overtimePayLegal = round(($rate * 2.60) * $totalHoursOTLegal, 2 ?? 0);

        $totalSpecialHolidayPay = round(($rate * 1.30 - $rate) * $totalHoursSpecialHoliday, 2 ?? 0);
        $totalLegalHolidayPay = round(($rate * 2.00 - $rate) * $totalHoursLegalHoliday, 2 ?? 0);

        $set('base_pay', round($rate * $totalHours, 2));
        // Total overtime pay
        $set('overtime_pay', $overtimePay + $overtimePaySpecial + $overtimePayLegal);

        $set('holiday_pay', round($totalSpecialHolidayPay + $totalLegalHolidayPay, 2));

        // Fetch total deductions (ensure this field exists and is set)
        $totalDeductions = (float) $get('total_deductions') ?? 0;

        // Compute net pay
        $grossPay = $get('base_pay') + $get('overtime_pay') + $get('holiday_pay');
        $netPay = round($grossPay - $totalDeductions, 2);

        $set('amount', $netPay);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('release_date')
                    ->label('Payroll Date')
                    ->date('F d, Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('from')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('to')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('employee.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Total Pay')
                    ->money('PHP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\Action::make('summary')
                    ->label('Payroll Summary')
                    ->icon('heroicon-o-document-text')
                    ->url(route('payrolls.view')) // Remove the $record parameter
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // Tables\Actions\Action::make('view')
                //     ->label('Payroll Details')
                //     ->icon('heroicon-o-eye')
                //     ->url(fn(Payroll $record) => route('payroll.livewire', $record))
                //     ->openUrlInNewTab(),
                Tables\Actions\Action::make('view')
                    ->label('Payroll New')
                    ->icon('heroicon-o-eye')
                    ->url(fn(Payroll $record) => route('payroll.view', $record))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListPayrolls::route('/'),
            'create' => Pages\CreatePayroll::route('/create'),
            'edit' => Pages\EditPayroll::route('/{record}/edit'),
        ];
    }
}