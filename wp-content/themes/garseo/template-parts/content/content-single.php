<?php
/**
 * Template part for displaying posts in loop
 *
 * @package Case-Themes
 */

if(has_post_thumbnail()){
    $content_inner_cls = 'single-post-inner has-post-thumbnail';
    $meta_class    = ''; 
} else {
    $content_inner_cls = 'single-post-inner  no-post-thumbnail';
    $meta_class = '';
}

if(class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->documents->get( $id )->is_built_with_elementor()){
    $post_content_classes = 'single-elementor-content';
} else {
    $post_content_classes = '';
}
$sg_featured_img_size = garseo()->get_theme_opt('sg_featured_img_size', '960x545');
$feature_image_display = garseo()->get_theme_opt('feature_image_display', 'hide');
$box_info = garseo()->get_theme_opt( 'box_info', false );
$post_author_position = garseo()->get_theme_opt( 'post_author_position' );
$link_facebook = garseo()->get_theme_opt('link_facebook', '');
$link_twitter = garseo()->get_theme_opt('link_twitter', '');
$link_instagram = garseo()->get_theme_opt('link_instagram', '');
$link_linkedin = garseo()->get_theme_opt('link_linkedin', '');
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('pxl-single-post'); ?>>
    <div class="<?php echo esc_attr($content_inner_cls);?>">
        <h2 class="pxl-item--title">
            <?php the_title(); ?>
        </h2>
        <?php 
        garseo()->blog->get_post_metas();
        ?>
        <?php if (has_post_thumbnail() && ($feature_image_display == 'show')) {
            $img  = pxl_get_image_by_size( array(
                'attach_id'  => get_post_thumbnail_id($post->ID),
                'thumb_size' => $sg_featured_img_size,
            ) );
            $thumbnail    = $img['thumbnail']; ?>
            <div class="pxl-item-image">
                <?php echo wp_kses_post($thumbnail); ?>
            </div>
        <?php } ?>
        
        <div class="post-content overflow-hidden">
            <div class="content-inner clearfix <?php echo esc_attr($post_content_classes);?>">
                <?php the_content(); ?>
            </div>
            <div class="<?php echo trim(implode(' ', ['navigation page-links clearfix empty-none'])); ?>">
                <?php wp_link_pages();  ?>
            </div>
        </div>
        <?php
        $post_social_share = garseo()->get_theme_opt( 'post_social_share', true );
        if ($post_social_share == '1'){ ?>
            <div class="post-tags-share ">
                <?php
                if ($post_social_share == '1'){ ?>
                    <div class="post-share-wrap ">
                        <?php garseo()->blog->get_post_share(); ?>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if($box_info) : ?>
            <div class="pxl-author--info">
                <div class="entry-author-avatar">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 160 ); ?>
                </div>
                <div class="entry-author-meta">

                    <h5 class="author-name">
                        <?php the_author_posts_link(); ?>
                    </h5>
                    <?php if(!empty($post_author_position)) : ?>
                     <div class="author-description">
                        <?php echo esc_attr( $post_author_position ); ?>
                    </div>
                <?php endif; ?>
                <div class="wrap-social">
                    <?php if($link_facebook) : ?>
                        <a class="fb" href="<?php echo esc_attr($link_facebook)?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                                <g clip-path="url(#clip0_202_168)">
                                    <path d="M5.60692 6.74937L5.91824 4.57704H3.9717V3.16924C3.9717 2.57648 4.24214 1.99719 5.11321 1.99719H5.99686V0.14819C5.99686 0.14819 5.19497 0 4.42767 0C2.8239 0 1.77987 1.0407 1.77987 2.92338V4.57704H0V6.74937H1.77987V12H3.9717V6.74937H5.60692Z" fill="white"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_202_168">
                                        <rect width="6" height="12" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php if($link_instagram) : ?>
                        <a class="insta" href="<?php echo esc_attr($link_instagram)?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <g clip-path="url(#clip0_202_170)">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.6037 12H8.39293C10.3834 12 12 10.3834 11.9966 8.39293V3.6037C11.9966 1.61662 10.38 0 8.39293 0H3.6037C1.61662 0 0 1.61662 0 3.6037V8.39629C0 10.3834 1.61662 12 3.6037 12ZM1.12826 3.6037C1.12826 2.23969 2.23969 1.12826 3.6037 1.12826H8.39293C9.75695 1.12826 10.8684 2.23969 10.8684 3.6037V8.39293C10.8684 9.75695 9.75695 10.8684 8.39293 10.8684H3.6037C2.23969 10.8684 1.12826 9.75695 1.12826 8.39293V3.6037ZM9.17428 2.14201C8.78697 2.14201 8.47038 2.4586 8.47038 2.84591C8.47038 3.23323 8.78697 3.54982 9.17428 3.54982C9.5616 3.54982 9.87819 3.23323 9.87819 2.84591C9.87819 2.4586 9.56497 2.14201 9.17428 2.14201ZM6.04883 3.04462C4.41874 3.04462 3.09514 4.3716 3.09514 5.99831C3.09514 7.6284 4.42211 8.952 6.04883 8.952C7.67892 8.952 9.00252 7.62503 9.00252 5.99831C9.00252 4.3716 7.67892 3.04462 6.04883 3.04462ZM6.04883 7.8911C5.00477 7.8911 4.15604 7.04238 4.15604 5.99831C4.15604 4.95425 5.00477 4.10553 6.04883 4.10553C7.09289 4.10553 7.94162 4.95425 7.94162 5.99831C7.94162 7.04238 7.09289 7.8911 6.04883 7.8911Z" fill="white"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_202_170">
                                        <rect width="12" height="12" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php if($link_twitter) : ?>
                        <a class="tt" href="<?php echo esc_attr($link_twitter)?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                <path d="M14.7772 3.58573C14.2553 3.81698 13.6947 3.97323 13.1053 4.04386C13.7134 3.67998 14.1684 3.10728 14.3853 2.43261C13.814 2.77198 13.1887 3.01086 12.5366 3.13886C12.0981 2.67065 11.5172 2.36031 10.8843 2.25603C10.2513 2.15175 9.60162 2.25935 9.03609 2.56214C8.47055 2.86493 8.0208 3.34596 7.75666 3.93055C7.49252 4.51514 7.42877 5.17058 7.57531 5.79511C6.41762 5.73698 5.28508 5.43608 4.2512 4.91192C3.21733 4.38777 2.30521 3.65208 1.57406 2.75261C1.32406 3.18386 1.18031 3.68386 1.18031 4.21636C1.18003 4.69573 1.29808 5.16776 1.52399 5.59057C1.74989 6.01337 2.07666 6.37388 2.47531 6.64011C2.01299 6.6254 1.56086 6.50047 1.15656 6.27573V6.31323C1.15652 6.98557 1.38908 7.63722 1.8148 8.15761C2.24052 8.67799 2.83317 9.03507 3.49219 9.16823C3.0633 9.28431 2.61365 9.3014 2.17719 9.21823C2.36312 9.79674 2.72531 10.3026 3.21304 10.6651C3.70077 11.0275 4.28964 11.2283 4.89719 11.2395C3.86583 12.0491 2.59212 12.4883 1.28094 12.4864C1.04868 12.4864 0.81661 12.4729 0.585938 12.4457C1.91686 13.3015 3.46615 13.7556 5.04844 13.7539C10.4047 13.7539 13.3328 9.31761 13.3328 5.47011C13.3328 5.34511 13.3297 5.21886 13.3241 5.09386C13.8936 4.68197 14.3853 4.17192 14.7759 3.58761L14.7772 3.58573Z" fill="white"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php if($link_linkedin) : ?>
                        <a class="linked" href="<?php echo esc_attr($link_linkedin)?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none">
                                <path d="M2.68831 12.0051H0.19838V3.98666H2.68831V12.0051ZM1.44201 2.89286C0.645806 2.89286 0 2.23337 0 1.43715C5.69885e-09 1.0547 0.151925 0.687915 0.422354 0.41748C0.692782 0.147046 1.05956 -0.00488281 1.44201 -0.00488281C1.82445 -0.00488281 2.19123 0.147046 2.46166 0.41748C2.73209 0.687915 2.88401 1.0547 2.88401 1.43715C2.88401 2.23337 2.23794 2.89286 1.44201 2.89286ZM12.0073 12.0051H9.52276V8.10179C9.52276 7.17153 9.50399 5.97854 8.2282 5.97854C6.93364 5.97854 6.73526 6.98923 6.73526 8.03477V12.0051H4.248V3.98666H6.63607V5.08045H6.67092C7.00334 4.45045 7.81535 3.78559 9.02681 3.78559C11.5468 3.78559 12.01 5.44505 12.01 7.60047V12.0051H12.0073Z" fill="white"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</article>