import store from './vuex/store';
import swal from 'sweetalert';

const typesNotifications = {
    postCommented: 'App\\Notifications\\PostCommented',
};

if (window.Laravel && window.Laravel.user) {
    window.Echo.private(`App.Models.User.${window.Laravel.user}`)
        .notification((notification) => {
            if (notification.type === typesNotifications.postCommented) {
                swal(
                    'Novo Comentário',
                    `O post "${notification.comment.post.title}" foi comentado por: ${notification.comment.user.name}`,
                    'info'
                );

                store.commit('ADD_NOTIFICATION', notification);
            }
        });
}