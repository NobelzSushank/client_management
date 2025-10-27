<?php

use Illuminate\Support\Facades\Route;
use Modules\Clients\Http\Controllers\ClientController;
use Modules\Clients\Http\Controllers\ClientImportController;

Route::middleware(['auth:api'])->group(function () {
    Route::resource('clients', ClientController::class);
    Route::post('clients/import-csv', [ClientImportController::class, 'upload']);
});
