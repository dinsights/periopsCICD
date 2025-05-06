<template>
  <div>
    <!-- This component doesn't need a visible UI -->
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'PushNotificationHandler',
  data() {
    return {
      swRegistration: null,
      publicVapidKey: null,
    };
  },
  async mounted() {
    try {
      // Check if the browser supports service workers and push notifications
      if ('serviceWorker' in navigator && 'PushManager' in window) {
        // Get the public VAPID key from the server
        const response = await axios.get('/messaging/push-notifications/public-key');
        this.publicVapidKey = response.data.public_key;

        // Register service worker
        this.swRegistration = await navigator.serviceWorker.register('/js/service-worker.js');
        
        // Request notification permission
        const permission = await Notification.requestPermission();
        if (permission === 'granted') {
          await this.subscribeToPushNotifications();
        }
      }
    } catch (error) {
      console.error('Error setting up push notifications:', error);
    }
  },
  methods: {
    async subscribeToPushNotifications() {
      try {
        const subscription = await this.swRegistration.pushManager.subscribe({
          userVisibleOnly: true,
          applicationServerKey: this.urlBase64ToUint8Array(this.publicVapidKey)
        });

        // Send subscription to server
        await axios.post('/messaging/push-notifications/subscribe', {
          endpoint: subscription.endpoint,
          public_key: this.arrayBufferToBase64(subscription.getKey('p256dh')),
          auth_token: this.arrayBufferToBase64(subscription.getKey('auth')),
          content_encoding: 'aesgcm'
        });
      } catch (error) {
        console.error('Error subscribing to push notifications:', error);
      }
    },
    urlBase64ToUint8Array(base64String) {
      const padding = '='.repeat((4 - base64String.length % 4) % 4);
      const base64 = (base64String + padding)
        .replace(/\-/g, '+')
        .replace(/_/g, '/');

      const rawData = window.atob(base64);
      const outputArray = new Uint8Array(rawData.length);

      for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
      }
      return outputArray;
    },
    arrayBufferToBase64(buffer) {
      const binary = String.fromCharCode.apply(null, new Uint8Array(buffer));
      return window.btoa(binary);
    }
  }
};
</script> 