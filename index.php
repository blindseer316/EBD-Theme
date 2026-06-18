<?php
/**
 * The template for displaying archive pages (Categories, Tags, Date, Author, Search)
 */
get_header(); ?>

<main class="py-24 bg-page min-h-screen">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Archive Header -->
        <header class="py-12">
            <h1 class="text-5xl md:text-7xl font-black tracking-tighter leading-tight mb-4 text-heading">
                <?php
                if ( is_search() ) {
                    printf( 'Search Results for: %s', '<span>' . get_search_query() . '</span>' );
                } elseif ( is_category() ) {
                    single_cat_title();
                } elseif ( is_tag() ) {
                    single_tag_title();
                } elseif ( is_author() ) {
                    printf( 'Posts by: %s', get_the_author() );
                } else {
                    echo 'Insights';
                }
                ?>
            </h1>
            <?php if ( get_the_archive_description() ) : ?>
                <div class="text-xl text-muted max-w-2xl leading-relaxed">
                    <?php echo get_the_archive_description(); ?>
                </div>
            <?php endif; ?>
        </header>

        <!-- Post Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                
                <article class="group flex flex-col">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>" class="block rounded-[2rem] overflow-hidden shadow-lg border border-[var(--border-color)] mb-6 aspect-video">
                            <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105' ) ); ?>
                        </a>
                    <?php endif; ?>

                    <div class="flex items-center space-x-3 text-xs font-bold uppercase tracking-widest text-primary mb-4">
                        <span><?php echo get_the_date(); ?></span>
                        <span>•</span>
                        <span><?php the_category( ', ' ); ?></span>
                    </div>

                    <h2 class="text-2xl font-bold tracking-tight leading-snug mb-4 group-hover:text-primary transition-colors">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <p class="text-muted leading-relaxed mb-6 line-clamp-3">
                        <?php echo wp_trim_words( get_the_excerpt(), 25 ); ?>
                    </p>

                    <a href="<?php the_permalink(); ?>" class="mt-auto inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-copy hover:text-primary transition-colors">
                        <span>Read Post</span>
                        <i class="ph-bold ph-arrow-right"></i>
                    </a>
                </article>

            <?php endwhile; else : ?>
                <div class="col-span-full py-20 text-center">
                    <p class="text-2xl text-muted">No posts found matching your criteria.</p>
                    <a href="<?php echo home_url(); ?>" class="mt-8 inline-block text-primary font-bold uppercase tracking-widest text-xs">Return Home</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-20 pt-12 border-t border-[var(--border-color)]">
            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => '<i class="ph-bold ph-arrow-left mr-2"></i> Previous',
                'next_text' => 'Next <i class="ph-bold ph-arrow-right ml-2"></i>',
                'class'     => 'pagination-wrapper',
            ) );
            ?>
        </div>

    </div>
</main>

<style>
/* Custom Pagination Styling to match your Tailwind theme */
.pagination-wrapper .nav-links {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
}
.pagination-wrapper .page-numbers {
    padding: 0.5rem 1rem;
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    border-radius: 0.75rem;
    color: var(--color-secondary);
    transition: all 0.2s;
}
.pagination-wrapper .page-numbers.current {
    background: var(--color-primary);
    color: white;
}
.pagination-wrapper .page-numbers:hover:not(.current) {
    background: rgba(0,0,0,0.05);
}
</style>

<?php get_footer(); ?>