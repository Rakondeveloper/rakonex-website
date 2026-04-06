<?php
if($settings['type'] === 'navigation') :
    global $post;
    $previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
    $next     = get_adjacent_post( false, '', false );
    if ( ! $next && ! $previous ) {
        return;
    }
    $next_post = get_next_post();
    $previous_post = get_previous_post();
    if( !empty($next_post) || !empty($previous_post) ) { ?>
        <div class="pxl-post-navigation">
            <div class="pxl--item item--prev pxl-navigation-btn--wrap pxl-navigation--prev">
                <?php if ( is_a( $previous_post , 'WP_Post' ) && get_the_title( $previous_post->ID ) != '') { ?>
                    <a class="pxl-icon-link pxl-arrow--prev" href="<?php echo esc_url(get_permalink( $previous_post->ID )); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="81" height="48" viewBox="0 0 81 48" fill="none">
                            <path d="M27 0C27 2.50425 24.5261 6.24375 22.0219 9.3825C18.8021 13.4325 14.9546 16.9661 10.5435 19.6628C7.236 21.6844 3.2265 23.625 0 23.625M0 23.625C3.2265 23.625 7.23938 25.5656 10.5435 27.5872C14.9546 30.2872 18.8021 33.8209 22.0219 37.8641C24.5261 41.0062 27 44.7525 27 47.25M0 23.625H81" stroke="black" stroke-width="2"/>
                        </svg>
                    </a>
                </div>

            <?php } ?>
            <?php if ( is_a( $next_post , 'WP_Post' ) && get_the_title( $next_post->ID ) != '') { ?>
                <div class="pxl--item item--next pxl-navigation-btn--wrap pxl-navigation--next ">
                    <a class="pxl-icon-link pxl-arrow--next" href="<?php echo esc_url(get_permalink( $next_post->ID )); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="81" height="48" viewBox="0 0 81 48" fill="none">
                            <path d="M54 0C54 2.50425 56.4739 6.24375 58.9781 9.3825C62.1979 13.4325 66.0454 16.9661 70.4565 19.6628C73.764 21.6844 77.7735 23.625 81 23.625M81 23.625C77.7735 23.625 73.7606 25.5656 70.4565 27.5872C66.0454 30.2872 62.1979 33.8209 58.9781 37.8641C56.4739 41.0062 54 44.7525 54 47.25M81 23.625H0" stroke="black" stroke-width="2"/>
                        </svg>
                    </a>
                </div>
            <?php } ?>
        </div>
    <?php } 
endif;?>
