<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;

Route::get('/calendar', [CalendarController::class, 'show'])->name('calendar.show');
Route::get('/', fn() => redirect()->route('calendar.show'));
