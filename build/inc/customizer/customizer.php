<?php

/**
 * The M.X. Theme Customizer.
 *
 * @package The_M.X.
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */

/* Table of Contents
 *
 * Customizer Settings and controls
 * Color Scheme functions
 * Preview Script enqueueing
 * Customizer Controls
 * Sanitization functions
 */


/* Customizer Settings and Controls */

function the_mx_customize_register($wp_customize)
{
    $wp_customize->get_setting('blogname')->transport         = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport  = 'postMessage';
    $wp_customize->get_setting('header_textcolor')->transport = 'postMessage';

    $wp_customize->get_section('colors')->title = esc_html__('Color Schemes', 'the-m-x');
    $wp_customize->get_section('colors')->description = sprintf(
    /* translators: %1$s: opening html paragraph tag, %2$s: closing html paragraph tag, %3$s: html link -> <a href="https://m2.material.io/design/color/the-color-system.html/tools-for-picking-colors">, %4$s: closing link tag */
        '%1$s' . esc_html__('Choose an alternate color scheme.', 'the-m-x') . '%2$s %1$s' . esc_html__('For more information on creating a custom color scheme, see the %3$sGoogle Material Design Color%4$s page as a guideline.', 'the-m-x') . '%2$s %1$s' . esc_html__('* To restore the default background color: Select Color, then select Default.', 'the-m-x') . '%2$s',
        '<p>',
        '</p>',
        '<a href="https://m2.material.io/design/color/the-color-system.html#tools-for-picking-colors" target="_blank">',
        '</a>'
    );

    $color_scheme = the_mx_get_color_scheme();

    $wp_customize->add_setting(
        'the_mx_color_scheme',
        array(
        'default' => 'default',
        'sanitize_callback' => 'the_mx_sanitize_color_scheme',
        'transport' => 'postMessage',
        )
    );

    $wp_customize->add_control(
        'the_mx_color_scheme',
        array(
        'label' => esc_html__('Color Scheme', 'the-m-x'),
        'section' => 'colors',
        'type' => 'select',
        'choices' => the_mx_get_color_scheme_choices(),
        'priority' => 1,
        )
    );

    $wp_customize->add_setting(
        'the_mx_base',
        array(
        'default' => $color_scheme[10],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );


    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_base',
            array(
            'label' => esc_html__('Base Color', 'the-m-x'),
            'description' => esc_html__('Color behind content area and submenus, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_base',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_primary_1',
        array(
        'default' => $color_scheme[1],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_primary_1',
            array(
            'label' => esc_html__('Primary Color 500', 'the-m-x'),
            'description' => esc_html__('Color for the title bar, footer, links, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_primary_1',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_primary_2',
        array(
        'default' => $color_scheme[2],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_primary_2',
            array(
            'label' => esc_html__('Primary Color 700', 'the-m-x'),
            'description' => esc_html__('Color for the header button panel, main site navigation in desktop view, link hover, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_primary_2',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_primary_3',
        array(
        'default' => $color_scheme[3],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_primary_3',
            array(
            'label' => esc_html__('Primary Color 900', 'the-m-x'),
            'description' => esc_html__('Background color for post meta links.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_primary_3',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_primary_5',
        array(
        'default' => $color_scheme[9],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_primary_5',
            array(
            'label' => esc_html__('Primary Color 50', 'the-m-x'),
            'description' => esc_html__('Color behind preformatted text, tables, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_primary_5',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_primary_4',
        array(
        'default' => $color_scheme[4],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_primary_4',
            array(
            'label' => esc_html__('Primary Color 200', 'the-m-x'),
            'description' => esc_html__('Color behind content navigation bar, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_primary_4',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_accent_1',
        array(
        'default' => $color_scheme[5],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_accent_1',
            array(
            'label' => esc_html__('Accent Color 500', 'the-m-x'),
            'description' => esc_html__('Button colors, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_accent_1',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_accent_2',
        array(
        'default' => $color_scheme[6],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_accent_2',
            array(
            'label' => esc_html__('Accent Color 700', 'the-m-x'),
            'description' => esc_html__('Button hover colors, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_accent_2',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_accent_3',
        array(
        'default' => $color_scheme[7],
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'the_mx_accent_3',
            array(
            'label' => esc_html__('Accent Color 900', 'the-m-x'),
            'description' => esc_html__('Navigation and widget link hover colors, etc.', 'the-m-x'),
            'section' => 'colors',
            'settings' => 'the_mx_accent_3',
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_base_reverse_to_white',
        array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_base_reverse_to_white',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Reverse text against base color to white', 'the-m-x'),
        'description' => esc_html__('Use this setting when the Base color is dark.'),
        'section' => 'colors',
        'settings' => 'the_mx_base_reverse_to_white',
        )
    );

    $wp_customize->add_setting(
        'the_mx_reverse_to_white',
        array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_reverse_to_white',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Reverse text against the background to white.', 'the-m-x'),
        'description' => esc_html__('Use this setting with an overall dark color scheme. In a Custom color scheme, use when the Background and Primary Color Light Variant are set to a dark color.', 'the-m-x'),
        'section' => 'colors',
        'settings' => 'the_mx_reverse_to_white',
        )
    );

    $wp_customize->add_setting(
        'the_mx_reverse_to_black',
        array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_reverse_to_black',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Reverse supporting colors to black.', 'the-m-x'),
        'description' => esc_html__('Use this setting if all four primary colors are set to a very light color.', 'the-m-x'),
        'section' => 'colors',
        'settings' => 'the_mx_reverse_to_black',
        )
    );

    /* Header images settings */
    // Change title of Header Image section to Hero Image
    // from http://natko.com/changing-default-wordpress-theme-customization-api-sections/
    $wp_customize->get_section('header_image')->title = esc_html__('Hero Image/Header', 'the-m-x');

    $wp_customize->add_setting(
        'the_mx_block_header',
        array(
        'default' => 0,
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_block_header',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Use Blocks/Pattern for the Header.', 'the-m-x'),
        'description' => wp_kses(
            sprintf(
            /* translators: %1$s: html paragraph opening tag, %2$s: html paragraph closing tag, %3$s: html strong opening tag, %4$s: html strong closing tag, %5$s: Site Editor Headers link */
                __('%1$sYou can edit an existing header from the %3$s<a href="%5$s">Patterns</a>%4$s admin page.%2$s', 'the-m-x'),
                '<p>',
                '</p>',
                '<strong>',
                '</strong>',
                esc_url(
                    admin_url(
                        'site-editor.php?p=%2Fpattern&postType=wp_template_part&categoryId=header
'
                    )
                )
            ),
            array(
            'p' => array(),
            'strong' => array(),
            'a' => array(
            'href' => array(),
            )
            ),
        ),
        'section' => 'header_image',
        'priority' => 5,
        )
    );

    $wp_customize->add_setting(
        'the_mx_herotext_color',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 'white',
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_herocolors',
        'sanitize_js_callback' => 'the_mx_sanitize_herocolors',
        )
    );

    $wp_customize->add_control(
        'the_mx_herotext_color',
        array(
        'type' => 'radio',
        'default' => 'white',
        'label' => esc_html__('Choose hero image text color.', 'the-m-x'),
        'description' => sprintf(
        /* translators: %3$s: link to internal webpage -> <a href="' . admin_url() . 'customize.php?autofocus[section]=sidebar-widgets-hero-image-widget">, %4$s: </a> */
            '%1$s' . esc_html__('Use this option when a %3$sHero Image Widget%4$s is displayed. A Current header (Hero Image) must be selected first before the Hero Image Widget will display in the Widgets section.', 'the-m-x') . '%2$s %1$s' . esc_html__('White text is best used for an image with a dark background, while black text works with images with a light background.', 'the-m-x') . '%2$s',
            '<p>',
            '</p>',
            '<a href="' . esc_url(admin_url()) . 'customize.php?autofocus[section]=sidebar-widgets-hero-image-widget">',
            '</a>'
        ),
        'section' => 'header_image',
        'priority' => 40,
        'choices' => array(
        'white' => esc_html__('White text', 'the-m-x'),
        'black' => esc_html__('Black text', 'the-m-x'),
        ),
        )
    );

    $wp_customize->add_setting(
        'the_mx_herotext_alignment',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 'center',
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_heroalign',
        'sanitize_js_callback' => 'the_mx_sanitize_heroalign',
        )
    );

    $wp_customize->add_control(
        'the_mx_herotext_alignment',
        array(
        'type' => 'radio',
        'label' => esc_html__('Align the hero image text.', 'the-m-x'),
        'section' => 'header_image',
        'priority' => 50,
        'choices' => array(
        'left' => esc_html__('Left', 'the-m-x'),
        'center' => esc_html__('Center', 'the-m-x'),
        'right' => esc_html__('Right', 'the-m-x'),
        ),
        )
    );

    $wp_customize->add_setting(
        'the_mx_homepage_only',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        'sanitize_js_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_homepage_only',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Display Hero Image on the home page only.', 'the-m-x'),
        'section' => 'header_image',
        'priority' => 50,
        )
    );

    /* Layout settings */
    function the_mx_render_posts_loop_partial()
    {
        // Used in Layout and Gallery sections
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content', get_post_format());
            endwhile;
        endif;
    }

    $wp_customize->add_section(
        'the_mx_layout_section',
        array(
        'title' => esc_html__('Layout', 'the-m-x'),
        'priority' => 65,
        )
    );

    $wp_customize->add_setting(
        'the_mx_layout',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'transport' => 'postMessage',
        'default' => 'centered',
        'sanitize_callback' => 'the_mx_sanitize_layout_choices',
        )
    );

    $wp_customize->add_control(
        'the_mx_layout',
        array(
        'type' => 'radio',
        'label' => esc_html__('Choose a layout for the blog homepage.', 'the-m-x'),
        'description' => sprintf(
            '%1$s' . esc_html__('* The Centered, Wide and Two by Two layouts affect widths of 1280 pixels and above.', 'the-m-x') . '%2$s %1$s' . esc_html__('* The Wide and Full layouts affect all pages.', 'the-m-x') . '%2$s',
            '<p>',
            '</p>'
        ),
        'section' => 'the_mx_layout_section',
        'choices' => array(
        'centered' => esc_html__('Centered- Posts stacked vertically.', 'the-m-x'),
        'wide' => esc_html__('Wide- Posts stacked vertically with a wide content area.', 'the-m-x'),
        'full' => esc_html__('Full- Posts/Pages span full width', 'the-m-x'),
        'twobytwo' => esc_html__('Two by two- A grid of posts two across the screen', 'the-m-x'),
        'imagegrid' => esc_html__('Image grid- A grid designed for image or gallery posts, supporting only featured images and captions.', 'the-m-x'),
        ),
        'priority' => 10,
        )
    );

    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial(
            'the_mx_layout',
            array(
            'selector' => '#main .posts-loop',
            'container_inclusive' => false, // Keeps <div class="posts-loop"> intact
            'render_callback' => 'the_mx_render_posts_loop_partial'
            )
        );
    }

    $wp_customize->add_setting(
        'the_mx_sidebar_layout',
        array(
        'capability' => 'edit_theme_options',
        'transport' => 'postMessage',
        'default' => 'overlay',
        'sanitize_callback' => 'the_mx_sanitize_sidebar_choices',
        )
    );

    $wp_customize->add_control(
        'the_mx_sidebar_layout',
        array(
        'type' => 'radio',
        'label' => esc_html__('Choose from three sidebar layouts.', 'the-m-x'),
        'section' => 'the_mx_layout_section',
        'choices' => array(
        'overlay' => esc_html__('Sliding Overlay (default)', 'the-m-x'),
        'right' => esc_html__('Right Sidebar', 'the-m-x'),
        'left' => esc_html__('Left Sidebar', 'the-m-x'),
        ),
        'priority' => 20,
        )
    );

    $wp_customize->add_setting(
        'the_mx_contentlength_choices',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 'full',
        'sanitize_callback' => 'the_mx_sanitize_contentlength_choices'
        )
    );

    $wp_customize->add_control(
        'the_mx_contentlength_choices',
        array(
        'type' => 'radio',
        'label' => esc_html__('Content Length', 'the-m-x'),
        'description' => esc_html__('Choose between full length content or excerpts on the blog posts page.', 'the-m-x'),
        'section' => 'the_mx_layout_section',
        'choices' => array(
        'full' => esc_html__('Full Content', 'the-m-x'),
        'excerpt' => esc_html__('Excerpt', 'the-m-x'),
        ),
        'priority' => 30,
        )
    );

    /* Page Template Settings */
    include_once get_stylesheet_directory() . '/inc/customizer/dropdown-category.php';

    $wp_customize->add_panel(
        'the_mx_page_templates',
        array(
        'title' => esc_html__('Page Template Customizations', 'the-m-x'),
        'description' => esc_html__('In this section are customizations for some of the page templates that can be applied to a custom home page.', 'the-m-x'),
        'active_callback' => 'the_mx_page_callback',
        )
    );

    $wp_customize->add_section(
        'the_mx_imagegrid_template',
        array(
        'title' => esc_html__('Image Grid', 'the-m-x'),
        'description' => esc_html__('Customize the Image Grid page template.', 'the-m-x'),
        'panel' => 'the_mx_page_templates',
        'active_callback' => 'the_mx_page_callback',
        )
    );

    $wp_customize->add_setting(
        'the_mx_cat_dropdown_1',
        array(
        'type' => 'theme_mod',
        'default' => 0,
        'sanitize_callback' => 'absint',
        )
    );

    $wp_customize->add_control(
        new The_MX_Category_Control(
            $wp_customize,
            'the_mx_cat_dropdown_1',
            array(
            'section' => 'the_mx_imagegrid_template',
            'label' => esc_html__('Choose a category of posts to display on the Image Grid page', 'the-m-x'),
            )
        )
    );

    $wp_customize->add_setting(
        'the_mx_select_cat_numposts',
        array(
        'type' => 'theme_mod',
        'default' => 'all',
        'sanitize_callback' => 'the_mx_sanitize_cat_numposts',
        )
    );

    $wp_customize->add_control(
        'the_mx_select_cat_numposts',
        array(
        'section' => 'the_mx_imagegrid_template',
        'label' => esc_html__('Choose the number of posts to show', 'the-m-x'),
        'type' => 'select',
        'choices' => array(
        'all' => esc_html__('Show all image grid posts', 'the-m-x'),
        'one' => esc_html__('1', 'the-m-x'),
        'two' => esc_html__('2', 'the-m-x'),
        'three' => esc_html__('3', 'the-m-x'),
        'four' => esc_html__('4', 'the-m-x'),
        'five' => esc_html__('5', 'the-m-x'),
        'six' => esc_html__('6', 'the-m-x'),
        'seven' => esc_html__('7', 'the-m-x'),
        'eight' => esc_html__('8', 'the-m-x'),
        'nine' => esc_html__('9', 'the-m-x'),
        'ten' => esc_html__('10', 'the-m-x'),
        'eleven' => esc_html__('11', 'the-m-x'),
        'twelve' => esc_html__('12', 'the-m-x'),
        )
        )
    );

    $wp_customize->add_setting(
        'the_mx_add_showmore_button',
        array(
        'type' => 'theme_mod',
        'default' => 0,
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_add_showmore_button',
        array(
        'section' => 'the_mx_imagegrid_template',
        'label' => esc_html__('More posts', 'the-m-x'),
        'description' => sprintf(
        /* translators: %1$s, %2$s: <strong>, </strong> */
            esc_html__('Add a customizable %1$sMore Posts%2$s button below the posts that links to the posts&rsquo; category page.', 'the-m-x'),
            '<strong>',
            '</strong>'
        ),
        'type' => 'checkbox',
        )
    );

    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial(
            'the_mx_add_showmore_button',
            array(
            'selector' => '.page-template-template-image-grid .more-link-wrapper',
            'container_inclusive' => false, // Replaces the inside of .more-link-wrapper, keeping the wrapper intact
            'render_callback' => 'the_mx_render_imagegrid_more_link',
            )
        );
    }

    $wp_customize->add_setting(
        'the_mx_customize_showmore_title',
        array(
        'type' => 'theme_mod',
        'default' => esc_html__('More Posts', 'the-m-x'),
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'the_mx_customize_showmore_title',
        array(
        'section' => 'the_mx_imagegrid_template',
        'label' => esc_html__('Change the title of the More Posts button', 'the-m-x'),
        'type' => 'text',
        )
    );

    $wp_customize->selective_refresh->add_partial(
        'the_mx_customize_showmore_title',
        array(
        'selector' => '.page-template-template-image-grid .more-link',
        'container_inclusive' => false,
        'render_callback' => 'the_mx_showmore_title_render', // in customizer-frontend.php
        )
    );

    /* Gallery Settings */
    $wp_customize->add_section(
        'the_mx_gallery_settings',
        array(
        'title' => esc_html__('Gallery Settings', 'the-m-x'),
        'description' => sprintf('%1$s' . esc_html__('* These settings only apply to galleries displayed on the blog index page.', 'the-m-x') . '%2$s%1$s' . esc_html__('** This setting disables Colorbox on single posts.', 'the-m-x'), '<p>', '</p>'),
        )
    );

    $wp_customize->add_setting(
        'the_mx_enable_colorbox',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 0,
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        'sanitize_js_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_enable_colorbox',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Show the gallery inside Colorbox.', 'the-m-x'),
        'description' => esc_html__('Display the gallery posts inside of a Colorbox overlay.', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        )
    );

    // Placeholder setting for Jetpack Carousel notice
    $wp_customize->add_setting(
        'the_mx_colorbox_jetpack_notice',
        array(
        'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Control(
            $wp_customize,
            'the_mx_colorbox_jetpack_notice',
            array(
            'section' => 'the_mx_gallery_settings',
            'type' => 'hidden',
            'description' => sprintf(
                '<div class="notice notice-info inline" style"margin: 4px 0 0;"><p>%s</p></div>',
                esc_html__('Colorbox is currently disabled because Jetpack Carousel is active', 'the-m-x')
            ),
            'active_callback' => 'the_mx_is_jetpack_carousel_active',
            ),
        )
    );

    $wp_customize->add_setting(
        'the_mx_single_slider',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 0,
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        'sanitize_js_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_single_slider',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Show the gallery as a slider on single posts, pages and custom post types.**', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        )
    );

    $wp_customize->add_setting(
        'the_mx_gal_col_count',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 'three',
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_colchoices',
        'sanitize_js_callback' => 'the_mx_sanitize_colchoices',
        )
    );

    $wp_customize->add_control(
        'the_mx_gal_col_count',
        array(
        'type' => 'select',
        'label' => esc_html__('Change the column count*', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        'choices' => array(
        'default' => esc_html__('Select a column number', 'the-m-x'),
        'one' => esc_html__('1', 'the-m-x'),
        'two' => esc_html__('2', 'the-m-x'),
        'three' => esc_html__('3', 'the-m-x'),
        'four' => esc_html__('4', 'the-m-x'),
        'five' => esc_html__('5', 'the-m-x'),
        'six' => esc_html__('6', 'the-m-x'),
        'seven' => esc_html__('7', 'the-m-x'),
        'eight' => esc_html__('8', 'the-m-x'),
        'nine' => esc_html__('9', 'the-m-x'),
        ),
        )
    );

    $wp_customize->add_setting(
        'the_mx_enable_gallery_limiting',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 1,
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_enable_gallery_limiting',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Enable/Disable limiting of gallery thumbnails.', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        )
    );

    $wp_customize->add_setting(
        'the_mx_limit_gal_thumbs',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 'six',
        'transport' => 'postMessage',
        'sanitize_callback' => 'the_mx_sanitize_thumbschoices',
        'sanitize_js_callback' => 'the_mx_sanitize_thumbschoices',
        )
    );

    $wp_customize->add_control(
        'the_mx_limit_gal_thumbs',
        array(
        'type' => 'select',
        'label' => esc_html__('Limit the number of gallery thumbnails on posts/pages*', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        'choices' => array(
        'default' => esc_html__('Select number of gallery thumbnails', 'the-m-x'),
        'one' => esc_html__('1', 'the-m-x'),
        'two' => esc_html__('2', 'the-m-x'),
        'three' => esc_html__('3', 'the-m-x'),
        'four' => esc_html__('4', 'the-m-x'),
        'five' => esc_html__('5', 'the-m-x'),
        'six' => esc_html__('6', 'the-m-x'),
        'seven' => esc_html__('7', 'the-m-x'),
        'eight' => esc_html__('8', 'the-m-x'),
        'nine' => esc_html__('9', 'the-m-x'),
        'ten' => esc_html__('10', 'the-m-x'),
        'eleven' => esc_html__('11', 'the-m-x'),
        'twelve' => esc_html__('12', 'the-m-x'),
        ),
        )
    );

    $wp_customize->add_setting(
        'the_mx_hide_more_link',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 1,
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_hide_more_link',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Hide the Read More link when the Gallery is on the blog posts page.', 'the-m-x'),
        'section' => 'the_mx_gallery_settings',
        )
    );

    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial(
            'the_mx_enable_gallery_limiting',
            array(
            // Target the post content wrapper containing the gallery block
            'selector' => '.posts-loop',
            // Include any related controls
            'settings' => array('the_mx_enable_gallery_limiting', 'the_mx_gal_col_count', 'the_mx_limit_gal_thumbs', 'the_mx_hide_more_link'),
            'render_callback' => 'the_mx_render_posts_loop_partial',
            'container_inclusive' => false,
            'fallback_refresh' => true,
            )
        );
    }

    /* Animation */
    $wp_customize->add_section(
        'the_mx_animation_settings',
        array(
        'title' => esc_html__('Animation', 'the-m-x'),
        'description' => esc_html__('In this section, you can enable skrollr and animate.css animations.', 'the-m-x'),
        )
    );

    $wp_customize->add_setting(
        'the_mx_skrollr_animations',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 0,
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        'sanitize_js_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_skrollr_animations',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Enable animations on scroll, including fade-in of gallery images (with skrollr.js) on the blog homepage.', 'the-m-x'),
        'section' => 'the_mx_animation_settings',
        )
    );

    $wp_customize->add_setting(
        'the_mx_animate_css',
        array(
        'type' => 'theme_mod',
        'capability' => 'edit_theme_options',
        'default' => 1,
        'sanitize_callback' => 'the_mx_sanitize_checkbox',
        'sanitize_js_callback' => 'the_mx_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'the_mx_animate_css',
        array(
        'type' => 'checkbox',
        'label' => esc_html__('Enable simple animations with animate.css and CSS3.', 'the-m-x'),
        'section' => 'the_mx_animation_settings',
        )
    );
}
add_action('customize_register', 'the_mx_customize_register');

/* WooCommerce Customizer controls */

function the_mx_wc_customize_register($wp_customize)
{
    if (is_woocommerce_activated()) {
        $wp_customize->add_setting(
            'the_mx_enable_wc_sidebar',
            array(
            'type' => 'theme_mod',
            'default' => 0,
            'sanitize_callback' => 'the_mx_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'the_mx_enable_wc_sidebar',
            array(
            'type' => 'checkbox',
            'label' => esc_html__('Enable a separate sidebar for WooCommerce shop/product page.', 'the-m-x'),
            'section' => 'the_mx_layout_section',
            'priority' => 22,
            )
        );

        $wp_customize->add_setting(
            'the_mx_wc_sidebar_layout',
            array(
            'type' => 'theme_mod',
            'transport' => 'postMessage',
            'default' => 'right',
            'sanitize_callback' => 'the_mx_sanitize_wc_layout_choices',
            )
        );

        $wp_customize->add_control(
            'the_mx_wc_sidebar_layout',
            array(
            'type' => 'radio',
            'label' => esc_html__('Choose from two WooCommerce store sidebar layouts.', 'the-m-x'),
            'choices' => array(
            'right' => esc_html__('Right Sidebar', 'the-m-x'),
            'left' => esc_html__('Left Sidebar', 'the-m-x'),
            ),
            'section' => 'the_mx_layout_section',
            'priority' => 25,
            )
        );

        $wp_customize->add_setting(
            'the_mx_wc_sidebar_onpage',
            array(
            'type' => 'theme_mod',
            'default' => 0,
            'sanitize_callback' => 'the_mx_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'the_mx_wc_sidebar_onpage',
            array(
            'type' => 'checkbox',
            'label' => esc_html__('Show the sidebar only on Single product page.', 'the-m-x'),
            'section' => 'the_mx_layout_section',
            'priority' => 27,
            )
        );

        $wp_customize->add_section(
            'the_mx_store_options',
            array(
            'title' => esc_html__('Store Options', 'the-m-x'),
            'description' => esc_html__('Optional features for your WooCommerce store.', 'the-m-x'),
            )
        );

        $wp_customize->add_setting(
            'the_mx_show_cart_icon',
            array(
            'default' => 0,
            'sanitize_callback' => 'the_mx_sanitize_checkbox',
            )
        );

        $wp_customize->add_control(
            'the_mx_show_cart_icon',
            array(
            'type' => 'checkbox',
            'label' => esc_html__('Show cart icon in the header on WooCommerce pages.', 'the-m-x'),
            'section' => 'the_mx_store_options',
            )
        );
    }
}
add_action('customize_register', 'the_mx_wc_customize_register');

/* Color Scheme functions */

require get_template_directory() . '/inc/colors/color-scheme-functions.php';


/* Preview script enqueueing */

function the_mx_customize_preview_js()
{
    wp_enqueue_script('the-mx-customizer', get_template_directory_uri() . '/js/source/customize-preview.js', array('customize-preview'), filemtime(get_template_directory() . '/js/source/customize-preview.js'), true);
    wp_localize_script('the-mx-customizer', 'colorScheme', the_mx_color_scheme_array());
}
add_action('customize_preview_init', 'the_mx_customize_preview_js');


/* Customizer Controls */

/**
 * Customizer Controls functionality
 */
function the_mx_customizer_controls()
{
    wp_enqueue_script('the-mx-customizer-controls', get_template_directory_uri() . '/js/source/customize-controls.js', array(), filemtime(get_template_directory() . '/js/source/customize-controls.js'), true);

    wp_add_inline_script(
        'the-mx-customizer-controls',
        'const theMxCustomizerData = ' . wp_json_encode(
            array(
            'isJetpackCarouselActive' => (bool) the_mx_is_jetpack_carousel_active(),
            )
        ) . ';',
        'before'
    );

    if (is_woocommerce_activated()) {
        wp_enqueue_script('the-mx-wc-customizer-controls', get_template_directory_uri() . '/js/source/wc-customize-controls.js', array(), filemtime(get_template_directory() . '/js/source/wc-customize-controls.js'), true);
    }
}
add_action('customize_controls_enqueue_scripts', 'the_mx_customizer_controls');

/**
 * Binds color scheme JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function the_mx_customize_color_scheme_controls()
{
    $js_path = '/js/source/color-scheme-control.js';
    $js_dir = get_template_directory() . $js_path;
    $js_uri = get_template_directory_uri() . $js_path;

    // Cache-busting
    $version = file_exists($js_dir) ? filemtime($js_dir) : '2.0.0';

    // Enqueue sidebar controls script
    wp_enqueue_script('the-mx-color-scheme-control', $js_uri, array('customize-controls', 'wp-util'), $version, true);
    if (function_exists('the_mx_color_scheme_array')) {
        wp_localize_script(
            'the-mx-color-scheme-control',
            'colorScheme',
            the_mx_color_scheme_array()
        );
    }
}
add_action('customize_controls_enqueue_scripts', 'the_mx_customize_color_scheme_controls');

/* Sanitization functions */
function the_mx_sanitize_checkbox($input)
{
    if ($input == 1) {
        return 1;
    } else {
        return '';
    }
}

if (! function_exists('the_mx_sanitize_color_scheme')) :
    function the_mx_sanitize_color_scheme($value)
    {
        $color_schemes = the_mx_get_color_scheme_choices();

        if (! array_key_exists($value, $color_schemes)) {
            $value = 'default';
        }

        return $value;
    }
endif;

function the_mx_sanitize_layout_choices($input)
{
    // Clean the input to lowercase alphanumeric strings first
    $slug = sanitize_key($input);

    // Explicit list of options matching the UI choices
    $valid_choices = array('centered', 'wide', 'full', 'twobytwo', 'imagegrid');

    // If it's valid, return it; otherwise, fall back to the safe default
    return (in_array($slug, $valid_choices, true)) ? $slug : 'centered';
}

function the_mx_sanitize_wc_layout_choices($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('right', 'left');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'right';
}

function the_mx_sanitize_sidebar_choices($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('overlay', 'right', 'left');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'overlay';
}

function the_mx_sanitize_contentlength_choices($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('full', 'excerpt');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'full';
}

function the_mx_sanitize_colchoices($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('default', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'default';
}

function the_mx_sanitize_thumbschoices($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('default', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'default';
}

function the_mx_sanitize_cat_numposts($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('all', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'all';
}

function the_mx_sanitize_herocolors($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('white', 'black');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'white';
}

function the_mx_sanitize_heroalign($input)
{
    $slug = sanitize_key($input);
    $valid_choices = array('left', 'center', 'right');

    return (in_array($slug, $valid_choices, true)) ? $slug : 'center';
}

/* Helper functions */

function the_mx_page_callback()
{
    return is_page();
}

function the_mx_wc_sidebar_choosepages()
{
    /* This function displays a sidebar
    * on a WooCommerce page
    * depending on whether it is a shop or product page
    */

    // First check if WooCommerce sidebar is enabled
    $wc_sidebar_enabled = get_theme_mod('the_mx_enable_wc_sidebar', 0);

    if (is_woocommerce_activated() && $wc_sidebar_enabled) {
        $wc_sidebar_choices = get_theme_mod('the_mx_wc_sidebar_onpage', 0);

        if ($wc_sidebar_choices == 1) {
            if (is_product()) {
                get_sidebar('wc');
            }
        } else {
            if (is_woocommerce()) {
                get_sidebar('wc');
            }
        }
    }
}

function the_mx_cart_icon_switcher()
{

    // Check if cart icon is enabled
    $wc_cart_icon_enabled = get_theme_mod('the_mx_show_cart_icon', 0);

    if (is_woocommerce_activated() && $wc_cart_icon_enabled) { ?>
    <a class="cart-widget" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('View your shopping cart', 'the-m-x'); ?>">
      <span class="cart-icon material-icons">shopping_cart</span>
      <span class="cart-items-number"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    </a>
        <?php
    }
}
