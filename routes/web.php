<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\MembershipPlanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('members', MemberController::class);
Route::resource('membership-plans', MembershipPlanController::class);
Route::get('/subscriptions/expiring',
    [SubscriptionController::class, 'expiring'])
    ->name('subscriptions.expiring');

Route::resource('subscriptions', SubscriptionController::class);