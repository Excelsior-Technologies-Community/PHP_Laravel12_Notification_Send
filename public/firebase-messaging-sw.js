importScripts("https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging-compat.js");

firebase.initializeApp({
    apiKey: "Your_API_Key",
    authDomain: "Your_Auth_Domain",
    projectId: "Your_Project_ID",
    storageBucket: "Your_Storage_Bucket", 
    messagingSenderId: "Your_Messaging_Sender_ID",
    appId: "Your_App_ID",
    measurementId: "Your_Measurement_ID"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload) {
    console.log("[FCM] Background Message:", payload);

    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: "/favicon.ico"
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
});
