<?php

use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\UserProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
|
| Rotas que não exigem autenticação, como registro e login.
|
*/

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::get('/', function () {
    return response('Hello, Laravel!', 200);
});

Route::post('/barber', [BarberController::class, 'store']);
Route::get('/barber', [BarberController::class, 'index']);


/*
|--------------------------------------------------------------------------
| Rotas Protegidas
|--------------------------------------------------------------------------
|
| Rotas que só podem ser acessadas por usuários autenticados com um token.
|
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/users', [UserController::class, 'index']);

    Route::apiResource('/services', ServiceController::class);

    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments', [AppointmentController::class, 'index']);

});