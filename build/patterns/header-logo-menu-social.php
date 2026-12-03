<?php

/**
 * Title: Header- Logo, Menu, Social Badges
 * Slug: the-m-x/header-logo-menu-social
 * Categories: header, the-m-x
 * Block Types: core/template-part/header
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"header","className":"site-header-blocks"} -->
<header class="wp-block-group site-header-blocks"><!-- wp:columns {"className":"is-style-the-mx-columns","backgroundColor":"primary-500"} -->
  <div class="wp-block-columns is-style-the-mx-columns has-primary-500-background-color has-background">
    <!-- wp:column {"width":"15%"} -->
    <div class="wp-block-column" style="flex-basis:15%"><!-- wp:site-logo {"align":"left"} /--></div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"top","width":"85%"} -->
    <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:85%">
      <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
      <div class="wp-block-group">
        <!-- wp:social-links {"iconColor":"text-contrast","iconColorValue":"rgb(255 255 255 / 0.87)","size":"has-normal-icon-size","className":"alignright is-style-the-mx-social-badges","layout":{"type":"flex","justifyContent":"right"}} -->
        <ul class="wp-block-social-links has-normal-icon-size has-icon-color alignright is-style-the-mx-social-badges">
          <!-- wp:social-link {"url":"#","service":"x"} /-->

          <!-- wp:social-link {"url":"#","service":"linkedin"} /-->

          <!-- wp:social-link {"url":"#","service":"wordpress"} /-->
        </ul>
        <!-- /wp:social-links -->

        <!-- wp:group {"className":"wc-links-container","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
        <div class="wp-block-group wc-links-container">
          <!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","textColor":"text-contrast","style":{"elements":{"link":{"color":{"text":"var:preset|color|text-contrast"}}}}} /-->

          <!-- wp:woocommerce/mini-cart /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->

  <!-- wp:navigation {"textColor":"text-contrast-medium","backgroundColor":"primary-700","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"className":"is-style-the-mx-nav the-mx-nav-darkbg","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"layout":{"type":"flex","justifyContent":"left"}} /-->
</header>
<!-- /wp:group -->
