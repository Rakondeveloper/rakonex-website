<?php
/**
 * @package case-themes
 */
$subtitle_404 = garseo()->get_theme_opt('subtitle_404');
$title_404 = garseo()->get_theme_opt('title_404');
$des_404 = garseo()->get_theme_opt('des_404');
$button_404 = garseo()->get_theme_opt('button_404');
$background_404 = garseo()->get_opt( 'background_404', ['url' => get_template_directory_uri().'/assets/img/404.webp', 'id' => '' ] );
$img_404 = garseo()->get_opt( 'img_404', ['url' => get_template_directory_uri().'/assets/img/404-image.webp', 'id' => '' ] );
$img_404_e = garseo()->get_opt( 'img_404_e', ['url' => get_template_directory_uri().'/assets/img/404-e.webp', 'id' => '' ] );
get_header(); ?>
<div class="wrap-content-404"style="background-image:url(<?php echo esc_url($background_404['url']); ?>);" >
    <img class="map" src="<?php echo esc_url($img_404_e['url']); ?>" alt="404_e">
    <span class="pxl-error-image">
        <img src="<?php echo esc_url($img_404['url']); ?>" alt="404">
    </span>
    <h3 class="pxl-error-title">
        <?php if (!empty($title_404)) {
            echo pxl_print_html($title_404);
        } else{
            echo esc_html__('PAGE NOT FOUND', 'garseo'); 
        } ?>

    </h3>
    <p class="pxl-error-description">
        <?php if (!empty($des_404)) {
            echo pxl_print_html($des_404);
        } else{
            echo esc_html__('Oops! The page you are looking for does not exist. It might have been moved or deleted.', 'garseo');
        } ?>
    </p>
    <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url( '/' )); ?>">
        <div class="searchform-wrap">
            <input type="text" placeholder="<?php esc_attr_e('Search Here...', 'garseo'); ?>" name="s" class="search-field" />
            <button type="submit" class="search-submit"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M15.4078 9.04245C15.4078 9.8781 15.2432 10.7056 14.9234 11.4776C14.6036 12.2497 14.1349 12.9511 13.544 13.542C12.9531 14.1329 12.2516 14.6017 11.4796 14.9215C10.7075 15.2412 9.88005 15.4058 9.0444 15.4058C8.20875 15.4058 7.38128 15.2412 6.60923 14.9215C5.83719 14.6017 5.1357 14.1329 4.5448 13.542C3.9539 12.9511 3.48518 12.2497 3.16539 11.4776C2.8456 10.7056 2.681 9.8781 2.681 9.04245C2.681 7.35477 3.35143 5.73621 4.5448 4.54285C5.73817 3.34948 7.35672 2.67905 9.0444 2.67905C10.7321 2.67905 12.3506 3.34948 13.544 4.54285C14.7374 5.73621 15.4078 7.35477 15.4078 9.04245ZM14.1515 15.4349C12.5178 16.7401 10.4463 17.3702 8.36249 17.1958C6.2787 17.0215 4.34077 16.0558 2.9467 14.4972C1.55264 12.9386 0.808264 10.9054 0.866453 8.81517C0.924642 6.7249 1.78098 4.73625 3.25959 3.25764C4.73821 1.77903 6.72686 0.922689 8.81712 0.8645C10.9074 0.80631 12.9406 1.55069 14.4992 2.94475C16.0578 4.33881 17.0234 6.27674 17.1978 8.36053C17.3722 10.4443 16.7421 12.5158 15.4369 14.1495L20.5967 19.3075C20.6812 19.392 20.7483 19.4924 20.794 19.6028C20.8397 19.7132 20.8633 19.8316 20.8633 19.9511C20.8633 20.0707 20.8397 20.189 20.794 20.2994C20.7483 20.4099 20.6812 20.5102 20.5967 20.5947C20.5122 20.6793 20.4118 20.7463 20.3014 20.792C20.191 20.8378 20.0726 20.8613 19.9531 20.8613C19.8335 20.8613 19.7152 20.8378 19.6048 20.792C19.4943 20.7463 19.394 20.6793 19.3095 20.5947L14.1533 15.4349H14.1515Z" fill="#141515"/>
            </svg></button>
        </div>
    </form>
    <a class="btn btn-glossy" href="<?php echo esc_url(home_url('/')); ?>">
        <span>
            <?php if (!empty($button_404)) {
                echo pxl_print_html($button_404);
            } else{
                echo esc_html__('Go Back Home', 'garseo'); 
            } ?>
        </span>
    </a>
</div>
<?php get_footer();
