<?php

/**
 * Jetpack Compatibility File.
 *
 * @link https://jetpack.com/
 *
 * @package The_M.X.
 */

/**
 * Jetpack setup function.
 *
 * See: https://jetpack.com/support/infinite-scroll/
 * See: https://jetpack.com/support/responsive-videos/
 */
function the_mx_jetpack_setup()
{
    // Add theme support for Infinite Scroll.
    add_theme_support(
        'infinite-scroll',
        array(
        'container' => 'posts-loop',
        'render' => 'the_mx_infinite_scroll_render',
        'footer_widgets' => 'footer-widget-area',
        'footer' => 'page',
        'wrapper' => false,
        )
    );

    // Add theme support for Responsive Videos.
    add_theme_support('jetpack-responsive-videos');
}
add_action('after_setup_theme', 'the_mx_jetpack_setup');

/**
 * Default widths for Tiled Galleries
 */
function the_mx_tiled_gallery_width()
{
    return 1280;
}
add_filter('tiled_gallery_content_width', 'the_mx_tiled_gallery_width');

/**
 * Custom render function for Infinite Scroll.
 */
function the_mx_infinite_scroll_render()
{
    while (have_posts()) {
        the_post();
        if (is_search()) :
            get_template_part('template-parts/content', 'search');
      else :
          get_template_part('template-parts/content', get_post_format());
      endif;
    }
}
