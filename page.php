<?php get_header(); ?>

<main class="py-24 bg-page min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <?php while ( have_posts() ) : the_post(); ?>
            
            <header class="mb-12 text-center">
                <h1 class="text-4xl md:text-6xl font-black text-secondary tracking-tighter mb-4">
                    <?php the_title(); ?>
                </h1>
                <div class="w-24 h-1 bg-primary mx-auto rounded-full"></div>
            </header>

            <article class="prose prose-lg md:prose-xl max-w-none prose-headings:font-black prose-a:text-primary hover:prose-a:text-primary-dark">
                <?php the_content(); ?>
            </article>

        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>