export default function notificationBell() {
    return {
        open: false,
        notifications: [],
        unreadCount: 0,
        polling: null,

        init() {
            this.fetchNotifications();
            this.polling = setInterval(() => {
                this.fetchNotifications();
            }, 60000);
        },

        destroy() {
            if (this.polling) {
                clearInterval(this.polling);
            }
        },

        fetchNotifications() {
            fetch('/notifications', {
                headers: { Accept: 'application/json' },
            })
                .then(r => r.json())
                .then(data => {
                    this.notifications = data.notifications;
                    this.unreadCount = data.unread_count;
                })
                .catch(() => {});
        },

        markAsRead(id) {
            fetch('/notifications/' + id + '/read', {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
            })
                .then(r => r.json())
                .then(() => {
                    this.fetchNotifications();
                })
                .catch(() => {});
        },

        markAllAsRead() {
            fetch('/notifications/read-all', {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
            })
                .then(r => r.json())
                .then(() => {
                    this.fetchNotifications();
                })
                .catch(() => {});
        },

        toggle() {
            this.open = !this.open;
        },

        clickOutside() {
            this.open = false;
        },
    };
}
