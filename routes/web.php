<?php

use App\Http\Controllers\UtamaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UtamaController::class, 'index'])->name('dashboard');
