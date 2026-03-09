<?php

use App\Http\Controllers\CustomersController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/customers', [CustomersController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomersController::class, 'create'])->name('customers.create');
Route::post('/customers/store', [CustomersController::class, 'store'])->name('customers.store');
Route::get('/customers/{customers}/edit', [CustomersController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customers}', [CustomersController::class, 'update'])->name('customers.update');
Route::delete('/customers/{customers}', [CustomersController::class, 'destroy'])->name('customers.destroy');

