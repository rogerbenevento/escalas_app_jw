<?php

use App\Http\Controllers\GenerateScaleController;
use App\Http\Controllers\MeetingRoleController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::post('/people', [PersonController::class, 'store']);
Route::get('/people', [PersonController::class, 'index']);

Route::post('/meeting-roles', [MeetingRoleController::class, 'store']);
Route::get('/meeting-roles', [MeetingRoleController::class, 'index']);

Route::post('/generate-scale', [GenerateScaleController::class, 'store']);

Route::get('/schedule/{week}/{year}', [ScheduleController::class, 'show']);
