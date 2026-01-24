<?php

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'not-pretty-style',
        get_template_directory_uri() . '/assets/css/app.css',
        [],
        '0.1.0'
    );
});
