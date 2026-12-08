<?php

use App\Http\Controllers\MenteriController;
use App\Models\Menteri;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', ['total' => Menteri::count()]);
})->name('landing');

Route::resource('menteri', MenteriController::class)->except('show');

Route::get('/health', function () {
    return response('OK', 200);
});