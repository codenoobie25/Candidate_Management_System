<?php

use App\Http\Controllers\CandidateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/candidate', [CandidateController::class, 'index']);
Route::post('/candidate/save', [CandidateController::class, 'save']);
Route::get('/candidate/search', [CandidateController::class, 'index']);
Route::get('/candidate/edit/{id}', [CandidateController::class, 'edit']);
Route::post('/candidate/update/{id}', [CandidateController::class, 'update']);
Route::get('/candidate/delete/{id}', [CandidateController::class, 'destroy']);
