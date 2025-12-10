<?php

use Illuminate\Support\Facades\Route;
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
