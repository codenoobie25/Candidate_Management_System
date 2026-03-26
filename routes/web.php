<?php

use App\Http\Controllers\CandidateController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/candidate');

Route::get('/candidate', [CandidateController::class, 'index']);
Route::post('/candidate', [CandidateController::class, 'save']);
Route::get('/candidate/search', [CandidateController::class, 'index']);
Route::get('/candidate/edit/{id}', [CandidateController::class, 'edit']);
Route::post('/candidate/update/{id}', [CandidateController::class, 'update']);
Route::get('/candidate/delete/{id}', [CandidateController::class, 'destroy']);
