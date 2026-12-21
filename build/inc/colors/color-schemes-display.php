<?php

/**
 * These functions display the preset and custom color schemes for the front end and back end of the theme.
 **/
function the_mx_color_variable_overrides()
{
    $primary_color_1 = get_theme_mod('the_mx_primary_1');
    $primary_color_2 = get_theme_mod('the_mx_primary_2');
    $primary_color_3 = get_theme_mod('the_mx_primary_3');
    $primary_color_4 = get_theme_mod('the_mx_primary_4');
    $accent_color_1 = get_theme_mod('the_mx_accent_1');
    $accent_color_2 = get_theme_mod('the_mx_accent_2');
    $accent_color_3 = get_theme_mod('the_mx_accent_3');
    $primary_color_5 = get_theme_mod('the_mx_primary_5');
    $base_color = get_theme_mod('the_mx_base');


    if (get_theme_mod('the_mx_color_scheme') !== 'default') {
        $css = '
    /* Theme and user selected color scheme */

  :root {
    /* Color overrides */
    --base: ' . esc_attr($base_color) . ' !important;
    --primary-color: ' . esc_attr($primary_color_1) . ' !important;
    --primary-color-pale: ' . esc_attr($primary_color_5) . ' !important;
    --primary-color-light: ' . esc_attr($primary_color_4) . ' !important;
    --primary-color-medium: color-mix(in srgb, var(--primary-color) 80%, black) !important;
    --primary-color-dark: ' . esc_attr($primary_color_2) . ' !important;
    --primary-color-darker: ' . esc_attr($primary_color_3) . ' !important;
    --primary-color-darker-faded: color-mix(in srgb, var(--primary-color-darker), transparent 46%) !important;
    --primary-color-darker-medium-faded: color-mix(in srgb, var(--primary-color-darker), transparent 30%) !important;
    --primary-color-opacity-12: color-mix(in srgb, var(--primary-color), transparent 88%) !important;
    --primary-color-opacity-04: color-mix(in srgb, var(--primary-color), transparent 96%) !important;
    --accent-color: ' . esc_attr($accent_color_1) . ' !important;
    --accent-color-dark: ' . esc_attr($accent_color_2) . ' !important;
    --accent-color-darker: ' . esc_attr($accent_color_3) . ' !important;

    /* Color Overrides- Blocks */
    --wp--preset--color--base: ' . esc_attr($base_color) . ';
    --wp--preset--color--primary-200: ' . esc_attr($primary_color_4) . ';
    --wp--preset--color--primary-500: ' . esc_attr($primary_color_1) . ';
    --wp--preset--color--primary-700: ' . esc_attr($primary_color_2) . ';
    --wp--preset--color--primary-900: ' . esc_attr($primary_color_3) . ';
    --wp--preset--color--accent-500: ' . esc_attr($accent_color_1) . ';
    
    --wp--preset--color--accent-700: ' . esc_attr($accent_color_2) . ';
    --wp--preset--color--accent-900: ' . esc_attr($accent_color_3) . ';
}
    ';

        return $css;
    }
}

function the_mx_frontend_color_scheme_styles()
{
    $color_scheme_option = get_theme_mod('the_mx_color_scheme', 'default');

    $css = <<<CSS
    /* Preset color schemes */
    
    .mejs-container,
    .mejs-container .mejs-controls,
    .mejs-embed,
    .mejs-embed body {
     background-color: var(--primary-color-dark) !important;
    }

    \#cboxContent {
    	background-color: var(--primary-color-light) !important;
	}

  .lds-ring div {
     border-color: var(--primary-color) transparent transparent transparent !important;
  }
CSS;

    // Overrides
    if ($color_scheme_option == 'blue_gray'
        || $color_scheme_option == 'black'
    ) {
        $css .= '
  mark,
  ins {
    color: rgba(255, 255, 255, 0.87);
  }';
    }

    return $css;
}

function the_mx_frontend_user_color_styles()
{
    $css = '
  .cat-links a:hover,
  .cat-links a:focus,
  .tags-links a:hover,
  .tags-links a:focus,
  .edit-link a:hover,
  .edit-link a:focus,
  .comments-link a:hover,
  .comments-link a:focus,
  .posted-on a:hover,
  .posted-on a:focus {
    background-color: color-mix(in srgb, var(--primary-color-darker), transparent 30%);
  }

  .mejs-container,
  .mejs-container .mejs-controls,
  .mejs-embed,
  .mejs-embed body {
    background-color: var(--primary-color-dark) !important;
  }

  .lds-ring div {
    border-color: var(--primary-color) transparent transparent transparent !important;
  }

  #cboxContent {
    background-color: var(--primary-color-light) !important;
  }
  ';

    return $css;
}

function the_mx_color_scheme_css()
{
    $color_scheme_option = get_theme_mod('the_mx_color_scheme', 'default');

    // Don't do anything if the default color scheme is selected.
    if ('default' === $color_scheme_option) {
        return;
    }

    $color_scheme_variables = the_mx_color_variable_overrides();
    $color_scheme_css = the_mx_frontend_color_scheme_styles();
    $user_color_scheme_css = the_mx_frontend_user_color_styles();
    $misc_color_css = the_mx_misc_styles();

    wp_add_inline_style('the-mx-style', $color_scheme_variables);
    if (get_theme_mod('the_mx_color_scheme') !== 'custom') {
        wp_add_inline_style('the-mx-style', $color_scheme_css);
    } else {
        wp_add_inline_style('the-mx-style', $user_color_scheme_css);
    }
    wp_add_inline_style('the-mx-style', $misc_color_css);

    // Adjustment for the Blue Gray color scheme

    $css = '
  .more-link:link,
  .more-link:visited,
  .more-images-link a,
  .woocommerce #respond input#submit,
  .woocommerce #respond input#submit.alt,
  .woocommerce a.button,
  .woocommerce a.button.alt,
  .woocommerce .wc-block-grid__product-add-to-cart a,
  .woocommerce button.button,
  .woocommerce button.button.alt,
  .woocommerce input.button,
  .woocommerce input.button.alt,
  .comment-form .submit {
    color: var(--primary-text-color-white) !important;
  }
  ';
    if (get_theme_mod('the_mx_color_scheme') === 'blue_gray') {
        wp_add_inline_style('the-mx-style', $css);
    }

    // Material ink effect fixes for the white color scheme
    $material_ink_css = '
span.ripple {
  background-color: rgba(0, 0, 0, 0.25);
}
  ';
    if (get_theme_mod('the_mx_color_scheme') === 'white') {
        wp_add_inline_style('the-mx-style', $material_ink_css);
    }
}
add_action('wp_enqueue_scripts', 'the_mx_color_scheme_css');

function the_mx_editor_color_variables()
{
    $color_scheme_variables = the_mx_color_variable_overrides();
    wp_add_inline_style('wp-edit-blocks', $color_scheme_variables);
}
add_action('enqueue_block_editor_assets', 'the_mx_editor_color_variables');

function the_mx_reverse_to_white_css_switcher()
{
    $reverse_text_color = get_theme_mod('the_mx_reverse_to_white', 0);
    $reverse_to_black = get_theme_mod('the_mx_reverse_to_black', 0);

    // Don't execute if using black text override for an all light color scheme
    if ($reverse_to_black === 1) {
        return;
    }

    if ($reverse_text_color === 1 && the_mx_example_is_amp()) {
        $reverse_text_color_amp_css = <<<CSS

        body.page-template-template-landing,
        body.error404 {
          --primary-color-pale: var(--primary-color-darker);
          --primary-text-color: var(--primary-text-color-white);
          --primary-text-color-medium: var(--primary-text-color-medium-white);
          --primary-text-color-faded: var(--primary-text-color-faded-white);
          --primary-text-color-light: var(--primary-text-color-light-white);
          --wp--preset--color--text-standard: rgba(255, 255, 255, 0.87);
          --wp--preset--color--text-medium: rgba(255, 255, 255, 0.7);
          --wp--preset--color--text-faded: rgb(255, 255, 255, 0.54);
          --wp--preset--color--text-light: rgb(255, 255, 255, 0.4);
          --gray38: #616161;
        }

        html[amp] .page-template-template-landing a:not(.wp-element-button):not(.button) {
          color: rgba(255, 255, 255, 0.87);
          text-decoration-color: rgba(255, 255, 255, 0.54);
        }

        html[amp] ins,
        html[amp] mark {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] blockquote,
        html[amp] .wp-block-pullquote {
          border-left-color: var(--silver);
        }

        html[amp] body.page-template-template-landing table {
          border-color: rgba(255, 255, 255, 0.12);
        }

        html[amp] body.page-template-template-landing th {
          color: rgba(255, 255, 255, 0.6);
        }

        html[amp] .page-links a:focus,
        html[amp] .page-links a:hover {
          background-color: var(--white-opacity-2);
        }
        
        html[amp] .images-navigation .nav-next a,
        html[amp] .images-navigation .nav-previous a,
        html[amp] .post-navigation .nav-next a,
        html[amp] .posts-navigation .nav-next a,
        html[amp] .post-navigation .nav-previous a,
        html[amp] .posts-navigation .nav-previous a {
          color: var(--primary-text-color-white);
        }

        html[amp] .wp-block-button__link:not(.has-text-color) {
            color: rgba(0, 0, 0, 0.87);
        }
      
        html[amp] .wp-block-button.is-style-outline .wp-block-button__link {
          border-color: rgba(255, 255, 255, 0.4);
          color: var(--primary-text-color);
        }

        html[amp] .wp-block-file a.wp-block-file__button {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] .wp-block-image figcaption {
          background-color: transparent;
        }

        html[amp] .wp-block-latest-comments__comment-date {
          color: var(--primary-text-color-faded-white);
        }

        html[amp] .wc-block-components-product-sale-badge {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] .wc-block-components-product-button__button:not(.has-text-color),
        html[amp] .wc-block-components-product-button__button:not(.has-text-color):visited { 
          color: rgba(0, 0, 0, 0.87) !important;
        }
CSS;
        wp_add_inline_style('the-mx-style', $reverse_text_color_amp_css);

        return $reverse_text_color_amp_css;
    }

    if ($reverse_text_color === 1) {
        $reverse_text_color_css = <<<CSS
        
        /* White colors reversed against dark background color */

        body.page-template-template-landing,
        body.error404 {
          --primary-color-pale: var(--primary-color-darker);
          --primary-text-color: var(--primary-text-color-white);
          --primary-text-color-medium: var(--primary-text-color-medium-white);
          --primary-text-color-faded: var(--primary-text-color-faded-white);
          --primary-text-color-light: var(--primary-text-color-light-white);
          --wp--preset--color--text-standard: rgb(255 255 255 / 0.87);
          --wp--preset--color--text-medium: rgb(255 255 255 / 0.7);
          --wp--preset--color--text-faded: rgb(255 255 255 / 0.54);
          --wp--preset--color--text-light: rgb(255 255 255 / 0.4);
          --gray38: #616161;
          
          & a:not(.wp-element-button):not(.button) {
            color: var(--primary-text-color);
            text-decoration-color: var(--primary-text-color-faded);
            
            &:focus,
            &:hover {
              color: var(--white);
            }
          }
        
          button:not(.menu-toggle, .social-toggle, .search-toggle),
          input[type="button"],
          input[type="reset"],
          input[type="submit"] {
            color: rgb(0 0 0 / 0.87);
          }
          
          input[type="color"],
          input[type="date"],
          input[type="datetime-local"],
          input[type="datetime"],
          input[type="email"],
          input[type="month"],
          input[type="number"],
          input[type="password"],
          input[type="range"],
          input[type="search"],
          input[type="tel"],
          input[type="text"],
          input[type="time"],
          input[type="url"],
          input[type="week"],
          select,
          textarea {
            background-color: var(--gray38);
          }
          
          & blockquote {
            border-left-color: var(--silver);
          }
          
          & table {
            border-color: rgb(255 255 255 / 0.12);
          }
    
          & th {
            color: rgb(255 255 255 / 0.6);    
          }

          & ins,
          & mark {
            color: rgb(0 0 0 / 0.87);
          }
 
          .search .no-results input.search-field,
          .error-404 input.search-field::placeholder,
          .search .no-results input.search-field::placeholder {
            color: rgb(255 255 255 / 0.4);
          }
      
          & .page-links a:focus,
          & .page-links a:hover {
            background-color: var(--white-opacity-2);
          }

          & .wp-block-button__link:not(.has-text-color) {
            color: rgb(0 0 0 / 0.87);
          }
      
          & .wp-block-button.is-style-outline .wp-block-button__link {
            color: var(--primary-text-color);
          }

          & .wp-block-image figcaption {
            background-color: transparent;
          }
      
          & .wp-block-pullquote {
            border-left-color: var(--silver);
          }
      
          & .wp-block-table td,
          & .wp-block-table th {
            border-top-color: rgb(255 255 255 / 0.12);
            border-bottom-color: rgb(255 255 255 / 0.12);
          }
        }
         
        .images-navigation .nav-next a,
        .images-navigation .nav-previous a,
        .post-navigation .nav-next a,
        .posts-navigation .nav-next a,
        .post-navigation .nav-previous a,
        .posts-navigation .nav-previous a {
          color: var(--primary-text-color-white);
        }
      
        & .page-title {
          color: var(--primary-text-color-white);
        }
      
        .woocommerce {
          & .woocommerce-breadcrumb,
          & .woocommerce-result-count,
          & .woocommerce-ordering select {
            color: var(--primary-text-color-white) !important;
          }
        
          & .woocommerce-breadcrumb a {
            color: var(--primary-text-color-white) !important;
        
            &:focus,
            &:hover {
              color: var(--white);
            }
          }
        
          & nav.woocommerce-pagination ul li {
            & a,
            & a:focus,
            & a:hover,
            & span,
            & span.current {
              color: var(--primary-text-color-white) !important;
            }
          
            & a:focus,
            & a:hover { 
              background-color: var(--white-opacity-2) !important;
            }
          }
        }

        .wc-block-components-product-sale-badge {
          color: rgb(0 0 0 / 0.87);
        }

        .wc-block-components-product-button__button:not(.has-text-color),
        .wc-block-components-product-button__button:not(.has-text-color):visited {
          color: rgb(0 0 0 / 0.87) !important;
        }

        .search-toggle,
        .searchform.toggled + .search-toggle,
        .social-toggle {
          &:focus {
            background-color: var(--white-opacity-2);
          }
        }

        .search-no-results {
          color: var(--primary-text-color-white);
        }
CSS;

        wp_add_inline_style('the-mx-style', $reverse_text_color_css);

        return $reverse_text_color_css;
    }
}
add_action('wp_enqueue_scripts', 'the_mx_reverse_to_white_css_switcher');

function the_mx_reverse_base_to_white_css()
{
    if (the_mx_example_is_amp()) {
        $reverse_base_text_color_amp_css = <<<CSS

        html[amp] .has-dark-card-bg {
          --primary-color-pale: var(--primary-color-darker);
          --primary-text-color: var(--primary-text-color-white);
          --primary-text-color-medium: var(--primary-text-color-medium-white);
          --primary-text-color-faded: var(--primary-text-color-faded-white);
          --primary-text-color-light: var(--primary-text-color-light-white);
          --wp--preset--color--text-standard: rgba(255, 255, 255, 0.87);
          --wp--preset--color--text-medium: rgba(255, 255, 255, 0.7);
          --wp--preset--color--text-faded: rgb(255, 255, 255, 0.54);
          --wp--preset--color--text-light: rgb(255, 255, 255, 0.4);
          --gray38: #616161;
        }

        html[amp] .has-dark-card-bg {
          color: var(--primary-text-color);
        }
      
        html[amp] .has-dark-card-bg a:not(.wp-element-button):not(.button) {
          color: rgba(255, 255, 255, 0.87);
          text-decoration-color: rgba(255, 255, 255, 0.54);
        }

        html[amp] ins,
        html[amp] mark {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] blockquote,
        html[amp] .wp-block-pullquote {
          border-left-color: var(--silver);
        }

        html[amp] .has-dark-card-bg table {
          border-color: rgba(255, 255, 255, 0.12);
        }

        html[amp] .has-dark-card-bg th {
          color: rgba(255, 255, 255, 0.6);
        }

        html[amp] .page-links a:focus,
        html[amp] .page-links a:hover {
          background-color: var(--white-opacity-2);
        }
        
        html[amp] .widget-area {
          color: rgba(255, 255, 255, 0.87);
        }
        
        html[amp] .widget li a,
        html[amp] .wp-calendar-nav a {
          color: var(--primary-text-color-white);
          text-decoration-color: var(--primary-text-color-faded-white);      
        }
        
        html[amp] .widget li a:focus,
        html[amp] .widget li a:hover,
        html[amp] .wp-calendar-nav a:focus,
        html[amp] .wp-calendar-nav a:hover {
          color: var(--white);
        }
        
        html[amp] .wp-block-calendar table tbody {
          color: rgba(255, 255, 255, 0.87);
        }

        html[amp] .wp-block-button__link:not(.has-text-color) {
          color: rgba(0, 0, 0, 0.87);
        }
      
        html[amp] .wp-block-button.is-style-outline .wp-block-button__link {
          border-color: rgba(255, 255, 255, 0.4);
          color: var(--primary-text-color);
        }

        html[amp] .wp-block-file a.wp-block-file__button {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] .wp-block-image figcaption {
          background-color: transparent;
        }

        html[amp] .wp-block-latest-comments__comment-date {
          color: var(--primary-text-color-faded-white);
        }
        
        html[amp] article.post .wp-block-navigation:not(.has-background) .wp-block-navigation__submenu-container,
        html[amp] article.page .wp-block-navigation:not(.has-background) .wp-block-navigation__submenu-container {
          background-color: var(--base);
          color: var(--primary-text-color);
        }
        
        html[amp] article.post .wp-block-navigation:not(.has-background) a:focus,
        html[amp] article.page .wp-block-navigation:not(.has-background) a:focus,
        html[amp] article.post .wp-block-navigation:not(.has-background) a:hover,
        html[amp] article.page .wp-block-navigation:not(.has-background) a:hover {
          color: var(--white);
        }

        html[amp] .wc-block-components-product-sale-badge {
          color: rgba(0, 0, 0, 0.87);
        }

        html[amp] .wc-block-components-product-button__button:not(.has-text-color),
        html[amp] .wc-block-components-product-button__button:not(.has-text-color):visited { 
          color: rgba(0, 0, 0, 0.87) !important;
        }
CSS;

        return $reverse_base_text_color_amp_css;
    }

    $reverse_base_text_color_css = <<<CSS
    
    /* White colors reversed against dark Base color */

    .post:not(.sticky),
    .search .post.format-audio,
    .search .post.format-gallery,
    .search .post.format-image,
    .search .post.format-video,
    .single .post,
    article.page,
    .type-attachment,
    .comments-area,
    .editor-styles-wrapper {
      --primary-color-pale: var(--primary-color-darker);
      --primary-text-color: var(--primary-text-color-white);
      --primary-text-color-medium: var(--primary-text-color-medium-white);
      --primary-text-color-faded: var(--primary-text-color-faded-white);
      --primary-text-color-light: var(--primary-text-color-light-white);
      --wp--preset--color--text-standard: rgb(255 255 255 / 0.87);
      --wp--preset--color--text-medium: rgb(255 255 255 / 0.7);
      --wp--preset--color--text-faded: rgb(255 255 255 / 0.54);
      --wp--preset--color--text-light: rgb(255 255 255 / 0.4);
      --gray38: #616161;
      --gray19: #303030;
      
      color: var(--primary-text-color);
      
      & a:not(.wp-element-button):not(.button):not(.wp-block-navigation-item__content) {
        color: var(--primary-text-color);
        text-decoration-color: var(--primary-text-color-faded);
        
        &:focus,
        &:hover {
          color: var(--white);
        }
      }
      
      input[type="color"],
      input[type="date"],
      input[type="datetime-local"],
      input[type="datetime"],
      input[type="email"],
      input[type="month"],
      input[type="number"],
      input[type="password"],
      input[type="range"],
      input[type="search"],
      input[type="tel"],
      input[type="text"],
      input[type="time"],
      input[type="url"],
      input[type="week"],
      select,
      textarea {
        background-color: var(--gray38);
      }
          
      button,
      input[type="button"],
      input[type="reset"],
      input[type="submit"] {
        color: rgb(0 0 0 / 0.87);
      }
      
      & blockquote {
        border-left-color: var(--silver);
      }
    
      & table {
        border-color: rgb(255 255 255 / 0.12);
      }
    
      & th {
        color: rgb(255 255 255 / 0.6);    
      }
      
      & .more-images-link a {
        color: rgb(0 0 0 / 0.87) !important;    
      }
      
      & .wp-block-navigation:not(.has-background) {
        & .wp-block-navigation__submenu-container {
          background-color: var(--base);
          color: var(--primary-text-color);
        }
        
        & .wp-block-navigation__submenu-container:focus,
        & .wp-block-navigation__submenu-container:hover {
          color: var(--white);
        }
      }
    }

    .header-button-panel {
      & .menu-social-container {
        & ul li a {
          color: var(--primary-text-color-white);

          &:focus,
          &:hover {
            color: var(--white);
          }
        }
      }
    }
    
    .post { 
      &.sticky {
        a:not(.wp-element-button):not(.button) {
          text-decoration-color: var(--primary-text-color-faded-white);
        }
      }
    }
 
    .main-navigation,
    .has-dark-foreground .main-navigation {
      & a {
        color: var(--primary-text-color-white) !important;
      }

      & a:focus,
      & a:hover {
        color: var(--white) !important;
      }
    }
  
    @media screen and (min-width: 37.5em) {
      .site-header .main-navigation,
      .has-dark-foreground .site-header .main-navigation {
        & .sub-menu,
        & .children {
          & a {
            color: var(--primary-text-color-white) !important;
          }
          
          & a:focus,
          & a:hover {
            color: var(--white) !important;
          }
        }
      }
    }

    .main-navigation.toggled .menu-toggle,
    .sidebar-toggle.toggled {
      color: var(--primary-text-color-white);
    }

    .menu-toggle,
    .sidebar-toggle {
      &:focus {
        background-color: var(--white-opacity-2);
      }
    }

    ins,
    mark {
      color: rgb(0 0 0 / 0.87);
    }

    .more-link {
      color: rgb(0 0 0 / 0.87) !important;
    }

    .page-links a:focus,
    .page-links a:hover {
      background-color: var(--white-opacity-2);
    }
    
    .widget li {
      & a {
        color: var(--primary-text-color-white);
      }
      
      a:focus,
      a:hover {
        color: var(--white);
      }
    }
    
    .widget-title,
    .widgettitle {
      color: var(--primary-text-color-white);
    }

    .sidebar-overlay .widget-area .scrim {
      background: linear-gradient(0deg, #212121, rgb(33 33 33 / 0) 100%) !important;
    }

    .site-footer a,
    .site-footer .widget li a {
      text-decoration-color: var(--primary-text-color-faded-white);
    }
    
    .woocommerce {
      --wc-form-color-text: var(--primary-text-color-white);
      
      & ul.products li.product .price {
        color: var(--primary-text-color-white) !important;
      }
      
      & div.product {
        color: var(--primary-text-color-white);
      }
      
      & div.product p.price,
      & div.product span.price {
        color: var(--primary-text-color-white) !important;
      }
      
      & div.product {
        & .woocommerce-tabs ul.tabs li.active {
          background-color: var(--base);
          border-bottom-color: transparent;
          color: var(--primary-text-color-white);
        }
        
        & .woocommerce-tabs ul.tabs li.active::before {
          box-shadow: 2px 2px 0 transparent;
        }
        
        & .woocommerce-tabs ul.tabs li.active::after {
          box-shadow: -2px 2px 0 transparent;
        }
      }
      
      & p.stars a {
        color: var(--primary-text-color-medium-white);
        
        &:hover {
          color: var(--primary-text-color-white) !important;
        }
      }
      
      .woocommerce-MyAccount-navigation-link {
        & a {
          background-color: var(--gray38);
        }
        
        &.is-active a {
          background-color: var(--gray19);
        }
      }
      
      & ul.cart_list,
      & ul.product_list_widget {
        color: var(--primary-text-color-white);
      }
      
      & .select2-container .select2-selection--single .select2-selection__rendered {
        background-color: var(--gray38);
      }
      
      & .select2-container .select2-selection,
      & form .form-row .input-text,
      & form .form-row select {
        background-color: var(--gray38) !important;
      }

      & table.shop_attributes th {
        color: rgb(255 255 255 / 0.6);
      }
      
      #respond input#submit,
      #respond input#submit.alt,
      a.button,
      a.button.alt,
      button.button,
      button.button.alt,
      input.button,
      input.button.alt {
        color: rgb(0 0 0 / 0.87) !important;
      }
    }
    
    .has-dark-card-bg .wc-block-components-product-sale-badge {
       color: rgb(0 0 0 / 0.87);
     }

    .has-dark-card-bg .wc-block-components-product-button__button:not(.has-text-color),
    .has-dark-card-bg .wc-block-components-product-button__button:not(.has-text-color):visited {
       color: rgb(0 0 0 / 0.87) !important;
     }

    & .product_meta {
      & a {
        color: var(--primary-text-color-white);
      }

      & a:focus,
      & a:hover {
        color: var(--white);
      }
    }
    
    .woocommerce-error,
    .woocommerce-info,
    .woocommerce-message {
      background-color: var(--gray38);
      color: var(--primary-text-color-white);
    }

    .woocommerce-error::before {
      color: #f09a9a;
    }

    .woocommerce-info::before {
      color: #85d2ee;
    }

    .woocommerce-message::before {
      color: #9fd0a6;
    }
    
    #add_payment_method table.cart input,
    .woocommerce-cart table.cart input,
    .woocommerce-checkout table.cart input {
      color: rgb(0 0 0 / 0.87);
    }
    
    #add_payment_method #payment,
    .woocommerce-cart #payment,
    .woocommerce-checkout #payment {
      background-color: rgb(255 255 255 / 0.12) !important;
    }
    
    /* Blocks */
    .wp-block-button__link:not(.has-text-color),
    .wp-block-file__button {
      color: rgb(0 0 0 / 0.87) !important;
    }

    .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color) {
      border-color: var(--primary-text-color-light-white);
      color: var(--primary-text-color-white) !important;
    }
    
    .wp-block-calendar {
      th {
        color: rgb(255 255 255 / 0.6);
      }

      table tbody {
        color: var(--primary-text-color-white);

        & tr:hover {
          color: inherit;
        }
      }
    }
     
    .wp-calendar-nav-prev,
    .wp-calendar-nav-next {
      & a {
        color: var(--primary-text-color-white);
        text-decoration-color: var(--primary-text-color-faded-white);
      }
    }
    
    .wp-calendar-nav-prev a:focus,
    .wp-calendar-nav-prev a:hover,
    .wp-calendar-nav-next a:focus,
    .wp-calendar-nav-next a:hover {
      color: var(--primary-text-color-white);
    }

    .wp-block-navigation.is-style-the-mx-nav .wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-item__content {
      color: var(--primary-text-color-white) !important;

      &:focus,
      &:hover {
        color: var(--white);
      }
    }
    
    .wp-block-navigation.is-style-the-mx-nav .wp-block-navigation__submenu-container .wp-block-navigation-item__content {
      color: var(--primary-text-color-white);

      &:focus,
      &:hover {
        color: var(--white);
      }
    }

    .wp-block-navigation__responsive-container-close {
      color: var(--primary-text-color-white);
    }
    
    .sub-menu .menu-item,
    .children .page_item,
    .wp-block-navigation__submenu-container {
      & a span.ripple {
        background-color: rgb(255 255 255 / 0.25) !important;
      }
    }
 
    .wp-block-latest-comments__comment-date {
      color: var(--primary-text-color-faded-white);
    }
    
    .wp-block-pullquote {
      border-left-color: var(--silver);
    }

    .wp-block-query-pagination-numbers .page-numbers:not(.current):focus,
    .wp-block-query-pagination-numbers .page-numbers:not(.current):hover {
      background-color: var(--white-opacity-2);
    }

    .wp-block-query-pagination-next:focus,
    .wp-block-query-pagination-next:hover,
    .wp-block-query-pagination-previous:focus,
    .wp-block-query-pagination-previous:hover {
      background-color: var(--white-opacity-2);
    }
    
    .wp-block-table td,
    .wp-block-table th {
      border-top-color: rgb(255 255 255 / 0.12);
      border-bottom-color: rgb(255 255 255 / 0.12);
    }
    
    .widget_block .wp-block-heading {
      color: var(--primary-text-color-white);
    }
    
    div.wc-block-mini-cart__drawer .wp-block-woocommerce-mini-cart-contents {
      background-color: var(--wp--preset--color--base) !important;
      color: var(--primary-text-color-white) !important;
    }
    
    .wc-block-components-button:not(.is-link).is-style-outline {
      border-color: var(--primary-text-color-light-white) !important;
      color: var(--primary-text-color-white) !important;
    }
    CSS;

    return $reverse_base_text_color_css;
}

function the_mx_reverse_base_to_white_css_switcher()
{
    $reverse_base_text_color = get_theme_mod('the_mx_base_reverse_to_white', 0);
    $is_landing_page_template = is_page_template('page-templates/template-landing.php', get_queried_object_id());
    $is_404 = is_404();


    if ($reverse_base_text_color === 1) {
        if (!$is_404 && !$is_landing_page_template) {
            $reverse_base_text_color_css = the_mx_reverse_base_to_white_css();
            wp_add_inline_style('the-mx-style', $reverse_base_text_color_css);
        }
    }
}
add_action('wp_enqueue_scripts', 'the_mx_reverse_base_to_white_css_switcher');

function the_mx_reverse_base_to_white_editor_css_switcher()
{

    // 1. Check Customizer setting
    $reverse_base_text_color = get_theme_mod('the_mx_base_reverse_to_white', 0);
    if (1 !== (int) $reverse_base_text_color) {
        return;
    }

    // 2. Validate that we are on a block editor screen
    $current_screen = get_current_screen();
    if (!$current_screen || !$current_screen->is_block_editor()) {
        return;
    }

    $is_landing_page_template = false;
    $is_404 = false;

    // Check for 404 page template editor
    if (isset($_GET['post_type']) && 'wp_template' === $_GET['post_type'] && isset($_GET['postId']) && str_contains($_GET['postId'], '404')) {
        $is_404 = true;
    }

    // Check for post/page landing template meta
    global $post;
    if ($post) {
        $template = get_page_template_slug($post->ID);
        if ('page-templates/template-landing.php' === $template) {
            $is_landing_page_template = true;
        }
    }

    // 3. Directly output the style block if conditions pass
    if (!$is_404 && !$is_landing_page_template) {
        $reverse_base_text_color_css = the_mx_reverse_base_to_white_css();

        // Wrap your styles to make sure they explicitly target the iframe canvas wrapper
        echo '<style id="the-mx-dynamic-editor-override-css">';
        echo $reverse_base_text_color_css;
        echo '</style>';
    }
}
add_action('admin_print_styles', 'the_mx_reverse_base_to_white_editor_css_switcher', 100);

function the_mx_misc_styles()
{
    $misc_css = '
  /* Miscellaneous color scheme css */
  #cboxClose {
    background: url(' . esc_url(get_template_directory_uri() . '/css/images/ic_cancel_white_24px.svg') . ') no-repeat center center !important;
  }

  #cboxClose:hover {
    background:url(' . esc_url(get_template_directory_uri() . '/css/images/ic_cancel_white_hover_24px.svg') . ') no-repeat center center !important;
  }

  .format-standard.has-post-thumbnail .entry-title a:hover,
  .format-standard.has-post-thumbnail .entry-title a:focus,
  .format-image.has-post-thumbnail .entry-title a:hover,
  .format-image.has-post-thumbnail .entry-title a:focus {
    color: #ffffff;
  }

  body.attachment.custom-background {
    background-color: var(--base);
  }

  .search .no-results input.search-field,
  .error-404 input.search-field::-moz-placeholder,
  .search .no-results input.search-field::-moz-placeholder {
    color: rgba(0, 0, 0, 0.4);
    font-weight: 600;
    opacity: 1;
  }';

    return $misc_css;
}
