<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout']);
Route::get('me', [AuthController::class, 'me']);

Route::get('lokasis', [MasterController::class, 'indexLokasis']);
Route::post('lokasis', [MasterController::class, 'storeLokasi']);
Route::get('pemeliharaans', [MasterController::class, 'indexPemeliharaans']);
Route::post('pemeliharaans', [MasterController::class, 'storePemeliharaan']);
Route::get('bidangs', [MasterController::class, 'indexBidangs']);
Route::post('bidangs', [MasterController::class, 'storeBidang']);


use App\Http\Controllers\Api\InteractionController;

Route::get('reports', [ReportController::class, 'index']);
Route::get('reports/{id}', [ReportController::class, 'show']);
Route::post('reports', [ReportController::class, 'store']);

// Interaksi postingan & update status
Route::middleware('auth:sanctum')->group(function () {
	Route::post('like', [InteractionController::class, 'like']);
	Route::post('unlike', [InteractionController::class, 'unlike']);
	Route::post('comment', [InteractionController::class, 'comment']);
	Route::post('rating', [InteractionController::class, 'rating']);
	Route::patch('reports/{id}/status', [ReportController::class, 'updateStatus']);
	Route::get('reports/filter/tab', [ReportController::class, 'filterTab']);
});
