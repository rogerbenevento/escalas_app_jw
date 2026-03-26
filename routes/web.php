<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\IsoWeekRangeController;
use App\Http\Controllers\Web\MeetingRoleWebController;
use App\Http\Controllers\Web\PersonRestrictionWebController;
use App\Http\Controllers\Web\PersonWebController;
use App\Http\Controllers\Web\ScaleWebController;
use App\Http\Controllers\Web\ScheduleWebController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/painel');

Route::prefix('painel')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('people', PersonWebController::class);

    Route::resource('meeting-roles', MeetingRoleWebController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ]);

    Route::get('api/semana-datas', IsoWeekRangeController::class)->name('iso-week-range');

    Route::get('scale/generate', [ScaleWebController::class, 'create'])->name('scale.generate');
    Route::post('scale/generate', [ScaleWebController::class, 'store'])->name('scale.generate.store');

    Route::get('schedule', [ScheduleWebController::class, 'index'])->name('schedule.index');
    Route::post('schedule', [ScheduleWebController::class, 'lookup'])->name('schedule.lookup');
    Route::get('escala/{week}/{year}', [ScheduleWebController::class, 'show'])->name('schedule.show');

    Route::get('restrictions', [PersonRestrictionWebController::class, 'index'])->name('restrictions.index');
    Route::post('restrictions', [PersonRestrictionWebController::class, 'store'])->name('restrictions.store');
    Route::delete('restrictions/{restriction}', [PersonRestrictionWebController::class, 'destroy'])->name('restrictions.destroy');
});
