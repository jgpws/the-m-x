<?php

/**
 * Functions for Galleries and the Gallery Post Format
 */
function the_mx_word_to_int($value, $default = 0)
{
    $map = array(
    'one' => 1,
    'two' => 2,
    'three' => 3,
    'four' => 4,
    'five' => 5,
    'six' => 6,
    'seven' => 7,
    'eight' => 8,
    'nine' => 9,
    'ten' => 10,
    'eleven' => 11,
    'twelve' => 12,
    );

    if (isset($map[$value])) {
        return $map[$value];
    }

    $int = absint($value);
    return $int > 0 ? $int : $default;
}

function the_mx_get_gallery_columns()
{
    $raw_cols = get_theme_mod('the_mx_gal_col_count', 'default');
    $columns = the_mx_word_to_int($raw_cols, 3);

    // Clamp to valid WordPress gallery column range (1-9)
    return ($columns >= 1 && $columns <= 9) ? $columns : 3;
}

function the_mx_get_gallery_more_link($remaining)
{
    if ($remaining <= 0) {
        return '';
    }

    return sprintf(
        '<div class="more-images-link"><a href="%1$s">%2$s</a></div>',
        esc_url(get_permalink()),
        /* translators: %d: number of remaining images */
        sprintf(esc_html__('More Images (+%d)', 'the-m-x'), absint($remaining))
    );
}

function the_mx_get_gallery_thumbnail_limit()
{
    // Return 0 if the limiting checkbox is unchecked.
    if (! get_theme_mod('the_mx_enable_gallery_limiting', 1)) {
        return 0;
    }

    $limit_str = get_theme_mod('the_mx_limit_gal_thumbs', 'default');

    if ('default' === $limit_str) {
        return 6;
    }

    return the_mx_word_to_int($limit_str, 6);
}

function the_mx_limit_gallery_shortcode($return, $tag, $attr)
{
    global $the_mx_gallery_remaining;
    static $is_running = false;

    // Only target [gallery] on non-singular frontend views
    // (Using ! is_singular() covers both is_home() blog index AND static front pages/archives)
    if ($is_running || 'gallery' !== $tag || is_singular() || is_admin()) {
        return $return;
    }



    // Ensure $attr is an array
    if (! is_array($attr)) {
        $attr = array();
    }

    $attr['columns'] = the_mx_get_gallery_columns();
    $limit = the_mx_get_gallery_thumbnail_limit();
    $remaining = 0;


    // 2. Slice IDs if they exceed the limit
    if ($limit > 0 && ! empty($attr['ids'])) {
        $ids         = wp_parse_id_list($attr['ids']);
        $total_count = count($ids);

        if ($total_count > $limit) {
            $the_mx_gallery_remaining = $total_count - $limit;
            $attr['ids']              = implode(',', array_slice($ids, 0, $limit));
        }
    }

    // Render gallery_shortcode() with our modified $attr and short-circuit the original shortcode
    $is_running = true;
    $html       = gallery_shortcode($attr);
    $is_running = false;

    return $html;
}
add_filter('pre_do_shortcode_tag', 'the_mx_limit_gallery_shortcode', 10, 4);

function the_mx_customize_index_block_gallery($block_content, $parsed_block = array())
{
    if (is_singular() || is_admin() || empty($block_content)) {
        return $block_content;
    }

    $columns   = the_mx_get_gallery_columns();
    $limit     = the_mx_get_gallery_thumbnail_limit();
    $remaining = 0;

    // 1. Update columns-* class on the outer <figure class="wp-block-gallery"> safely
    $processor = new WP_HTML_Tag_Processor($block_content);
    if ($processor->next_tag(array('tag_name' => 'FIGURE', 'class_name' => 'wp-block-gallery'))) {
        for ($i = 1; $i <= 9; $i++) {
            $processor->remove_class('columns-' . $i);
        }
        $processor->add_class('columns-' . $columns);
        $block_content = $processor->get_updated_html();
    }

    // 2. Slice inner <figure class="wp-block-image"> elements if limit is active
    if ($limit > 0) {
        // Match each top-level inner <figure class="wp-block-image ...">...</figure>
        if (preg_match_all('/<figure\b[^>]*\bwp-block-image\b[^>]*>.*?<\/figure>/is', $block_content, $matches)) {
            $total_count = count($matches[0]);

            if ($total_count > $limit) {
                $remaining  = $total_count - $limit;
                the_mx_track_truncated_gallery_post(get_the_ID());
                $extra_html = array_slice($matches[0], $limit);

                // Remove only the excess figures from the end of the gallery
                foreach ($extra_html as $figure_to_remove) {
                    $pos = strrpos($block_content, $figure_to_remove);
                    if (false !== $pos) {
                        $block_content = substr_replace($block_content, '', $pos, strlen($figure_to_remove));
                    }
                }
            }
        }
    }

    return $block_content . the_mx_get_gallery_more_link($remaining);
}
add_filter('render_block_core/gallery', 'the_mx_customize_index_block_gallery', 10, 2);

function the_mx_track_truncated_gallery_post($post_id = null)
{
    static $truncated_posts = array();

    if (null !== $post_id) {
        $truncated_posts[absint($post_id)] = true;
    }

    return $truncated_posts;
}

function the_mx_suppress_duplicate_more_link($content)
{
    if (is_singular() || is_admin() || ! get_theme_mod('the_mx_hide_more_link', 1)) {
        return $content;
    }

    $truncated_posts = the_mx_track_truncated_gallery_post();
    $post_id         = get_the_ID();

    if ($post_id && ! empty($truncated_posts[$post_id])) {
        // Remove <p><a ... class="more-link">...</a></p> or standalone <a ... class="more-link">...</a>
        $content = preg_replace(
            '/<p[^>]*>\s*<a\b[^>]*\bmore-link\b[^>]*>.*?<\/a>\s*<\/p>|<a\b[^>]*\bmore-link\b[^>]*>.*?<\/a>/is',
            '',
            $content
        );
    }

    return $content;
}
add_filter('the_content', 'the_mx_suppress_duplicate_more_link', 12);

/* Function to use 300 x 300 size images by default 
 * via a filter and switch between large and thumbnail images
 * in single posts when 'Enable the gallery to be shown as a slider' 
 * is checked in the Customizer
 **/
// see https://amethystwebsitedesign.com/how-to-get-larger-images-in-a-wordpress-gallery/
function the_mx_gallery_atts($out, $pairs, $atts)
{
    if (get_theme_mod('the_mx_single_slider') == 1 && is_single()) {
        $atts = shortcode_atts(
            array(
            'size' => 'large',
            ),
            $atts
        );
    } else {
        $atts = shortcode_atts(
            array(
            'size' => 'the-mx-gallery-thumb',
            ),
            $atts
        );
    }

    $out['size'] = $atts['size'];

    return $out;
}
add_filter('shortcode_atts_gallery', 'the_mx_gallery_atts', 10, 3);
