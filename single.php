<?php get_header(); ?>

<main class="py-24 bg-page min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="mb-12">
            <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>" class="inline-flex items-center space-x-2 text-primary font-bold uppercase text-xs tracking-widest hover:text-secondary transition-colors mb-8">
                <i class="ph-bold ph-arrow-left"></i>
                <span>Back to Insights</span>
            </a>
        </div>

        <?php while ( have_posts() ) : the_post(); ?>
            
            <header class="mb-16">
                <div class="flex items-center space-x-4 text-xs font-bold uppercase tracking-widest text-muted mb-6">
                    <span><?php echo get_the_date(); ?></span>
                    <span>•</span>
                    <span class="text-primary"><?php the_category( ', ' ); ?></span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black text-secondary tracking-tighter leading-tight mb-8">
                    <?php the_title(); ?>
                </h1>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="rounded-[3rem] overflow-hidden shadow-2xl border border-border mb-16">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover aspect-video' ) ); ?>
                    </div>
                <?php endif; ?>
            </header>

            <article class="prose prose-lg md:prose-xl max-w-none prose-headings:font-black prose-a:text-primary hover:prose-a:text-primary-dark prose-img:rounded-3xl prose-img:shadow-xl">
                <?php the_content(); ?>
            </article>

        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>