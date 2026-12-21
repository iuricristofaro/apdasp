<template>
    <div class="dropdown-item d-flex justify-content-between align-items-start border-bottom py-2">
        <div>
            <p class="mb-1 small">{{ notification.data.message }}</p>
            <small class="text-muted">{{ formattedDate }}</small>
        </div>
        <button class="btn btn-sm btn-link p-0" @click="$emit('read', notification.id)">
            <i class="bi bi-check2"></i>
        </button>
    </div>
</template>

<script>
export default {
    props: {
        notification: {
            type: Object,
            required: true,
        },
    },

    computed: {
        formattedDate() {
            return new Date(this.notification.created_at).toLocaleString('pt-BR');
        },
    },
};
</script>