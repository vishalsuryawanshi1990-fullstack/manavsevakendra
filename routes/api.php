<?php

use App\Http\Controllers\Api\CmsController;
use App\Http\Controllers\Api\MembershipApplicationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PublicDataController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\DonateController;
use Illuminate\Support\Facades\Route;

Route::post('/membership-applications', [MembershipApplicationController::class, 'store'])->middleware('throttle:10,1');
Route::post('/payments/verify', [PaymentController::class, 'verify']);
Route::get('/settings', [SettingsController::class, 'index']);
Route::get('/cms', [CmsController::class, 'index']);

// Donation links / campaigns
Route::get('/campaigns', [PublicDataController::class, 'campaigns']);
Route::get('/campaigns/{slug}', [PublicDataController::class, 'campaignShow']);
Route::post('/donations', [DonateController::class, 'store'])->middleware('throttle:10,1');
Route::post('/donations/verify', [DonateController::class, 'verify']);

// Public organisation data for the website
Route::get('/activities', [PublicDataController::class, 'activities']);
Route::get('/activities/{slug}', [PublicDataController::class, 'activityShow']);
Route::get('/body', [PublicDataController::class, 'body']);
Route::get('/notices', [PublicDataController::class, 'notices']);
Route::get('/social-links', [PublicDataController::class, 'socialLinks']);
Route::get('/stats', [PublicDataController::class, 'stats']);
