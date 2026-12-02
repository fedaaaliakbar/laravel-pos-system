<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/products', [PosController::class, 'storeProduct'])->name('products.store');
Route::post('/invoices', [PosController::class, 'createInvoice'])->name('invoices.store');
Route::get('/invoices/{id}/print', [PosController::class, 'printInvoice'])->name('invoices.print');