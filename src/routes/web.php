<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnsersController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ai_index', function () {
    return view('ai_index');
});

Route::get('/question', [QuestionController::class, 'index']);
Route::post('/question', [QuestionController::class, 'store']);

Route::get('/ansers', [AnsersController::class, 'index']);
