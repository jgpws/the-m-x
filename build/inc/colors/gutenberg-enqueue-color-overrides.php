<?php

/**
 * Overrides for theme.json colors on the frontend.
 *
 * Accords to Customizer color schemes 
 **/
function the_mx_gutenberg_json_color_overrides()
{
    $color_choices = get_theme_mod('the_mx_color_scheme', 'default');

    // Sanitize the key for safety
    $customizer_slug = sanitize_file_name($color_choices);

    // Convert underscores in Customizer keys to dashes
    $file_slug = str_replace('_', '-', $customizer_slug);

    // Build the relative path from the theme root
    $scheme_path = "css/source/block-editor/style-{$file_slug}.css";

    // In the backend, load files into the Block Editor iframe
    if (is_admin()) {
        add_editor_style('css/minfiles/gutenberg-editor-styles.min.css');

        // Load the converted color scheme file second so it overrides defaults
        if (file_exists(get_theme_file_path($scheme_path))) {
            add_editor_style($scheme_path);
        }
    }

    // In the frontend, enqueue files on the live website
    add_action(
        'wp_enqueue_scripts',
        function () use ($scheme_path) {
            // Enqueue the chosen color scheme file
            if (file_exists(get_theme_file_path($scheme_path))) {
                wp_enqueue_style('the-mx-color-scheme', get_theme_file_uri($scheme_path), array('the-mx-style'), '1.0.0');
            }
        }
    );
}
add_action('after_setup_theme', 'the_mx_gutenberg_json_color_overrides');
