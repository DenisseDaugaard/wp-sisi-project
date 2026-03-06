<?php
// Test om functions.php kører
error_log("Astra Child functions.php is loaded!");

// tilføj egen css
add_action( 'wp_enqueue_scripts', function() {
    // Indlæs parent style
    wp_enqueue_style(
        'astra-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Indlæs child style EFTER parent
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_directory_uri().'/style.css',
        ['astra-parent-style'],
        wp_get_theme()->get('Version')
    );
     // Tilføj dit custom script
    wp_enqueue_script(
        'astra-child-custom', // handle
        get_stylesheet_directory_uri() . '/custom.js', // sti til filen
        ['jquery'], // afhængigheder
        wp_get_theme()->get('Version'), // version
        true // load i footer
    );
});