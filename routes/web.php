<?php
use App\Http\Controllers\LeagueController;

Route::get('/league', [LeagueController::class, 'index'])->name('league.index');
Route::get('/league/data', [LeagueController::class, 'data']);
Route::post('/league/play', [LeagueController::class, 'playWeek'])->name('league.play');
Route::post('/league/play-all', [LeagueController::class, 'playAll'])->name('league.playAll');
Route::post('/league/reset', [LeagueController::class, 'reset'])->name('league.reset');
