<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Payroll;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollSummaryController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/payroll/{payroll}/view', [PayrollController::class, 'view'])
    ->name('payroll.view');

Route::get('/payrolls/view', [PayrollSummaryController::class, 'view'])->name('payrolls.view');
