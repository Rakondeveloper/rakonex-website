<?php
if (!class_exists('Garseo_Blog')) {
    class Garseo_Blog
    {

        public function get_archive_meta($post_id = 0) {
            $archive_category = garseo()->get_theme_opt( 'archive_category', true );
            $post_comments_on = garseo()->get_theme_opt('post_comments_on', true);
            $archive_author = garseo()->get_theme_opt( 'archive_author', true );
            if($archive_author || $archive_category || $post_comments_on) : ?>
                <div class="post-metas">
                    <div class="meta-inner ">
                        <?php if($archive_author) : ?>
                            <span class="post-author  ">
                                <span class="icon-post"><i class="flaticon-user"></i></span>
                                <span><?php echo esc_html__('By', 'garseo'); ?> <?php the_author_posts_link(); ?></span>
                            </span>
                        <?php endif; ?>
                        <?php if($archive_category && has_category('', $post_id)) : ?>
                            <span class="post-category">
                                <span class="icon-post"><i class="flaticon-tag"></i></span>
                                <span><?php the_terms( $post_id, 'category', '', ', ', '' ); ?></span>
                            </span>
                        <?php endif; ?>
                        <?php if($post_comments_on) : ?>
                            <span class="post-comments  ">
                                <a href="<?php echo get_comments_link($post_id); ?>">
                                    <span class="icon-post"><i class="flaticon-speech-bubble"></i></span>
                                    <span><?php comments_number(esc_html__('No Comments', 'garseo'), esc_html__(' 1 Comment', 'garseo'), esc_html__('%  Comments', 'garseo'), $post_id); ?></span>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; 
        }

        public function get_archive_meta_2($post_id = 0) { ?>
            <div class="post-metas-2">
                <div class="meta-inner ">
                    <span class="post-date-category">
                        <span class="post-date-post"><?php echo get_the_date('d M'); ?> </span>
                        <span><?php the_terms( $post_id, 'category', '', ', ', '' ); ?></span>
                    </span>
                </div>
            </div>
        <?php }

        public function get_excerpt( $length = 55 ){
            $pxl_the_excerpt = get_the_excerpt();
            if(!empty($pxl_the_excerpt)) {
                echo esc_html($pxl_the_excerpt);
            } else {
                echo wp_kses_post($this->get_excerpt_more( $length ));
            }
        }

        public function get_excerpt_more( $length = 55, $post = null ) {
            $post = get_post( $post );

            if ( empty( $post ) || 0 >= $length ) {
                return ''; 
            }

            if ( post_password_required( $post ) ) {
                return esc_html__( 'Post password required.', 'garseo' );
            }

            $content = apply_filters( 'the_content', strip_shortcodes( $post->post_content ) );
            $content = str_replace( ']]>', ']]&gt;', $content );

            $excerpt_more = apply_filters( 'garseo_excerpt_more', '&hellip;' );
            $excerpt      = wp_trim_words( $content, $length, $excerpt_more );

            return $excerpt;
        }

        public function get_post_metas(){
            $post_author = garseo()->get_theme_opt('post_author', true);
            $post_date = garseo()->get_theme_opt('post_date', true);
            $post_comment = garseo()->get_theme_opt('post_comment', true);
            $post_view = garseo()->get_theme_opt('post_view', true);
            $author_id = get_the_author_meta('ID');
            if ($post_author || $post_date || $post_view || $post_comment) : ?>
                <div class="post-metas">
                    <div class="meta-inner align-items-center">
                        <?php if($post_author) : ?>
                            <span class="post-author  ">
                                <span class="icon-post"><?php echo get_avatar( $author_id, 96 ); ?></span> 
                                <span> <?php echo esc_html__('By', 'garseo') ?> <?php the_author_posts_link(); ?></span>
                            </span>
                        </span>
                    <?php endif; ?>
                    
                    <?php if($post_date) : ?>
                        <span class="pxl-item--date">
                            <span class="icon-post">
                                <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 14.5V6H14V14.5C14 15.3438 13.3125 16 12.5 16H1.5C0.65625 16 0 15.3438 0 14.5ZM10 8.375V9.625C10 9.84375 10.1562 10 10.375 10H11.625C11.8125 10 12 9.84375 12 9.625V8.375C12 8.1875 11.8125 8 11.625 8H10.375C10.1562 8 10 8.1875 10 8.375ZM10 12.375V13.625C10 13.8438 10.1562 14 10.375 14H11.625C11.8125 14 12 13.8438 12 13.625V12.375C12 12.1875 11.8125 12 11.625 12H10.375C10.1562 12 10 12.1875 10 12.375ZM6 8.375V9.625C6 9.84375 6.15625 10 6.375 10H7.625C7.8125 10 8 9.84375 8 9.625V8.375C8 8.1875 7.8125 8 7.625 8H6.375C6.15625 8 6 8.1875 6 8.375ZM6 12.375V13.625C6 13.8438 6.15625 14 6.375 14H7.625C7.8125 14 8 13.8438 8 13.625V12.375C8 12.1875 7.8125 12 7.625 12H6.375C6.15625 12 6 12.1875 6 12.375ZM2 8.375V9.625C2 9.84375 2.15625 10 2.375 10H3.625C3.8125 10 4 9.84375 4 9.625V8.375C4 8.1875 3.8125 8 3.625 8H2.375C2.15625 8 2 8.1875 2 8.375ZM2 12.375V13.625C2 13.8438 2.15625 14 2.375 14H3.625C3.8125 14 4 13.8438 4 13.625V12.375C4 12.1875 3.8125 12 3.625 12H2.375C2.15625 12 2 12.1875 2 12.375ZM12.5 2C13.3125 2 14 2.6875 14 3.5V5H0V3.5C0 2.6875 0.65625 2 1.5 2H3V0.5C3 0.25 3.21875 0 3.5 0H4.5C4.75 0 5 0.25 5 0.5V2H9V0.5C9 0.25 9.21875 0 9.5 0H10.5C10.75 0 11 0.25 11 0.5V2H12.5Z" fill="#0047FF"/>
                                </svg>
                            </span>
                            <?php echo get_the_date('F d, Y'); ?>
                        </span>
                    <?php endif; ?>

                    <?php if($post_comment) : ?>
                        <span class="post-comments  align-items-center">
                            <span class="icon-post">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
                                    <path d="M17.991 2.70625C17.991 1.71625 17.19 0.90625 16.2 0.90625H1.8C0.81 0.90625 0 1.71625 0 2.70625V13.5062C0 14.4962 0.81 15.3062 1.8 15.3062H14.4L18 18.9062L17.991 2.70625ZM13.5 11.7062H4.5C4.005 11.7062 3.6 11.3012 3.6 10.8062C3.6 10.3112 4.005 9.90625 4.5 9.90625H13.5C13.995 9.90625 14.4 10.3112 14.4 10.8062C14.4 11.3012 13.995 11.7062 13.5 11.7062ZM13.5 9.00625H4.5C4.005 9.00625 3.6 8.60125 3.6 8.10625C3.6 7.61125 4.005 7.20625 4.5 7.20625H13.5C13.995 7.20625 14.4 7.61125 14.4 8.10625C14.4 8.60125 13.995 9.00625 13.5 9.00625ZM13.5 6.30625H4.5C4.005 6.30625 3.6 5.90125 3.6 5.40625C3.6 4.91125 4.005 4.50625 4.5 4.50625H13.5C13.995 4.50625 14.4 4.91125 14.4 5.40625C14.4 5.90125 13.995 6.30625 13.5 6.30625Z" fill="#0047FF"/>
                                </svg>
                            </span>
                            <a href="<?php comments_link(); ?>">
                                <span><?php comments_number(esc_html__('No Comments', 'garseo'), esc_html__(' 1 Comment', 'garseo'), esc_html__('%  Comments', 'garseo')); ?></span>
                            </a>
                        </span>
                    <?php endif; ?>

                    <?php if($post_view && has_category()) : ?>
                        <span class="post-View  align-items-center">
                            <span class="icon-post">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
                                    <path d="M20.9396 7.62275C20.909 7.55363 20.1679 5.9095 18.5202 4.26187C16.3249 2.0665 13.552 0.90625 10.5 0.90625C7.44799 0.90625 4.67512 2.0665 2.47974 4.26187C0.832117 5.9095 0.0874916 7.55625 0.0603666 7.62275C0.0205656 7.71227 0 7.80915 0 7.90712C0 8.0051 0.0205656 8.10198 0.0603666 8.1915C0.0909916 8.26062 0.832117 9.90388 2.47974 11.5515C4.67512 13.746 7.44799 14.9062 10.5 14.9062C13.552 14.9062 16.3249 13.746 18.5202 11.5515C20.1679 9.90388 20.909 8.26062 20.9396 8.1915C20.9794 8.10198 21 8.0051 21 7.90712C21 7.80915 20.9794 7.71227 20.9396 7.62275ZM10.5 11.4062C9.80776 11.4062 9.13107 11.201 8.5555 10.8164C7.97992 10.4318 7.53132 9.88518 7.26641 9.24564C7.00151 8.6061 6.9322 7.90237 7.06724 7.22343C7.20229 6.5445 7.53563 5.92086 8.02512 5.43138C8.5146 4.94189 9.13824 4.60855 9.81718 4.4735C10.4961 4.33845 11.1998 4.40776 11.8394 4.67267C12.4789 4.93758 13.0256 5.38618 13.4101 5.96175C13.7947 6.53733 14 7.21402 14 7.90625C14 8.83451 13.6312 9.72475 12.9749 10.3811C12.3185 11.0375 11.4283 11.4062 10.5 11.4062Z" fill="#0047FF"/>
                                </svg>
                            </span>
                            <?php echo get_post_view(get_the_ID()) ; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; }

        public function garseo_set_post_views( $postID ) {
            $countKey = 'post_views_count';
            $count    = get_post_meta( $postID, $countKey, true );
            if ( $count == '' ) {
                $count = 0;
                delete_post_meta( $postID, $countKey );
                add_post_meta( $postID, $countKey, '0' );
            } else {
                $count ++;
                update_post_meta( $postID, $countKey, $count );
            }
        }

        public function get_post_tags(){
            $post_tag = garseo()->get_theme_opt( 'post_tag', true );
            if($post_tag != '1') return;
            $tags_list = get_the_tag_list();
            if ( $tags_list ){
                echo '<div class="post-tags ">';
                printf('%2$s', '', $tags_list);
                echo '</div>';
            }
        }

        public function get_post_share($post_id = 0) {
            $post_social_share = garseo()->get_theme_opt( 'post_social_share', false );
            $share_icons = garseo()->get_theme_opt( 'post_social_share_icon', [] );
            $social_facebook = garseo()->get_theme_opt( 'social_facebook', [] );
            $social_twitter = garseo()->get_theme_opt( 'social_twitter', [] );
            $social_pinterest = garseo()->get_theme_opt( 'social_pinterest', [] );
            $social_linkedin = garseo()->get_theme_opt( 'social_linkedin', [] );
            if($post_social_share != '1') return;
            $post = get_post($post_id);
            ?>
            <div class="post-shares align-items-center">
                <h5 class="label"><?php echo esc_html__('Share:', 'garseo'); ?> </h5>
                <div class="social-share">
                    <div class="social">
                        <?php if($social_facebook): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Facebook', 'garseo'); ?>" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_the_permalink($post_id)); ?>">
                                <?php echo esc_html__('Facebook', 'garseo'); ?>
                            </a>
                        <?php endif; ?>
                        <?php if($social_twitter): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Twitter', 'garseo'); ?>" target="_blank" href="https://twitter.com/intent/tweet?original_referer=<?php echo urldecode(home_url('/')); ?>&url=<?php echo urlencode(get_the_permalink($post_id)); ?>&text=<?php the_title();?>%20">
                                <?php echo esc_html__('Twitter', 'garseo'); ?>
                            </a>
                        <?php endif; ?>
                        <?php if($social_pinterest): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Pinterest', 'garseo'); ?>" target="_blank" href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode(get_the_post_thumbnail_url($post_id, 'full')); ?>&media=&description=<?php echo urlencode(the_title_attribute(array('echo' => false, 'post' => $post))); ?>">
                                <?php echo esc_html__('Pinterest', 'garseo'); ?>
                            </a>
                        <?php endif; ?>
                        <?php if($social_linkedin): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Linkedin', 'garseo'); ?>" target="_blank" href="https://www.linkedin.com/cws/share?url=<?php echo urlencode(get_the_permalink($post_id));?>">
                                <?php echo esc_html__('Linkedin', 'garseo'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }

        public function get_post_nav() {
            $post_navigation = garseo()->get_theme_opt( 'post_navigation', false );
            if($post_navigation != '1') return;
            global $post;

            $previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
            $next     = get_adjacent_post( false, '', false );

            if ( ! $next && ! $previous )
                return;
            ?>
            <?php
            $next_post = get_next_post();
            $previous_post = get_previous_post();
            if(empty($previous_post) && empty($next_post)) return;

            ?>
            <div class="single-next-prev-nav row gx-0 justify-content-between align-items-center">
                <?php if(!empty($previous_post)): 
                    $prev_img_id = get_post_thumbnail_id($previous_post->ID);
                    $prev_img_url = wp_get_attachment_image_src($prev_img_id, 'thumbnail');

                    $img = pxl_get_image_by_size( array(
                        'attach_id'  => $prev_img_id,
                        'thumb_size' => '60x52',
                        'class' => 'no-lazyload',
                    ));
                    $thumbnail = $img['thumbnail'];
                    ?>
                    <div class="nav-next-prev prev col relative text-start">
                        <div class="nav-inner">
                            <?php previous_post_link('%link',''); ?>
                            <div class="nav-label-wrap  align-items-center">
                                <span class="nav-icon pxli-angle-left"></span>
                                <span class="nav-label"><?php echo esc_html__('Previous Post', 'garseo'); ?></span>
                            </div>
                            <div class="nav-title-wrap  align-items-center d-none d-sm-flex">
                                <div class="nav-title"><?php echo get_the_title($previous_post->ID); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="grid-archive">
                    <a href="<?php echo get_post_type_archive_link( 'post' ); ?>">
                        <div class="nav-archive-button">
                            <div class="archive-btn-square square-1"></div>
                            <div class="archive-btn-square square-2"></div>
                            <div class="archive-btn-square square-3"></div>
                            <div class="archive-btn-square square-4"></div>
                        </div>
                    </a>
                </div>
                <?php if(!empty($next_post)) : 
                    $next_img_id = get_post_thumbnail_id($next_post->ID);
                    $next_img_url = wp_get_attachment_image_src($next_img_id, 'thumbnail');

                    $img = pxl_get_image_by_size( array(
                        'attach_id'  => $next_img_id,
                        'thumb_size' => '60x52',
                        'class' => 'no-lazyload',
                    ));
                    $thumbnail = $img['thumbnail'];
                    ?>
                    <div class="nav-next-prev next col relative text-end">
                        <div class="nav-inner">
                            <?php next_post_link('%link',''); ?>
                            <div class="nav-label-wrap  align-items-center justify-content-end">
                                <span class="nav-label"><?php echo esc_html__('Newer Post', 'garseo'); ?></span>
                                <span class="nav-icon pxli-angle-right"></span>
                            </div>
                            <div class="nav-title-wrap  align-items-center d-none d-sm-flex">
                                <div class="nav-title"><?php echo get_the_title($next_post->ID); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div> 
            <?php  
        }
        public function get_project_nav() {
            global $post;
            $previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
            $next     = get_adjacent_post( false, '', false );
            $link_grid = garseo()->get_theme_opt( 'link_grid', '' );
            if ( ! $next && ! $previous )
                return;
            ?>
            <?php
            $next_post = get_next_post();
            $previous_post = get_previous_post();

            if( !empty($next_post) || !empty($previous_post) ) { 
                ?>
                <div class="pxl-project--navigation">
                    <div class="pxl--items">
                        <div class="pxl--item pxl--item-prev">
                            <?php if ( is_a( $previous_post , 'WP_Post' ) && get_the_title( $previous_post->ID ) != '') { 
                                ?>
                                <a  href="<?php echo esc_url(get_permalink( $previous_post->ID )); ?>"><i class="far fa-arrow-left"></i>Prev Project</a>
                            <?php } ?>
                        </div>
                        <div class="pxl--item pxl--item-grid">
                            <?php if (!empty($link_grid)) { ?>
                                <a  href="<?php echo esc_url($link_grid); ?>">
                                    <span class="bl bl1"></span>
                                    <span class="bl bl2"></span>
                                    <span class="bl bl3"></span>
                                    <span class="bl bl4"></span>
                                </a>
                            <?php } ?>
                        </div>
                        <div class="pxl--item pxl--item-next">
                            <?php if ( is_a( $next_post , 'WP_Post' ) && get_the_title( $next_post->ID ) != '') {
                                ?>
                                <a href="<?php echo esc_url(get_permalink( $next_post->ID )); ?>">Next Project <i class="far fa-arrow-right"></i> </a>
                            <?php } ?>
                        </div>
                    </div><!-- .nav-links -->
                </div>
            <?php }
        }
        public function get_related_post(){
            $post_related_on = garseo()->get_theme_opt( 'post_related_on', false );

            if($post_related_on) {
                global $post;
                $current_id = $post->ID;
                $posttags = get_the_category($post->ID);
                if (empty($posttags)) return;

                $tags = array();

                foreach ($posttags as $tag) {

                    $tags[] = $tag->term_id;
                }
                $post_number = '6';
                $query_similar = new WP_Query(array('posts_per_page' => $post_number, 'post_type' => 'post', 'post_status' => 'publish', 'category__in' => $tags));
                if (count($query_similar->posts) > 1) {
                    wp_enqueue_script( 'swiper' );
                    wp_enqueue_script( 'garseo-swiper' );
                    $opts = [
                        'slide_direction'               => 'horizontal',
                        'slide_percolumn'               => '1', 
                        'slide_mode'                    => 'slide', 
                        'slides_to_show'                => 3, 
                        'slides_to_show_lg'             => 3, 
                        'slides_to_show_md'             => 2, 
                        'slides_to_show_sm'             => 2, 
                        'slides_to_show_xs'             => 1, 
                        'slides_to_scroll'              => 1, 
                        'slides_gutter'                 => 30, 
                        'arrow'                         => false,
                        'dots'                          => true,
                        'dots_style'                    => 'bullets'
                    ];
                    $data_settings = wp_json_encode($opts);
                    $dir           = is_rtl() ? 'rtl' : 'ltr';
                    ?>
                    <div class="pxl-related-post">
                        <h3 class="widget-title"><?php echo esc_html__('Related Posts', 'garseo'); ?></h3>
                        <div class="class" data-settings="<?php echo esc_attr($data_settings) ?>" data-rtl="<?php echo esc_attr($dir) ?>">
                            <div class="pxl-related-post-inner pxl-swiper-wrapper swiper-wrapper">
                                <?php foreach ($query_similar->posts as $post):
                                    $thumbnail_url = '';
                                    if (has_post_thumbnail(get_the_ID()) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)) :
                                        $thumbnail_url = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'garseo-blog-small', false);
                                endif;
                                if ($post->ID !== $current_id) : ?>
                                    <div class="pxl-swiper-slide swiper-slide grid-item">
                                        <div class="grid-item-inner">
                                            <?php if (has_post_thumbnail()) { ?>
                                                <div class="item-featured">
                                                    <a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url($thumbnail_url[0]); ?>" /></a>
                                                </div>
                                            <?php } ?>
                                            <h3 class="item-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h3>
                                        </div>
                                    </div>
                                <?php endif;
                            endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php }
        } wp_reset_postdata();
    }
}

}