<?php
/**
 * Template Name: Canvas (No Header/Footer)
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); // CRITICAL: Loads Tailwind, Fonts, and SEO ?>
</head>

<body <?php body_class('antialiased bg-page text-text-main'); ?>>

    <main>
        <?php 
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post();
                // This pulls your custom HTML from the editor
                the_content();
            endwhile; 
        endif; 
        ?>
    </main>

    <?php wp_footer(); // CRITICAL: Loads scripts and the Admin Bar ?>
</body>
</html>