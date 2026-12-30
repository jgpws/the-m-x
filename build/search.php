<?php

/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package The_M.X.
 */

get_header(); ?>

<section id="primary" class="content-area">
  <main id="main" class="site-main" role="main">

    <?php
    if (have_posts()) : ?>

      <header class="page-header">
        <h1 class="page-title">
        <?php printf(
            /* translators: %s: Search query results */
            esc_html__('Search Results for: ', 'the-m-x') . '%s',
            '<span>' . esc_html(get_search_query()) . '</span>'
        ); ?>
        </h1>
      </header><!-- .page-header -->

        <?php
        /* Start the Loop */ ?>
      <div id="posts-loop" class="posts-loop">
        <?php
        while (have_posts()) : the_post();

            /**
             * Run the loop for the search to output the results.
             * If you want to overload this in a child theme then include a file
             * called content-search.php and that will be used instead.
             */
            get_template_part('template-parts/content', 'search');

        endwhile;
        ?>
      </div>

        <?php
        the_posts_navigation();

    else :

        get_template_part('template-parts/content', 'none');

    endif; ?>

  </main><!-- #main -->
</section><!-- #primary -->

<?php
get_sidebar();
get_footer();
