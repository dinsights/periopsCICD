<template>
  <div>
    <!-- Safari Notification Button -->
    <button v-if="showSafariButton" 
            @click="handleSafariNotification" 
            :class="['notification-button', { 'enabled': notificationEnabled }]">
      {{ buttonText }}
    </button>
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
      showSafariButton: false,
      notificationEnabled: false,
      buttonText: 'Enable Notifications',
      isSafari: /^((?!chrome|android).)*safari/i.test(navigator.userAgent),
      isFirefox: navigator.userAgent.toLowerCase().indexOf('firefox') > -1,
      isEdge: navigator.userAgent.toLowerCase().indexOf('edg') > -1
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
        console.log('Service Worker registered');

        // Check current permission status
        const currentPermission = Notification.permission;
        
        if (currentPermission === 'denied') {
          this.showPermissionBlockedMessage();
        } else if (currentPermission === 'granted') {
          // If permission is already granted, try to subscribe
          await this.subscribeToPushNotifications();
        } else if (this.isSafari) {
          // For Safari, show the button
          this.showSafariButton = true;
        } else {
          // For other browsers, request permission directly
          await this.requestNotificationPermission();
        }
      }
    } catch (error) {
      console.error('Error setting up push notifications:', error);
      this.handleError(error);
    }
  },
  methods: {
    async handleSafariNotification() {
      try {
        const permission = await Notification.requestPermission();
        if (permission === 'granted') {
          await this.subscribeToPushNotifications();
          this.notificationEnabled = true;
          this.buttonText = 'Notifications Enabled';
          localStorage.setItem('notificationPermission', 'granted');
        } else if (permission === 'denied') {
          this.showPermissionBlockedMessage();
          localStorage.setItem('notificationPermission', 'denied');
        }
      } catch (error) {
        console.error('Error handling Safari notification:', error);
        this.handleError(error);
      }
    },

    async requestNotificationPermission() {
      try {
        const permission = await Notification.requestPermission();
        if (permission === 'granted') {
          await this.subscribeToPushNotifications();
          localStorage.setItem('notificationPermission', 'granted');
        } else if (permission === 'denied') {
          this.showPermissionBlockedMessage();
          localStorage.setItem('notificationPermission', 'denied');
        }
      } catch (error) {
        console.error('Error requesting notification permission:', error);
        this.handleError(error);
      }
    },

    async subscribeToPushNotifications() {
      try {
        const subscription = await this.swRegistration.pushManager.subscribe({
          userVisibleOnly: true,
          applicationServerKey: this.urlBase64ToUint8Array(this.publicVapidKey)
        });

        // Send subscription to server
        const response = await axios.post('/messaging/push-notifications/subscribe', {
          endpoint: subscription.endpoint,
          public_key: this.arrayBufferToBase64(subscription.getKey('p256dh')),
          auth_token: this.arrayBufferToBase64(subscription.getKey('auth')),
          content_encoding: 'aesgcm'
        });

        if (response.data.message === 'Subscription successful') {
          console.log('Successfully subscribed to push notifications');
          return true;
        } else {
          throw new Error('Subscription failed');
        }
      } catch (error) {
        console.error('Error subscribing to push notifications:', error);
        this.handleError(error);
        throw error;
      }
    },

    showPermissionBlockedMessage() {
      const message = this.isEdge ? 
        'To enable notifications, click the tune icon (⚙️) next to the URL, then click "Page Info" and allow notifications.' :
        'To enable notifications, click the lock/info icon in the address bar and allow notifications.';

      // You can implement your preferred notification UI here
      console.warn(message);
    },

    handleError(error) {
      if (this.isSafari) {
        this.buttonText = 'Enable Notifications (Failed)';
        // Remove the button after 5 seconds
        setTimeout(() => {
          this.showSafariButton = false;
        }, 5000);
      }
      // You can implement additional error handling UI here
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

<style scoped>
.notification-button {
  position: fixed;
  bottom: 20px;
  right: 20px;
  padding: 10px 20px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  z-index: 1000;
  transition: background-color 0.3s ease;
}

.notification-button.enabled {
  background-color: #28a745;
  cursor: default;
}

.notification-button:hover:not(.enabled) {
  background-color: #0056b3;
}
</style> 