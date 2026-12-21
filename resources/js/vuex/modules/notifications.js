import axios from 'axios';

export default {
    namespaced: true,

    state: {
        items: [],
    },

    mutations: {
        LOAD_NOTIFICATIONS(state, notifications) {
            state.items = notifications
        },

        MARK_AS_READ(state, id) {
            const index = state.items.findIndex(notification => notification.id == id)
            if (index !== -1) {
                state.items.splice(index, 1)
            }
        },

        MARK_ALL_AS_READ(state) {
            state.items = []
        },

        ADD_NOTIFICATION(state, notification) {
            state.items.unshift(notification)
        },
    },

    actions: {
        loadNotifications(context) {
            axios.get('/admin/notifications')
                .then(response => {
                    context.commit('LOAD_NOTIFICATIONS', response.data.notifications)
                })
        },

        markAsRead(context, id) {
            axios.post('/admin/notifications/read', { id })
                .then(() => context.commit('MARK_AS_READ', id))
        },

        markAllAsRead(context) {
            axios.post('/admin/notifications/read-all')
                .then(() => context.commit('MARK_ALL_AS_READ'))
        }
    },

    getters: {
        unreadCount: (state) => state.items.length,
    },
}