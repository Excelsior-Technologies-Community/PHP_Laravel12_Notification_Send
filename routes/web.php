<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\NotificationController;


/*
|--------------------------------------------------------------------------
| User Notification Routes
|--------------------------------------------------------------------------
*/

Route::get(
    '/notify',
    [NotificationController::class, 'showForm']
);


Route::post(
    '/save-fcm-token',
    [NotificationController::class, 'saveToken']
)->middleware('auth');


Route::post(
    '/send-notification',
    [NotificationController::class, 'sendFirebase']
);


Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/login',
    [AdminAuthController::class, 'showLogin']
)->name('login');


Route::post(
    '/admin/login',
    [AdminAuthController::class, 'login']
);


Route::post(
    '/admin/logout',
    [AdminAuthController::class, 'logout']
)->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Notification Panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin/notifications')
    ->name('admin.notifications.')
    ->middleware('auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Send
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/',
            [AdminNotificationController::class, 'index']
        )->name('send');


        Route::post(
            '/send',
            [AdminNotificationController::class, 'send']
        )->name('send.post');


        /*
        |--------------------------------------------------------------------------
        | History
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/history',
            [AdminNotificationController::class, 'history']
        )->name('history');


        /*
        |--------------------------------------------------------------------------
        | Export CSV
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/history/export',
            [AdminNotificationController::class, 'exportCsv']
        )->name('export');


        /*
        |--------------------------------------------------------------------------
        | Bulk Delete
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/bulk-delete',
            [AdminNotificationController::class, 'bulkDelete']
        )->name('bulk-delete');


        /*
        |--------------------------------------------------------------------------
        | Analytics
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/analytics',
            [AdminNotificationController::class, 'analytics']
        )->name('analytics');


        /*
        |--------------------------------------------------------------------------
        | Preferences
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/preferences',
            [AdminNotificationController::class, 'preferences']
        )->name('preferences');


        Route::post(
            '/preferences',
            [AdminNotificationController::class, 'updatePreference']
        )->name('preferences.update');


        /*
        |--------------------------------------------------------------------------
        | Cancel Scheduled Notification
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{notification}/cancel',
            [AdminNotificationController::class, 'cancel']
        )->name('cancel');


        /*
        |--------------------------------------------------------------------------
        | Duplicate Notification
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{notification}/duplicate',
            [AdminNotificationController::class, 'duplicate']
        )->name('duplicate');


        /*
        |--------------------------------------------------------------------------
        | Show Notification
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/{notification}',
            [AdminNotificationController::class, 'show']
        )->name('show');


        /*
        |--------------------------------------------------------------------------
        | Resend Failed
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/{notification}/resend',
            [AdminNotificationController::class, 'resend']
        )->name('resend');
    });
