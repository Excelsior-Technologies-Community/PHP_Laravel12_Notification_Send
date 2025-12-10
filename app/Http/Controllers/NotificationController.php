<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Show the notification form page.
     * This page allows the user to generate an FCM token
     * and send a test notification using Firebase Cloud Messaging.
     */
    public function showForm()
    {
        return view('notify'); // Loads notify.blade.php
    }

    /**
     * Handle the Firebase notification sending request.
     * Validates user input, sends the notification using the FirebaseService,
     * and returns success or error messages based on Firebase response.
     */
    public function sendFirebase(Request $request, FirebaseService $firebase)
    {
        // Validate required fields: Token, Title, Body
        $request->validate([
            'token' => 'required|string',  // Device/browser FCM token is required
            'title' => 'required|string',  // Notification title cannot be empty
            'body'  => 'required|string',  // Notification message/body
        ]);

        /**
         * Send notification using the FirebaseService.
         * The service returns the Firebase API response.
         */
        $result = $firebase->send(
            $request->token,
            $request->title,
            $request->body
        );

        /**
         * If the Firebase API returns "name" in the response,
         * it means the notification request was sent successfully.
         */
        if (isset($result['name'])) {
            return back()->with('success', 'Notification Sent Successfully!');
        }

        /**
         * If Firebase returns an error message,
         * show it to the user for debugging.
         */
        if (isset($result['error'])) {
            return back()->with('error', 'Firebase Error: ' . $result['error']['message']);
        }

        /**
         * If none of the above conditions match,
         * then something unexpected happened.
         */
        return back()->with('error', 'Failed to send notification! Unknown error.');
    }
}
