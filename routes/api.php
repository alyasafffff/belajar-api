<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController; // <-- Import UserController
use App\Http\Controllers\CatatanController;  // <-- Import CatatanController

// Rute untuk CRUD User
Route::apiResource('users', UserController::class);

// Rute untuk CRUD Catatan (nama rute: catatans)
Route::apiResource('catatans', CatatanController::class);