jQuery(document).ready(function($) {
    $('.notify-color-field').wpColorPicker();

    $('#new-notification').on('click', function() {
        $('#notification-settings').toggle();
    });
});
