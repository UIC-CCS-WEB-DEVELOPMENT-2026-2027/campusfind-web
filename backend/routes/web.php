<?php

use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', [GoogleController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::get('/auth/me', fn () => auth()->check()
    ? response()->json(auth()->user()->only('name', 'email', 'role'))
    : response()->json(null, 401));

Route::get('/auth/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    return redirect()->away(env('FRONTEND_URL', 'http://localhost:5173'));
});
