(function ($) {
    'use strict';
    $('.themes-inn-starter-select').on('click', function () {
        const field = $(this).closest('.themes-inn-starter-media-field');
        const frame = wp.media({ title: $(this).data('title'), library: { type: 'image' }, multiple: false });
        frame.on('select', function () {
            const item = frame.state().get('selection').first().toJSON();
            field.find('input').val(item.id);
            field.find('.themes-inn-starter-preview').empty().append($('<img>', { src: item.url, alt: item.alt || '', css: { maxWidth: '100%', height: 'auto' } }));
        });
        frame.open();
    });
    $('.themes-inn-starter-remove').on('click', function () {
        const field = $(this).closest('.themes-inn-starter-media-field');
        field.find('input').val('0');
        field.find('.themes-inn-starter-preview').empty();
    });
})(jQuery);
