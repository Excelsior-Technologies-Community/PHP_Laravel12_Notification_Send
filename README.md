# PHP_Laravel12_Notification_Send

This documentation explains how to send push notifications from Laravel 12 using Firebase Cloud Messaging (FCM).  
It includes:

- Firebase project setup  
- Web FCM token generation  
- Foreground & background notification handling  
- Custom service worker  
- Laravel controller + routes  
- Blade form to send notifications  

This README follows step-by-step exactly as shown in the implementation.

---

# Step 1: Create Firebase Project and Web App

1. Go to **Firebase Console**  
2. Create a **new project**  
3. Add a **Web App** inside Firebase project  
4. Firebase will generate your Web App SDK configuration (apiKey, authDomain, projectId etc.)  
5. Save these values — they will be used inside Laravel.

---
# Open Firebase ->Go Project Setting-> Go General ->your All Key And Id's Here
<img width="1102" height="806" alt="image" src="https://github.com/user-attachments/assets/ca4e4897-2943-435c-98c1-30aa5920be53" />

# Step 2: Install Laravel 12

Create a fresh Laravel application:

```
composer create-project --prefer-dist laravel/laravel blogFirebase
```

---

# Step 3: Create Authentication (Laravel UI)

Install Laravel UI:

```
composer require laravel/ui
```

Generate Bootstrap-based auth scaffolding:

```
php artisan ui bootstrap --auth
npm install
npm run dev
```

This generates:

- Login  
- Register  
- Dashboard  

---

# Step 4: Create NotificationController

Run:

```
php artisan make:controller NotificationController
```

Add FCM logic:

```php
<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Load the notification form page
    public function showForm()
    {
        return view('notify'); // shows form to generate token & send notifications
    }

    // Send message to Firebase Cloud Messaging
    public function sendFirebase(Request $request, FirebaseService $firebase)
    {
        // Validate incoming form inputs
        $request->validate([
            'token' => 'required|string',   // FCM device token of the browser
            'title' => 'required|string',   // Notification title
            'body'  => 'required|string',   // Notification body text
        ]);

        // Call FirebaseService to send the actual notification
        $result = $firebase->send(
            $request->token,   // Target device token
            $request->title,   // Notification title
            $request->body     // Notification content
        );

        // If Firebase returned a successful name key → Notification delivered
        if (isset($result['name'])) {
            return back()->with('success', 'Notification Sent Successfully!');
        }

        // If Firebase responded with an error message
        if (isset($result['error'])) {
            return back()->with('error', 'Firebase Error: ' . $result['error']['message']);
        }

        // Catch any unknown error
        return back()->with('error', 'Failed to send notification! Unknown error.');
    }
}
```

---
# Open Firebase Console ->Go Project Setting ->Go Cloude Messaging->Your Vapid key here
<img width="1357" height="848" alt="image" src="https://github.com/user-attachments/assets/c29721ad-dfa9-4031-b821-b302656e0fbc" />

## Add Firebase AllKeys and Id's Paste to `.env`file

```
FIREBASE_SERVER_KEY=your_server_key

FIREBASE_API_KEY=your_api_key
FIREBASE_AUTH_DOMAIN=your_auth_domain
FIREBASE_PROJECT_ID=your_project_id
FIREBASE_MESSAGING_SENDER_ID=your_messaging_sender_id
FIREBASE_APP_ID=your_app_id
FCM_VAPID_KEY=your_vapid_key

FIREBASE_CREDENTIALS=your_firebase_credentials_json_path
```

---

# Step 5: Add Routes

Inside `routes/web.php`:

```php
use App\Http\Controllers\NotificationController;

Route::get('/notify', [NotificationController::class, 'showForm']);
Route::post('/send-notification', [NotificationController::class, 'sendFirebase']);

Route::get('/', function () {
    return view('welcome');
});
```

These routes allow:

- Loading FCM token generator & notification form  
- Sending push message from Laravel  

---

# Step 6: Create notify.blade.php (Generate Token + Send Notification)
# Paste Your vapid key 
```html
 getToken(messaging, { vapidKey: "your_vapid_key" })  This Line
``` 

File: `resources/views/notify.blade.php`
This page includes:

- Button to generate FCM token  
- Form to send notification (Token + Title + Body)  
- Foreground notification popup  
- Firebase initialization  
- FCM token generation  
- Service worker registration  

Full blade code (exact implementation):

```html
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Send Firebase Notification</title>

    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input { padding: 7px; margin-bottom: 10px; width: 400px; }
        button { padding: 8px 15px; cursor: pointer; }
        .alert { padding: 10px; font-weight: bold; margin-bottom: 20px; }
        .success { color: green; }
        .error { color: red; }

        #webAlert {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background: #333;
            color: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #000;
            z-index: 99999;
            font-size: 15px;
        }
    </style>
</head>

<body>

<h2>Send Firebase Notification</h2>

@if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert error">{{ session('error') }}</div>
@endif

<button onclick="getFcmToken()">Generate Web FCM Token</button>

<br><br>

<form method="POST" action="/send-notification">
    @csrf
    <div>
        <label>Device Token</label><br>
        <input id="tokenInput" type="text" name="token" required />
    </div>

    <div>
        <label>Title</label><br>
        <input type="text" name="title" required />
    </div>

    <div>
        <label>Body</label><br>
        <input type="text" name="body" required />
    </div>

    <button type="submit">Send Notification</button>
</form>

<div id="webAlert"></div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-app.js";
    import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging.js";

    const firebaseConfig = {
        apiKey: "your_api_key",
        authDomain: "your_auth_domain",
        projectId: "your_project_id",
        storageBucket: "your_storage_bucket",
        messagingSenderId: "your_messaging_sender_id",
        appId: "your_app_id",
        measurementId: "your_measurement_id"
    };

    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    window.getFcmToken = function () {
        Notification.requestPermission().then((permission) => {
            if (permission === "granted") {
                getToken(messaging, { vapidKey: "your_vapid_key" })
                    .then((token) => {
                        document.getElementById("tokenInput").value = token;
                        alert("Token Generated Successfully!");
                    })
                    .catch(() => alert("Failed to generate token!"));
            } else {
                alert("Please allow notification permissions.");
            }
        });
    };

    onMessage(messaging, (payload) => {
        const alertBox = document.getElementById("webAlert");
        alertBox.innerHTML = `<strong>${payload.notification.title}</strong><br>${payload.notification.body}`;
        alertBox.style.display = "block";

        setTimeout(() => alertBox.style.display = "none", 150000);
    });
</script>

<script>
if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/firebase-messaging-sw.js")
        .then(reg => console.log("Service Worker Registered:", reg))
        .catch(err => console.log("Service Worker Error:", err));
}
</script>

</body>
</html>
```

---

# Step 7: Create firebase-messaging-sw.js and Paste Your ALL Id's and Keys

Create the file in:

```
public/firebase-messaging-sw.js
```

Add:

```js
// Import Firebase libraries for service worker
importScripts("https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging-compat.js");

// Initialize Firebase inside the Service Worker
firebase.initializeApp({
    apiKey: "your_api_key",
    authDomain: "your_auth_domain",
    projectId: "your_project_id",
    storageBucket: "your_storage_bucket",
    messagingSenderId: "your_sender_id",
    appId: "your_app_id"
});

// Initialize FCM messaging inside SW
const messaging = firebase.messaging();

// Listen for messages when browser is CLOSED or IN BACKGROUND
messaging.onBackgroundMessage(function(payload) {

    // Notification title & body from FCM payload
    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: "/favicon.ico" // optional icon
    };

    // Display notification
    self.registration.showNotification(notificationTitle, notificationOptions);
});

---

```
 # Step 8: Create Firebase Credentials File
 # Open Firebase console->Go Project Setting ->Go Service Account -> last Generate private Key download
#  Then all Key Paste this Folder
<img width="1454" height="902" alt="image" src="https://github.com/user-attachments/assets/b372f83c-bc0b-4162-bf99-739d08fcf5ee" />

# Create folder for Your Download key generate folder like
<img width="444" height="55" alt="image" src="https://github.com/user-attachments/assets/5e7a832e-f8f9-418f-b941-96800e64cf49" />


# Then Folder Create Storage/app/notification-e46ae-firebase-adminsdk-fbsvc-aab34b2f79.json



Add credentials:

```json
{
  "type": "your_type",
  "project_id": "your_project_id",
  "private_key_id": "your_private_key_id",
  "private_key": "your_private_key",
  "client_email": "your_client_email",
  "client_id": "your_client_id",
  "auth_uri": "your_auth_uri",
  "token_uri": "your_token_uri",
  "auth_provider_x509_cert_url": "your_auth_provider_x509_cert_url",
  "client_x509_cert_url": "your_client_x509_cert_url",
  "universe_domain": "your_universe_domain"
}


```
# Final Step: Run Project

Start:

```
php artisan serve
```

Open in browser:

```
http://127.0.0.1:8000/notify
```

<img width="1715" height="896" alt="image" src="https://github.com/user-attachments/assets/b8937805-e76f-4cd6-a131-abced14bf7ef" />
<img width="1913" height="809" alt="image" src="https://github.com/user-attachments/assets/c3254c36-9558-4137-bcbc-2f99a0d79a8a" />
