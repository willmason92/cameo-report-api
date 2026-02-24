<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Reports\WorkTaskResolutionReportController;

Route::prefix('reports')->group(function () {
    Route::get(
        '/work-tasks/resolutions',
        WorkTaskResolutionReportController::class
    );
});