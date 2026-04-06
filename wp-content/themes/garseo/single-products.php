<?php
// /wp-content/themes/garseo/single-products.php
get_header();
?>

<main id="main" class="site-main container py-5">

    <?php while ( have_posts() ) : the_post(); ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <header class="mb-4">
            <h1 class="fw-bold"><?php the_title(); ?></h1>
            <?php if ( get_the_excerpt() ) : ?>
                <p class="text-muted"><?php echo get_the_excerpt(); ?></p>
            <?php endif; ?>
        </header>

        <div class="row">
            <div class="col-12 col-lg-8">

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="mb-4">
                        <?php the_post_thumbnail('large', ['class'=>'img-fluid w-100']); ?>
                    </div>
                <?php endif; ?>

                <div class="content mb-5">
                    <?php the_content(); ?>
                </div>

            </div>

            <aside class="col-12 col-lg-4">

                <div class="card shadow-sm p-3 mb-4">
                    <h5 class="fw-bold mb-2">Product Info</h5>
                    <p class="small text-muted mb-2">Published: <?php echo get_the_date(); ?></p>

                    <?php
                        $subtitle = get_post_meta(get_the_ID(), 'subtitle', true);
                        if ($subtitle) {
                            echo '<p><strong>Subtitle:</strong> ' . esc_html($subtitle) . '</p>';
                        }
                    ?>
                </div>

                <div class="card shadow-sm p-3">
                    <h6 class="fw-bold">Related Products</h6>

                    <?php
                        $related = new WP_Query([
                            'post_type' => 'products',
                            'posts_per_page' => 3,
                            'post__not_in' => [get_the_ID()],
                            'orderby' => 'rand',
                        ]);

                        if ($related->have_posts()) {
                            echo '<ul class="list-unstyled">';
                            while ($related->have_posts()) {
                                $related->the_post();
                                echo '<li><a href="'.get_the_permalink().'">'.get_the_title().'</a></li>';
                            }
                            echo '</ul>';
                            wp_reset_postdata();
                        } else {
                            echo '<p class="text-muted small mb-0">No related products.</p>';
                        }
                    ?>
                </div>

            </aside>
        </div>

    </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
