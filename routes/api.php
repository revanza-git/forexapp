<?php

use App\Http\Controllers\ExportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded from bootstrap/app.php, prefixed with "/api" and
| assigned the "api" middleware group.
|
*/

// Route::get('export', [ExportController::class, 'export']);
Route::post('fetchohlcs', [ExportController::class, 'getLatestOhlcs']);

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
