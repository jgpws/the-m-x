<?php

/**
 * The M.X. Theme Customizer- front end display.
 *
 * @package The_M.X.
 */

require get_template_directory() . '/inc/colors/color-schemes-display.php';

function the_mx_hero_widgets_styles()
{
    $enqueue_main_style = wp_enqueue_style('the-mx-style', get_stylesheet_uri());
    $hero_widgets_color = get_theme_mod('the_mx_herotext_color', 'white');
    $hero_widgets_align = get_theme_mod('the_mx_herotext_alignment', 'center');
    $layout = get_theme_mod('the_mx_layout', 'centered');

    if ($hero_widgets_color === 'white') {
        $hero_widgets_css = '
/* Hero widgets color */
#custom-header .hero-widgets-wrap .widget {
  color: var(--primary-text-color-white);
}';
        wp_add_inline_style('the-mx-style', $hero_widgets_css);
    } else {
        $hero_widgets_css = '
/* Hero widgets color */
#custom-header .hero-widgets-wrap .widget {
  color: rgba(0, 0, 0, 0.87);
}';
        wp_add_inline_style('the-mx-style', $hero_widgets_css);
    }

    if ($hero_widgets_align === 'left') {
        $hero_widgets_align_css = '
/* Hero widgets align */
#custom-header .hero-widgets-wrap .widget-title {
  margin-left: 0;
  text-align: left;
}

@media screen and (min-width: 37.5em) {
  #custom-header .hero-widgets-wrap {
    margin-left: 2.5%;
    margin-right: 47.5%;
  }
}

@media screen and (min-width: 80em) {
  #custom-header .hero-widgets-wrap {
    margin-left: 3%;
    margin-right: 64%;
  }
}';
        wp_add_inline_style('the-mx-style', $hero_widgets_align_css);
    } elseif ($hero_widgets_align === 'right') {
        $hero_widgets_align_css = '
#custom-header .hero-widgets-wrap .widget {
  text-align: left;
}

#custom-header .hero-widgets-wrap .widget-title {
  margin-left: 0;
  text-align: left;
}

@media screen and (min-width: 37.5em) {
  #custom-header .hero-widgets-wrap {
    margin-left: 47.5%;
    margin-right: 2.5%;
  }
}

@media screen and (min-width: 80em) {
  #custom-header .hero-widgets-wrap {
    margin-left: 64%;
    margin-right: 3%;
  }
}';
        wp_add_inline_style('the-mx-style', $hero_widgets_align_css);
    } else {
        return;
    }
}
add_action('wp_enqueue_scripts', 'the_mx_hero_widgets_styles');

// shows either a default or a custom title in the Image Grid page template
function the_mx_showmore_title_render()
{
    $more_button_title = get_theme_mod('the_mx_customize_showmore_title', esc_html__('More Posts', 'the-m-x'));
    if ($more_button_title != '') {
        echo esc_html($more_button_title);
    } else {
        echo esc_html__('More posts', 'the-m-x');
    }
}
