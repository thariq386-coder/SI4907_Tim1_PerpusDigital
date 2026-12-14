
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FasilitasAreaController;

// Login tanpa token
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

// Route user
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API fasilitas area
Route::prefix('v1')->group(function () {

    // Tanpa token
    Route::get('/fasilitas-area/ketersediaan', [FasilitasAreaController::class, 'ketersediaan']);

    Route::apiResource('fasilitas-area', FasilitasAreaController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('api.logout');

        // Admin dan member boleh update
        Route::put('/fasilitas-area/{fasilitas_area}', [FasilitasAreaController::class, 'update'])
            ->middleware(['role:admin,member', 'can:update,fasilitas_area']);

        // Hanya admin boleh delete
        Route::delete('/fasilitas-area/{fasilitas_area}', [FasilitasAreaController::class, 'destroy'])
            ->middleware(['role:admin', 'can:delete,fasilitas_area']);

    });

});
