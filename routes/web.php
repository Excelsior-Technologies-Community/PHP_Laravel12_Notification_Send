<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\NotificationController;

/**
 * ---------------------------------------------------------
 * Show Notification Form Page
 * ---------------------------------------------------------
 * This route loads the page where the user can:
 * - Generate a Firebase Web Push Token
 * - Enter Title & Message
 * - Send Firebase Push Notification
 */
Route::get('/notify', [NotificationController::class, 'showForm']);

/**
 * ---------------------------------------------------------
 * Save Firebase FCM Token
 * ---------------------------------------------------------
 * Saves the browser's FCM token to the logged-in user's
 * fcm_token column.
 */
Route::post('/save-fcm-token', [NotificationController::class, 'saveToken'])
    ->middleware('auth');



/**
 * ---------------------------------------------------------
 * Send Firebase Notification
 * ---------------------------------------------------------
 * This POST route handles the form submission.
 * It sends the notification to the given FCM token
 * using the NotificationController → FirebaseService.
 */
Route::post('/send-notification', [NotificationController::class, 'sendFirebase']);


/**
 * ---------------------------------------------------------
 * Default Homepage Route
 * ---------------------------------------------------------
 * Loads the default Laravel welcome page.
 * (Optional: You can redirect this to /notify if needed)
 */
Route::get('/', function () {
    return view('welcome');
});


Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('logout');


/**
 * ---------------------------------------------------------
 * Admin Notification Panel Routes
 * ---------------------------------------------------------
 * Admin panel for sending notifications, viewing history,
 * analytics, and managing user preferences.
 */
Route::prefix('admin/notifications')->name('admin.notifications.')->middleware('auth')->group(function () {
    Route::get('/', [AdminNotificationController::class, 'index'])->name('send');
    Route::post('/send', [AdminNotificationController::class, 'send'])->name('send.post');
    Route::get('/history', [AdminNotificationController::class, 'history'])->name('history');
    Route::get('/analytics', [AdminNotificationController::class, 'analytics'])->name('analytics');
    Route::get('/preferences', [AdminNotificationController::class, 'preferences'])->name('preferences');
    Route::post('/preferences', [AdminNotificationController::class, 'updatePreference'])->name('preferences.update');
    Route::get('/{notification}', [AdminNotificationController::class, 'show'])->name('show');
    Route::post('/{notification}/resend', [AdminNotificationController::class, 'resend'])->name('resend');
});
