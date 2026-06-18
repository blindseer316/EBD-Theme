<?php
/**
 * Template Name: Full Width Template
 */

get_header(); ?>

<main class="bg-page min-h-screen">
    <?php 
    if ( have_posts() ) : 
        while ( have_posts() ) : the_post();
            // No 'prose' wrapper here, so your HTML can be full-width
            the_content();
        endwhile; 
    endif; 
    ?>
</main>

<?php get_footer(); ?>