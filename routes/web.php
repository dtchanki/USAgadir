<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\ReportsChartController;

Route::middleware(['auth'])->get(
    '/admin/reports/charts/attendance',
    [ReportsChartController::class, 'attendance']
)->name('admin.reports.charts.attendance');
Route::get('/admin/events-json', function () {
    return app(\App\Filament\Pages\OurPlanning::class)->getEvents();
});
