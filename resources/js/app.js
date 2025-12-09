/*
  Add custom scripts here
*/
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    forceTLS: true
});

// Add global AJAX error handler
$.ajaxSetup({
    error: function(jqXHR, textStatus, errorThrown) {
        if (jqXHR.status === 403 && jqXHR.responseJSON) {
            if (jqXHR.responseJSON.redirect_url) {
                window.location.href = jqXHR.responseJSON.redirect_url;
            }
        }
    }
});