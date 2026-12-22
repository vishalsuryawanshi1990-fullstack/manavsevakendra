<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BodyMemberController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\RegistrationController;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('register.create');
Route::post('/', [RegistrationController::class, 'store'])->name('register.store');

// Shareable donation request links
Route::get('donate/{slug?}', [DonateController::class, 'show'])->name('donate.show');
Route::post('donate/checkout', [DonateController::class, 'store'])->middleware('throttle:10,1')->name('donate.store');
Route::post('donate/verify', [DonateController::class, 'verify'])->name('donate.verify');

Route::prefix('admin')->name('admin.')->middleware('admin.locale')->group(function () {
    Route::get('locale/{locale}', function (string $locale) {
        abort_unless(array_key_exists($locale, SetAdminLocale::LOCALES), 404);
        session(['admin_locale' => $locale]);

        return back();
    })->name('locale');

    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
        Route::put('registrations/{registration}', [AdminRegistrationController::class, 'update'])->name('registrations.update');
        Route::delete('registrations/{registration}', [AdminRegistrationController::class, 'destroy'])->name('registrations.destroy');

        Route::resource('members', MemberController::class);
        Route::resource('body', BodyMemberController::class)->except('show')->parameters(['body' => 'body']);
        Route::resource('activities', ActivityController::class)->except('show');

        Route::resource('campaigns', CampaignController::class);
        Route::get('donations/{donation}/receipt', [DonationController::class, 'receipt'])->name('donations.receipt');
        Route::resource('donations', DonationController::class)->only(['index', 'create', 'store', 'destroy']);

        Route::resource('notices', NoticeController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('notices/{notice}/resend', [NoticeController::class, 'resend'])->name('notices.resend');

        Route::resource('social', SocialLinkController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['social' => 'social']);
        Route::resource('transactions', TransactionController::class)->except('show');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::put('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('cms', [CmsController::class, 'index'])->name('cms.index');
        Route::get('cms/{section}/edit', [CmsController::class, 'edit'])->name('cms.edit');
        Route::put('cms/{section}', [CmsController::class, 'update'])->name('cms.update');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
