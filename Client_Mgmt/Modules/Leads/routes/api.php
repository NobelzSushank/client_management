<?php

use Illuminate\Support\Facades\Route;
use Modules\Leads\Http\Controllers\LeadController;

Route::middleware(['auth:api'])->group(function () {
    Route::resource('leads', LeadController::class);
});
