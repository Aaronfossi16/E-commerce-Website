/**
 * TFAC Store - Smart Notifications Manager
 * Handles browser-level notifications and permission requests.
 */

const NotificationManager = {
    init() {
        if (!("Notification" in window)) {
            console.log("This browser does not support desktop notification");
            return;
        }

        // Check if we should ask for permission on first interaction
        this.requestPermission();
    },

    async requestPermission() {
        if (Notification.permission === "default") {
            const permission = await Notification.requestPermission();
            if (permission === "granted") {
                this.showNotification("Notifications Enabled", "You will now receive real-time updates from TFAC Store!");
            }
        }
    },

    showNotification(title, body, icon = '/PHP/Introduction/MyStore/assets/img/logo.png') {
        if (Notification.permission === "granted") {
            const options = {
                body: body,
                icon: icon,
                badge: icon,
                vibrate: [200, 100, 200]
            };
            new Notification(title, options);
        }
    }
};

// Initialize on load
document.addEventListener('DOMContentLoaded', () => NotificationManager.init());

// Global helper for other scripts
window.showStoreNotification = (title, body) => NotificationManager.showNotification(title, body);
