<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\SkpdController;
use App\Http\Controllers\UkerController;
use App\Http\Controllers\PegawaiController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

Route::post('/register', function(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|string|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return response()->json($user);
});

Route::post('/login', function(Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid login'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('jabatan')->group(function () {
        Route::get('/', [JabatanController::class, 'index']);
        Route::post('/save', [JabatanController::class, 'store']);
        Route::get('/detail/{id}', [JabatanController::class, 'show']);
        Route::delete('/delete/{id}', [JabatanController::class, 'destroy']);
        Route::post('update/{id}',[JabatanController::class,'update']);
    });
    
    Route::prefix('skpd')->group(function () {
        Route::get('/', [SkpdController::class, 'index']);
        Route::post('/save', [SkpdController::class, 'store']);
        Route::get('/detail/{id}', [SkpdController::class, 'show']);
        Route::delete('/delete/{id}', [SkpdController::class, 'destroy']);
        Route::post('update/{id}',[SkpdController::class,'update']);
    });

    Route::prefix('unitkerja')->group(function () {
        Route::get('/', [UkerController::class, 'index']);
        Route::post('/save', [UkerController::class, 'store']);
        Route::get('/detail/{id}', [UkerController::class, 'show']);
        Route::delete('/delete/{id}', [UkerController::class, 'destroy']);
        Route::post('update/{id}',[UkerController::class,'update']);
    });

    Route::prefix('pegawai')->group(function () {
        Route::get('/', [PegawaiController::class, 'index']);
        Route::post('/save', [PegawaiController::class, 'store']);
        Route::get('/detail/{id}', [PegawaiController::class, 'show']);
        Route::delete('/delete/{id}', [PegawaiController::class, 'destroy']);
        Route::post('update/{id}',[PegawaiController::class,'update']);
    });
});

