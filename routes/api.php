<?php

use App\Http\Controllers\Api\CvApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Les CV contiennent des informations personnelles : accès par jeton Sanctum.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cvs', [CvApiController::class, 'index']);
    Route::get('/cvs/{id}', [CvApiController::class, 'show'])->whereNumber('id');
});
