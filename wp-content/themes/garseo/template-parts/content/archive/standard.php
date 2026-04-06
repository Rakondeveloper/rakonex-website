<?php
/**
 * @package Garseo
 */

$archive_readmore_text = garseo()->get_theme_opt('archive_readmore_text', esc_html__('Read more', 'garseo'));
$post_social_share = garseo()->get_theme_opt( 'post_social_share', false );
$featured_video = get_post_meta( get_the_ID(), 'featured-video-url', true );
$audio_url = get_post_meta( get_the_ID(), 'featured-audio-url', true );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('pxl-archive-post'); ?>>
    <div class="content-inner-post">
        <?php if (has_post_thumbnail()) {?>
            <div class="pxl-item-image">
                <a href="<?php echo esc_url( get_permalink()); ?>"><?php the_post_thumbnail('garseo-large'); ?></a>
            </div>
        <?php } ?>
        <div class="post-featured">
            <div class="post-content">
                <?php garseo()->blog->get_archive_meta(); ?>
                <h2 class="post-title">
                    <a href="<?php echo esc_url( get_permalink()); ?>" title="<?php the_title_attribute(); ?>">
                        <?php if(is_sticky()) { ?>
                            <i class="caseicon-check"></i>
                        <?php } ?>
                        <?php the_title(); ?>
                    </a>
                </h2>
                <div class="post-excerpt">
                    <?php
                    garseo()->blog->get_excerpt(34);
                    wp_link_pages( array(
                        'before'      => '<div class="page-links">',
                        'after'       => '</div>',
                        'link_before' => '<span>',
                        'link_after'  => '</span>',
                    ) );
                    ?>
                </div>
                <?php
                if (!empty($archive_readmore_text)){
                    ?>
                    <div class="post-btn-wrap">
                        <a class="btn-more" href="<?php echo esc_url( get_permalink()); ?>">
                            <span><?php echo esc_html($archive_readmore_text); ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" style="transform: scalex(-1);" id="Layer_2" height="512" viewBox="0 0 24 24" width="512" data-name="Layer 2"><path d="m22 11h-17.586l5.293-5.293a1 1 0 1 0 -1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414l-5.293-5.293h17.586a1 1 0 0 0 0-2z"/></svg>
                        </a>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</article>