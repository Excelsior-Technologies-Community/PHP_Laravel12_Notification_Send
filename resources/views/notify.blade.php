<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Send Firebase Notification</title>

    <style>
        /* Basic page styling */
        body { font-family: Arial, sans-serif; padding: 20px; }
        input { padding: 7px; margin-bottom: 10px; width: 400px; }
        button { padding: 8px 15px; cursor: pointer; }
        
        /* Styling for success and error alert messages */
        .alert { padding: 10px; font-weight: bold; margin-bottom: 20px; }
        .success { color: green; }
        .error { color: red; }

        /* Foreground notification popup box */
        #webAlert {
            display: none; /* Hidden by default, shown on foreground notifications */
            position: fixed;
            top: 20px;
            right: 20px;
            background: #333;
            color: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #000;
            z-index: 99999; /* High z-index to appear above everything */
            font-size: 15px;
        }
    </style>
</head>

<body>

    <div style="background: #1a73e8; padding: 10px 20px; border-radius: 6px; margin-bottom: 20px; display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ url('/notify') }}" style="color: white; text-decoration: none; font-weight: 600;">Send Notification</a>
        <a href="{{ url('/admin/notifications') }}" style="color: white; text-decoration: none;">Admin Panel</a>
        <a href="{{ url('/admin/notifications/history') }}" style="color: white; text-decoration: none;">History</a>
        <a href="{{ url('/admin/notifications/analytics') }}" style="color: white; text-decoration: none;">Analytics</a>
        <a href="{{ url('/admin/notifications/preferences') }}" style="color: white; text-decoration: none;">Preferences</a>
    </div>

    <h2>Send Firebase Notification</h2>

    {{-- Display success message when session 'success' exists --}}
    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Display error message when session 'error' exists --}}
    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <br>

    <!-- Button to trigger generation of Firebase Cloud Messaging (FCM) token -->
    <button onclick="getFcmToken()">Generate Web FCM Token</button>

    <br><br>

    <!-- Form to send notification with token, title, and body fields -->
    <form method="POST" action="/send-notification">
        @csrf  <!-- Laravel CSRF token for form security -->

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

        <div style="margin-top:10px">
            <button type="submit">Send Notification</button>
        </div>
    </form>

    <!-- Foreground notification popup (shown inside the page itself) -->
    <div id="webAlert"></div>

    <!-- Firebase Messaging Token Generation & Foreground Notifications -->
    <script type="module">
        // Import Firebase modules to initialize app and interact with messaging
        import { initializeApp } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-app.js";
        import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging.js";

        // Your Firebase project configuration - replace with your real config values
<<<<<<< HEAD
        const firebaseConfig = {
            apiKey: "Your_API_Key",
            authDomain: "Your_Auth_Domain",
            projectId: "Your_Project_ID",
            storageBucket: "Your_Storage_Bucket",
            messagingSenderId: "Your_Messaging_Sender_ID",  // example sender ID
            appId: "Your_App_ID",
            measurementId: "Your_Measurement_ID"
        };
       

=======
const firebaseConfig = {
  apiKey: "AIzaSyBCTKLbmGn8_MfIoYATbPIEq4hE9YkeUYQ",
  authDomain: "laravel-notification-app-9a330.firebaseapp.com",
  projectId: "laravel-notification-app-9a330",
  storageBucket: "laravel-notification-app-9a330.firebasestorage.app",
  messagingSenderId: "392377549606",
  appId: "1:392377549606:web:73a79ee271c5c109c237e7",
  measurementId: "G-WCCLR2J51D"
};
>>>>>>> development

        // Initialize Firebase app and messaging service
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Function to request notification permission and generate FCM token for this browser
<<<<<<< HEAD
        window.getFcmToken = function () {
            Notification.requestPermission().then((permission) => {
                if (permission === "granted") {
                    // If permission granted, get token using your VAPID key (replace with your own)
                    getToken(messaging, { vapidKey: "your_vapid_key_here" })
                    .then((token) => {
                        // Set the generated token in the input field for use
                        document.getElementById("tokenInput").value = token;
                        alert("Token Generated Successfully!");
                        console.log("FCM Token:", token);
=======
window.getFcmToken = function () {

    Notification.requestPermission().then((permission) => {

        if (permission === "granted") {

            getToken(messaging, {
                vapidKey: "BFGEIpY_LC2Z156LFv8pj8gTwwdBOdmdIDzErjaV5sMN0ISUFIjSK_JXbXrJDXmTAyM1-NxVdBrpkKE8tdat3zk"
            })
            .then((token) => {

                // Show token in input
                document.getElementById("tokenInput").value = token;

                console.log("FCM Token:", token);

                // Save token in users.fcm_token
                fetch("/save-fcm-token", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        token: token
>>>>>>> development
                    })
                })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {
                        alert("FCM Token Generated and Saved Successfully!");
                    } else {
                        alert("Token generated but failed to save.");
                        console.error(data);
                    }

                })
                .catch(error => {

                    console.error("Token save error:", error);

                    alert(
                        "Token generated but could not be saved."
                    );
                });

            })
            .catch((err) => {

                console.error("Token Error:", err);

                alert("Failed to generate token!");
            });

        } else {

            alert("Please allow notification permissions.");

        }

    });

}

        // Listen to push notifications when the page is in the foreground
        onMessage(messaging, (payload) => {
            console.log("Foreground Notification:", payload);

            const title = payload.notification.title;
            const body  = payload.notification.body;

            const alertBox = document.getElementById("webAlert");

            // Display notification info in the page's custom alert box
            alertBox.innerHTML = `<strong>🔔 ${title}</strong><br>${body}`;
            alertBox.style.display = "block";

            // Automatically hide the alert box after 150 seconds (2.5 minutes)
            setTimeout(() => {
                alertBox.style.display = "none";
            }, 150000);
        });
    </script>

    <!-- Service worker for background notifications -->
    <script>
        // Register service worker file for handling background notifications
        if ("serviceWorker" in navigator) {
            navigator.serviceWorker.register("/firebase-messaging-sw.js")
                .then((registration) => {
                    console.log("🔥 Service Worker Registered:", registration);
                })
                .catch((err) => {
                    console.log("❌ Service Worker Registration Failed:", err);
                });
        }
    </script>

</body>
</html>
