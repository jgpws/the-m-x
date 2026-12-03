<?php

/**
 * Title: Header- Logo, Menu
 * Slug: the-m-x/header-logo-menu
 * Categories: header, the-m-x
 * Block Types: core/template-part/header
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"header","className":"site-header-blocks has-standalone-wc-button-panel"} -->
<header class="wp-block-group site-header-blocks has-standalone-wc-button-panel">
  <!-- wp:columns {"isStackedOnMobile":false,"backgroundColor":"primary-500","className":"is-style-the-mx-columns"} -->
  <div class="wp-block-columns is-not-stacked-on-mobile is-style-the-mx-columns has-primary-500-background-color has-background">
    <!-- wp:column {"width":"75%","className":"mx-logo-column"} -->
    <div class="wp-block-column mx-logo-column" style="flex-basis: 75%">
      <!-- wp:site-logo /-->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"top","width":"25%","className":"mx-wc-links-column","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
    <div class="wp-block-column is-vertically-aligned-top mx-wc-links-column" style="flex-basis: 25%">
      <!-- wp:group {"className":"is-style-default the-mx-block-button-panel","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
      <div class="wp-block-group is-style-default the-mx-block-button-panel">
        <!-- wp:group {"className":"the-mx-wc-icons-wrapper","layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group the-mx-wc-icons-wrapper">
          <!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","textColor":"text-contrast","style":{"elements":{"link":{"color":{"text":"var:preset|color|text-contrast"}}}}} /-->
          <!-- wp:woocommerce/mini-cart {"iconColor":{"slug":"text-contrast","name":"Text (Contrast)","color":"rgb(255 255 255 / 0.87)","class":"has-text-contrast-product-count-color"},"productCountColor":{"slug":"text-contrast","name":"Text (Contrast)","color":"rgb(255 255 255 / 0.87)","class":"has-text-contrast-product-count-color"}} /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->

  <!-- wp:navigation {"textColor":"text-contrast-medium","backgroundColor":"primary-700","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"className":"is-style-the-mx-nav the-mx-nav-darkbg is-style-the-mx-nav","layout":{"type":"flex","justifyContent":"left","orientation":"horizontal"},"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}}} /-->
</header>
<!-- /wp:group -->
