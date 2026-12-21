import './bootstrap';
import './echo';
import './notification-listener';
import { createApp } from 'vue';
import store from './vuex/store';
import Notifications from './components/notifications/Notifications.vue';

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

function initProfileDropdown() {
    const toggleEl = document.getElementById('profile-dropdown-toggle');

    if (toggleEl) {
        const dropdown = new bootstrap.Dropdown(toggleEl);

        toggleEl.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropdown.toggle();
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProfileDropdown);
} else {
    initProfileDropdown();
}

const notificationsEl = document.getElementById('notifications-app');

if (notificationsEl) {
    createApp(Notifications)
        .use(store)
        .mount(notificationsEl);
}