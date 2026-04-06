<?php
// /wp-content/themes/garseo/archive-products.php
get_header();
?>

<main id="main" class="site-main container py-5">
    
    <header class="mb-4">
        <h1 class="fw-bold">Products</h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="row g-4">
            <?php while ( have_posts() ) : the_post(); ?>
            
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="ratio ratio-16x9">
                                <?php the_post_thumbnail('large', ['class' => 'img-fluid w-100', 'style' => 'object-fit:cover;']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h2 class="h5 mb-2">
                                <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p class="text-muted small">
                                <?php
                                    if ( has_excerpt() ) the_excerpt();
                                    else echo wp_trim_words( get_the_content(), 18, '...' );
                                ?>
                            </p>
                        </div>
                    </article>
                </div>

            <?php endwhile; ?>
        </div>

        <div class="mt-4">
            <?php the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => '&laquo;',
                'next_text' => '&raquo;',
            ]); ?>
        </div>

    <?php else : ?>
        <p>No products found.</p>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
