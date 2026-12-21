<template>
    <div class="dropdown">
        <a href="#" class="nav-link dropdown-toggle" ref="toggleRef" @click.prevent="toggleDropdown">
            <i class="bi bi-bell-fill"></i>
            <span v-if="unreadCount > 0" class="navbar-badge badge text-bg-warning">{{ unreadCount }}</span>
        </a>

        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <span class="dropdown-item dropdown-header d-flex justify-content-between align-items-center">
                Notificações
                <button v-if="unreadCount > 0" class="btn btn-sm btn-link" @click="markAllAsRead">
                    Marcar todas como lidas
                </button>
            </span>

            <div class="dropdown-divider"></div>

            <div v-if="items.length === 0" class="dropdown-item text-muted text-center py-3">
                Nenhuma notificação nova.
            </div>

            <notification
                v-for="notification in items"
                :key="notification.id"
                :notification="notification"
                @read="markAsRead"
            />
        </div>
    </div>
</template>

<script>
import { mapState, mapActions, mapGetters } from 'vuex';
import Notification from './Notification.vue';
import { Dropdown } from 'bootstrap';

export default {
    components: { Notification },

    data() {
        return {
            dropdownInstance: null,
        };
    },

    computed: {
        ...mapState('notifications', ['items']),
        ...mapGetters('notifications', ['unreadCount']),
    },

    methods: {
        ...mapActions('notifications', ['loadNotifications', 'markAsRead', 'markAllAsRead']),

        toggleDropdown() {
            if (this.dropdownInstance) {
                this.dropdownInstance.toggle();
                this.loadNotifications();
            }
        },
    },

    mounted() {
        this.loadNotifications();
        this.dropdownInstance = new Dropdown(this.$refs.toggleRef);
    },
};
</script>