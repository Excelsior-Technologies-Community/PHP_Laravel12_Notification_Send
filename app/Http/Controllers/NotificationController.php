<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Show the notification form page.
     */
    public function showForm()
    {
        return view('notify');
    }

    /**
     * Save the browser FCM token for the logged-in user.
     */
    public function saveToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to save the FCM token.',
            ], 401);
        }

        $user->update([
            'fcm_token' => $request->token,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FCM token saved successfully.',
        ]);
    }

    /**
     * Send a test Firebase notification.
     */
    public function sendFirebase(
        Request $request,
        FirebaseService $firebase
    ) {
        $request->validate([
            'token' => 'required|string',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $result = $firebase->send(
            $request->token,
            $request->title,
            $request->body
        );

        if (isset($result['name'])) {
            return back()->with(
                'success',
                'Notification Sent Successfully!'
            );
        }

        if (isset($result['error'])) {
            return back()->with(
                'error',
                'Firebase Error: ' . $result['error']['message']
            );
        }

        return back()->with(
            'error',
            'Failed to send notification! Unknown error.'
        );
    }
}