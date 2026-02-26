jQuery(document).ready(function ($) {
    $('.referall-upload-logo').click(function (e) {
        e.preventDefault();
        var custom_uploader = wp.media({
            title: 'Select Logo',
            button: { text: 'Use this image' },
            multiple: false
        }).on('select', function () {
            var attachment = custom_uploader.state().get('selection').first().toJSON();
            $('#referall_logo').val(attachment.url);
            $('#referall_logo_preview').attr('src', attachment.url).show();
        }).open();
    });
});
