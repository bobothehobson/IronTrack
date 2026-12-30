<?php
use App\Http\Controllers\MembershipPlanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('members', MemberController::class);
Route::resource('membership-plans', MembershipPlanController::class);