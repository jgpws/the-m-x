<?php

/**
 * Functions used for rendering of an image grid when "Image grid" is chosen in the Customizer.
 * Secondary functions for the Image Grid page template.
 * posts only show Featured Images and titles
 */
function the_mx_imagegrid()
{
    if (is_singular()) {
        return;
    } else { ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="entry-header">
          <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>
      </header>
      <div class="entry-content">
          <?php
            // show post thumbnail in content on all pages except single
            if (has_post_thumbnail()) { ?>
          <a href="<?php the_permalink(); ?>">
            <div class="featured-image">
                  <?php the_post_thumbnail('gallery-thumb'); ?>
            </div>
            <div class="scrim"></div>
          </a><?php
            } ?>
    </article>
    <?php }
}
