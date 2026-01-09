<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChecklistController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [ChecklistController::class, 'create']);
Route::post('/store', [ChecklistController::class, 'store']);
Route::get('/checklists', [ChecklistController::class, 'index']);
Route::get('/checklists/{id}', [ChecklistController::class, 'show']);
