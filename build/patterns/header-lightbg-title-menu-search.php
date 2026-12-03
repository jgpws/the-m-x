<?php

/**
 * Title: Header (Light Background)- Title, Menu, Search Bar
 * Slug: the-m-x/header-lightbg-title-menu-search
 * Categories: header, the-m-x
 * Block Types: core/template-part/header
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"header","className":"site-header-blocks header-light-bg"} -->
<header class="wp-block-group site-header-blocks header-light-bg">
  <!-- wp:columns {"verticalAlignment":"top",className":"is-style-the-mx-columns","backgroundColor":"white"} -->
  <div class="wp-block-columns are-vertically-aligned-top is-style-the-mx-columns has-white-background-color has-background">
    <!-- wp:column {"verticalAlignment":"top","width":"75%","layout":{"type":"default"}} -->
    <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:75%"><!-- wp:group {"className":"is-style-the-mx-group-p1em"} -->
      <div class="wp-block-group is-style-the-mx-group-p1em"><!-- wp:site-title /-->

        <!-- wp:site-tagline /-->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"top","width":"25%"} -->
    <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%">
      <!-- wp:group {"className":"is-style-default the-mx-block-button-panel","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
      <div class="wp-block-group is-style-default the-mx-block-button-panel">
        <!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search...","buttonText":"Search","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"is-style-default","style":{"elements":{"link":{"color":{"text":"var:preset|color|text-standard"}}}},"textColor":"text-standard"} /-->

        <!-- wp:group {"className":"the-mx-wc-icons-wrapper","layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group the-mx-wc-icons-wrapper"><!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

          <!-- wp:woocommerce/mini-cart /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->

  <!-- wp:navigation {"backgroundColor":"white","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"className":"is-style-the-mx-nav","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"layout":{"type":"flex","justifyContent":"left"}} /-->
</header>
<!-- /wp:group -->
