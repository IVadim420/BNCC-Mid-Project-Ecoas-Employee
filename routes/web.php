<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', [EmployeeController::class, 'showEmployee'])->name('showEmployee');

Route::get('/create', [EmployeeController::class, 'showCreate'])->name('showCreate');
Route::post('/create', [EmployeeController::class, 'create'])->name('create');

Route::get('/update/{id}', [EmployeeController::class, 'showUpdate'])->name('showUpdate');
Route::patch('/update/{id}', [EmployeeController::class, 'update'])->name('update');

Route::delete('/delete/{id}', [EmployeeController::class, 'delete'])->name('delete');