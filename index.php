<?php get_header(); ?>

<main class="bg-page min-h-screen py-24">
    <div class="max-w-7xl mx-auto px-6">

        <header class="mb-16 text-center">
            <h1 class="text-4xl md:text-6xl font-black text-secondary tracking-tighter mb-4">
                <?php
                if ( is_home() && ! is_front_page() ) {
                    single_post_title();
                } elseif ( is_category() ) {
                    single_cat_title();
                } elseif ( is_tag() ) {
                    single_tag_title();
                } elseif ( is_archive() ) {
                    the_archive_title();
                } else {
                    echo 'Insights';
                }
                ?>
            </h1>
            <div class="w-24 h-1 bg-primary mx-auto rounded-full"></div>
        </header>

        <?php if ( have_posts() ) : ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article class="bg-white rounded-3xl overflow-hidden shadow-sm border border-border hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col">
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="block overflow-hidden aspect-video">
                                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-500' ) ); ?>
                            </a>
                        <?php endif; ?>

                        <div class="p-8 flex flex-col flex-1">
                            <div class="flex items-center space-x-3 text-[10px] font-bold uppercase tracking-widest text-muted mb-4">
                                <span><?php echo get_the_date(); ?></span>
                                <span>•</span>
                                <span class="text-primary"><?php the_category( ', ' ); ?></span>
                            </div>

                            <h2 class="text-xl font-black text-secondary tracking-tight leading-snug mb-3">
                                <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p class="text-muted text-sm leading-relaxed mb-6 flex-1">
                                <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center space-x-2 text-primary font-bold uppercase text-[10px] tracking-widest hover:text-secondary transition-colors group">
                                <span>Read More</span>
                                <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <div class="flex justify-center">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '<i class="ph-bold ph-arrow-left mr-2"></i> Newer',
                    'next_text' => 'Older <i class="ph-bold ph-arrow-right ml-2"></i>',
                    'class'     => 'flex items-center space-x-2 font-bold uppercase text-xs tracking-widest text-muted',
                ) );
                ?>
            </div>

        <?php else : ?>

            <div class="text-center py-24">
                <p class="text-muted text-lg">No posts found.</p>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>