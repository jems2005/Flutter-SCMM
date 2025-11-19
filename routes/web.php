
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::resource('clubs', ClubController::class);
Route::resource('members', MemberController::class);
Route::resource('activities', ActivityController::class);
