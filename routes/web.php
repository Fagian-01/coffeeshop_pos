<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/checkout', [PosController::class, 'store'])->name('pos.store');
Route::get('/api/transactions/{transaction}', function (\App\Models\Transaction $transaction) {
    return response()->json($transaction->load('details.product'));
});
