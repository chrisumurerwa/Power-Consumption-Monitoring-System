<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\MainController;

Route::middleware(['auth'])->group(function () {
    Route::get('/', [MainController::class, 'index'])->name("index");

    Route::get('/usage', [MainController::class, 'usage'])->name("usage");

    Route::get('/bills', [MainController::class, 'bill'])->name("bills");

    Route::get('/profile', function () {
        return view('profile');
    })->name("profile");

    Route::post('/payment', [OperationController::class, 'payment'])->name('payment');
    Route::get('/payment/confirm', [OperationController::class, 'paymentConfirm'])->name('run.task');
    Route::get('/test', [OperationController::class, 'testPayment']);
    Route::get('/meter-unit', function() {
        $bills = DB::table('meter_status')->where('user_id', Auth::user()->id)->first();
        return response()->json(['unit' => $bills->unit]);
    });
    
});

Route::get('/login', function () {
    return view('login');
})->name("login");


Route::post('/login/operation', [AuthController::class, 'authenticate'])->name('Login.operation');
Route::get('/balance', [OperationController::class, 'checkBalance']);
Route::get('/operation/{device}', [OperationController::class, 'operation']);