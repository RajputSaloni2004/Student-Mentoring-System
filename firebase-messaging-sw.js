// Service Worker
importScripts("https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js");
importScripts(
  "https://www.gstatic.com/firebasejs/8.10.1/firebase-messaging.js"
);

const firebaseConfig = {
  apiKey: "AIzaSyCI83wG5yJQYfCmgqakAfe_8BZqHVyx6WU",
  authDomain: "student-mentoring-421c5-4724b.firebaseapp.com",
  projectId: "student-mentoring-421c5",
  storageBucket: "student-mentoring-421c5.appspot.com",
  messagingSenderId: "782877416642",
  appId: "1:782877416642:web:569d741473c7271462af5b",
};

// // Initialize Firebase
const app = firebase.initializeApp(firebaseConfig);

// Initialize Firebase Cloud Messaging and get a reference to the service
const messaging = firebase.messaging();

messaging.onBackgroundMessage((payload) => {
  // Customize notification here
  // const notificationTitle = "Background Message Title";
  // const notificationOptions = {
  //   body: "Background Message body.",
  //   icon: "/thumb.png",
  // };

  // self.registration.showNotification(notificationTitle, notificationOptions);
  if (!payload.hasOwnProperty('notification')) {
    const notificationTitle = payload.data.title
    const notificationOptions = {
        body: payload.data.body,
        icon: payload.data.icon,
        image: payload.data.image
    }
    self.registration.showNotification(notificationTitle, notificationOptions);
    self.addEventListener('notificationclick', function (event) {
        const clickedNotification = event.notification
        clickedNotification.close();
        event.waitUntil(
            clients.openWindow(payload.data.click_action)
        )
    })
}
});


