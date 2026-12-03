<?php

/** 
 * Title: Header- Hero Image, Menu
 * Slug: the-m-x-hero-menu
 * Categories: header, the-m-x
 * Block Types: core/template-part/header
 * Viewport Width: 1280
 */

$image_url = esc_url(get_theme_file_uri('images/StockSnap_ROOAD1EI11_1920_optimized.jpg'));
?>
<!-- wp:group {"tagName":"header","className":"site-header-blocks has-standalone-wc-button-panel"} -->
<header class="wp-block-group site-header-blocks has-standalone-wc-button-panel">
  <!-- wp:cover {"className":"mx-hero-cover","url":"<?php echo $image_url; ?>","dimRatio":50,"contentPosition":"bottom center","isDark":false} -->
  <div class="wp-block-cover mx-hero-cover is-light has-custom-content-position is-position-bottom-center">
    <img class="wp-block-cover__image-background" alt="" src="<?php echo $image_url; ?>" data-object-fit="cover" /><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span>
    <div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"has-white-color has-text-color","style":{"typography":{"textTransform":"uppercase","textAlign":"center"}},"textColor":"white","fontSize":"extra-large"} -->
      <p class="has-text-align-center has-white-color has-text-color has-extra-large-font-size" style="text-transform:uppercase">A Headline</p>
      <!-- /wp:paragraph -->

      <!-- wp:spacer {"height":"96px"} -->
      <div style="height:96px" aria-hidden="true" class="wp-block-spacer"></div>
      <!-- /wp:spacer -->

      <!-- wp:group {"className":"the-mx-hero-nav-container","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
      <div class="wp-block-group the-mx-hero-nav-container">
        <!-- wp:navigation {"customTextColor":"#ffffffde","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"className":"is-style-the-mx-nav the-mx-nav-darkbg the-mx-hero-block-nav","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"layout":{"type":"flex","justifyContent":"left"}} /-->

        <!-- wp:group {"className":"the-mx-wc-icons-wrapper","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
        <div class="wp-block-group the-mx-wc-icons-wrapper">
          <!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","style":{"elements":{"link":{"color":{"text":"#ffffffde"}}},"color":{"text":"#ffffffde"}}} /-->

          <!-- wp:woocommerce/mini-cart {"iconColor":{"color":"#ffffffde"},"productCountColor":{"color":"#ffffffde"}} /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
  </div>
  <!-- /wp:cover -->
</header>
<!-- /wp:group -->
