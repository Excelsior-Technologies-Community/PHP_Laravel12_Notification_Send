<?php

namespace App\Services;

use Google\Client;
use Illuminate\Support\Facades\Http;

class FirebaseService
{
    public function send(string $token, string $title, string $body)
    {
        // Load service account credentials
        $client = new Client();
        $client->setAuthConfig(storage_path('app/' . env('FIREBASE_CREDENTIALS')));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        // Generate OAuth access token
        $tokenResponse = $client->fetchAccessTokenWithAssertion();

        // Debug if something goes wrong
        if (isset($tokenResponse['error'])) {
            return [
                "error" => [
                    "message" => $tokenResponse['error_description'] ?? "Failed to create access token"
                ]
            ];
        }

        $accessToken = $tokenResponse['access_token'];

        // Firebase project ID
        $projectId = env('FIREBASE_PROJECT_ID');

        // HTTP v1 endpoint
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        // Notification payload
        $payload = [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => $title,
                    "body" => $body
                ]
            ]
        ];

        // Send push notification
        $response = Http::withToken($accessToken)
            ->post($url, $payload);

        return $response->json();
    }
}
