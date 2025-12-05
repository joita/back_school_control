<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\EstudianteController;
use App\Http\Controllers\API\DocentesController;
use App\Http\Controllers\API\GradosController;
use App\Http\Controllers\API\NivelesController;
use App\Http\Controllers\API\MateriasController;
use App\Http\Controllers\API\PlanesController;
use App\Http\Controllers\API\EmpresasController;
use App\Models\User;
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

Route::post('/tokens/create', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    if (! $user /*|| ! Hash::check($request->password, $user->password)*/) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    $token = $user->createToken($request->token_name);
    return ['access_token' => $token->plainTextToken];
});

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('estudiantes', EstudianteController::class);
    Route::apiResource('docentes', DocentesController::class);
    Route::apiResource('grados', GradosController::class);
    Route::apiResource('niveles', NivelesController::class);
    Route::apiResource('materias', MateriasController::class);
    Route::apiResource('planes', PlanesController::class);
    Route::apiResource('empresas', EmpresasController::class);
});
