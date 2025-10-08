<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GymController;
use App\Http\Controllers\FitpanelUserController;
use App\Http\Controllers\WorkoutHistoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/gyms', [GymController::class, 'index']);
Route::get('/users_by_gym/{gym_id}', [FitpanelUserController::class, 'usersByGym']);
Route::get('/treino_historico/{clientId}', [WorkoutHistoryController::class, 'index']);
