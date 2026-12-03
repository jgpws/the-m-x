<?php

/**
 * Title: Hero Image, Call-to-Action
 * Slug: the-m-x/hero-cta
 * Categories: header, banner, the-m-x
 * Block Types: core/group, core/template-part/header
 * Viewport Width: 1280
 */

$image_url = esc_url(get_theme_file_uri('images/StockSnap_KJ9ZK1L8WS_1920px_optimized.jpg'));
?>
<!-- wp:group {"align":"full","className":"mx-hero-wrapper","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull mx-hero-wrapper">
  <!-- wp:cover {"url":"<?php echo $image_url; ?>","id":null,"dimRatio":50,"overlayColor":"white","contentPosition":"bottom center","isDark":false} -->
  <div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center"><span aria-hidden="true" class="has-white-background-color wp-block-cover__gradient-background has-background-dim"></span>
    <img class="wp-block-cover__image-background" alt="" src="<?php echo $image_url; ?>" data-object-fit="cover" />
    <div class="wp-block-cover__inner-container">
      <!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase"}},"textColor":"black","fontSize":"extra-large"} -->
      <p class="has-text-align-center has-black-color has-text-color has-extra-large-font-size" style="text-transform:uppercase">Exclusive Sale at Our Store</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"align":"center","textColor":"black","fontSize":"extra-large"} -->
      <p class="has-text-align-center has-black-color has-text-color has-extra-large-font-size">50% Off Sale. Invite Only.</p>
      <!-- /wp:paragraph -->

      <!-- wp:spacer {"height":"96px"} -->
      <div style="height:96px" aria-hidden="true" class="wp-block-spacer"></div>
      <!-- /wp:spacer -->

      <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
      <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"accent-500","textColor":"text-standard","style":{"elements":{"link":{"color":{"text":"var:preset|color|text-standard"}}}}} -->
        <div class="wp-block-button"><a class="wp-block-button__link has-text-standard-color has-accent-500-background-color has-text-color has-background has-link-color wp-element-button">Reserve Yours Today!</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

      <!-- wp:spacer {"height":"72px"} -->
      <div style="height:72px" aria-hidden="true" class="wp-block-spacer"></div>
      <!-- /wp:spacer -->

    </div>
  </div>
  <!-- /wp:cover -->
</div>
<!-- /wp:group -->
