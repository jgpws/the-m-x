<?php

/**
 * The M.X. No Script function.
 *
 * @package The_M.X.
 */

/**
 * This function shows css for a <noscript> tag when JavaScript is disabled.
 */

?>
<noscript>
  <style type="text/css">
    /* CSS loaded when JavaScript is disabled.
     * Loaded from inc/noscript.php
     */

    #loader-wrapper {
      position: static;
    }

    .lds-ring,
    .sidebar-toggle,
    .menu-toggle {
      display: none;
    }

    .sidebar-overlay.centered .site-content .widget-area {
      margin-block: var(--md2-margin-mobile);
      padding-top: 0;
    }

    .site-header .header-button-panel {
      height: auto;
      padding: 0 0 0.5em 0;
    }

    .menu-toggle,
    .search-toggle,
    .social-toggle,
    .sidebar-toggle {
      max-height: 3.5em;
    }

    .header-button-panel .menu-social-container {
      position: static;
      width: 100%;
    }

    .menu-social-container ul {
      justify-content: center;
    }

    .header-button-panel .menu-social-container .screen-reader-text {
      clip: auto;
      clip-path: none;
      position: static !important;
    }

    .header-button-panel .menu-social-container ul li a::before {
      content: "\279A";
      margin-right: 0.25em;
    }

    .header-button-panel .searchform {
      background-color: transparent;
      margin: 0.5em;
      position: static;
      z-index: 50;
    }

    .site-header .main-navigation ul#primary-menu,
    .site-header .main-navigation ul.nav-menu {
      padding: 1em;
      position: static;
      width: 100%;
    }

    .sidebar-overlay .site-content .widget-area {
      position: static;
      width: 100%;
    }

    .page-template-template-landing .site-header {
      grid-template-columns: 100%;
      grid-template-rows: auto auto;
    }

    .page-template-template-landing .site-header .site-branding,
    .page-template-template-landing .site-header .header-button-panel {
      grid-column: 1 / 2;
    }

    .page-template-template-landing .site-header .header-button-panel {
      grid-row: 1 / 2;
    }

    .page-template-template-landing .site-header .site-branding {
      grid-row: 2 / 3;
    }

    .widget-area .wp-block-calendar {
      max-width: 40em;
      margin-inline: auto;
    }

    @media screen and (min-width: 37.5em) {
      .sidebar-overlay.centered .site-content .widget-area {
        margin-block: var(--md2-margin-tablet);
      }

      .site-header .main-navigation ul#primary-menu {
        padding: 0;
      }

      .page-template-template-landing .header-button-panel .menu-social-container {
        margin-left: 0;
        margin-right: 0;
      }
    }

    @media screen and (min-width: 48em) {
      .sidebar-overlay.centered .site-content .widget-area {
        grid-column: 2 / 8;
      }

      .header-button-panel .menu-social-container {
        background-color: transparent;
        box-shadow: none;
        flex-grow: 1;
        padding: 0.75em;
        width: auto;
      }

      .page-template-template-landing .site-header {
        grid-template-columns: 25% 75%;
      }


      .page-template-template-landing .site-header .site-branding,
      .page-template-template-landing .site-header .header-button-panel {
        grid-row: 1 / 2;
      }

      .page-template-template-landing .site-header .site-branding {
        grid-column: 1 / 2;
      }

      .page-template-template-landing .site-header .header-button-panel {
        grid-column: 2 / 3;
      }

      .page-template-template-landing .header-button-panel #menu-social-items {
        justify-content: end;
      }
    }

    @media screen and (min-width: 80em) {
      .sidebar-overlay.centered .site-content .widget-area {
        grid-column: 4 / 10;
      }

      .sidebar-overlay.wide .site-content .widget-area,
      .sidebar-overlay.two-by-two .site-content .widgett-area,
      .sidebar-overlay.content-full-width .site-content .widget-area {
        grid-column: 3 / 11;
      }

      .sidebar-overlay.content-full-width .widget-area {
        background-color: transparent;
        box-shadow: none;
      }

      .site-header {
        grid-template-columns: 50% 50%;
      }

      .header-button-panel .menu-social-container {
        margin-top: 0;
      }

      .menu-social-container ul {
        justify-content: left;
      }

      .site-header .header-button-panel .searchform {
        width: auto;
      }
    }
  </style>
</noscript>
