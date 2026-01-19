<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Middleware\JwtProductsMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar todas las rutas de tu API.
| Estas rutas están bajo el prefijo "/api" automáticamente.
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login', [AuthController::class, 'login']);
// Route::post('logout', [AuthController::class, 'logout']);
// Route::post('me', [AuthController::class, 'me']);
// Rutas de ejemplo para productos
Route::middleware(JwtProductsMiddleware::class)->group(function () {
    Route::apiResource('products', ProductController::class);
});
