<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Payroll;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/payroll/{employee?}', Payroll::class)->name('payroll.livewire');
