<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseController;

// Redirect halaman utama langsung ke daftar expenses
Route::get('/', fn() => redirect()->route('expenses.index'));

// Resource routes untuk CRUD expenses
Route::resource('expenses', ExpenseController::class);
