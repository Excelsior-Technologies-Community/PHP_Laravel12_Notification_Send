<?php

namespace App\Services;

use Google\Client;
use Illuminate\Support\Facades\Http;

class FirebaseService
{
    public function send(string $token, string $title, string $body, array $options = []): array
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/' . env('FIREBASE_CREDENTIALS')));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $tokenResponse = $client->fetchAccessTokenWithAssertion();

        if (isset($tokenResponse['error'])) {
            return [
                "error" => [
                    "message" => $tokenResponse['error_description'] ?? "Failed to create access token"
                ]
            ];
        }

        $accessToken = $tokenResponse['access_token'];
        $projectId = env('FIREBASE_PROJECT_ID');
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $message = [
            "token" => $token,
            "notification" => [
                "title" => $title,
                "body" => $body,
            ],
        ];

        if (!empty($options['image'])) {
            $message["notification"]["image"] = $options['image'];
        }

        if (!empty($options['click_action'])) {
            $message["notification"]["click_action"] = $options['click_action'];
        }

        if (!empty($options['data'])) {
            $message["data"] = $options['data'];
        }

        if (!empty($options['action_buttons'])) {
            $message["data"]["action_buttons"] = $options['action_buttons'];
        }

        $payload = ["message" => $message];

        $response = Http::withToken($accessToken)
            ->post($url, $payload);

        return $response->json();
    }

    public function sendToTopic(string $topic, string $title, string $body, array $options = []): array
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/' . env('FIREBASE_CREDENTIALS')));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $tokenResponse = $client->fetchAccessTokenWithAssertion();

        if (isset($tokenResponse['error'])) {
            return [
                "error" => [
                    "message" => $tokenResponse['error_description'] ?? "Failed to create access token"
                ]
            ];
        }

        $accessToken = $tokenResponse['access_token'];
        $projectId = env('FIREBASE_PROJECT_ID');
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $message = [
            "topic" => $topic,
            "notification" => [
                "title" => $title,
                "body" => $body,
            ],
        ];

        if (!empty($options['image'])) {
            $message["notification"]["image"] = $options['image'];
        }

        if (!empty($options['click_action'])) {
            $message["notification"]["click_action"] = $options['click_action'];
        }

        if (!empty($options['data'])) {
            $message["data"] = $options['data'];
        }

        if (!empty($options['action_buttons'])) {
            $message["data"]["action_buttons"] = $options['action_buttons'];
        }

        $payload = ["message" => $message];

        $response = Http::withToken($accessToken)
            ->post($url, $payload);

        return $response->json();
    }
}
