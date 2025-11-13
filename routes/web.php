<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekamMedisController;

Route::get('/rekam-medis/querybuilder', [RekamMedisController::class, 'indexQueryBuilder']);
Route::get('/rekam-medis/raw', [RekamMedisController::class, 'indexRaw']);
