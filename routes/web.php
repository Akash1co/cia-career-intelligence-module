<?php

use Illuminate\Support\Facades\Route;
use Cynaris\CareerIntelligence\Http\Controllers\CareerController;

Route::middleware(['web'])
    ->prefix(config('cia-career.route_prefix', 'career-intelligence'))
    ->group(function () {
        Route::get('/', [CareerController::class, 'index'])->name('cia-career.index');
        Route::post('/analyze', [CareerController::class, 'analyze'])->name('cia-career.analyze');
    });
