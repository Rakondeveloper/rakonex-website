<?php
$col_xs = $widget->get_setting('col_xs', '');
$col_sm = $widget->get_setting('col_sm', '');
$col_md = $widget->get_setting('col_md', '');
$col_lg = $widget->get_setting('col_lg', '');
$col_xl = $widget->get_setting('col_xl', '');
$col_xxl = $widget->get_setting('col_xxl', '');
if($col_xxl == 'inherit') {
    $col_xxl = $col_xl;
}
$slides_to_scroll = $widget->get_setting('slides_to_scroll');
$arrows = $widget->get_setting('arrows', false);  
$pagination = $widget->get_setting('pagination', false);
$pagination_type = $widget->get_setting('pagination_type', 'bullets');
$pause_on_hover = $widget->get_setting('pause_on_hover', false);
$autoplay = $widget->get_setting('autoplay', false);
$autoplay_speed = $widget->get_setting('autoplay_speed', '5000');
$infinite = $widget->get_setting('infinite', false);  
$speed = $widget->get_setting('speed', '500');
$drap = $widget->get_setting('drap', false);  
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => 1, 
    'slide_mode'                    => 'slide', 
    'center_slide'                  => 'true', 
    'slides_to_show'                => (int)$col_xl,
    'slides_to_show_xxl'            => (int)$col_xxl, 
    'slides_to_show_lg'             => (int)$col_lg, 
    'slides_to_show_md'             => (int)$col_md, 
    'slides_to_show_sm'             => (int)$col_sm, 
    'slides_to_show_xs'             => (int)$col_xs, 
    'slides_to_scroll'              => (int)$slides_to_scroll,
    'arrow'                         => (bool)$arrows,
    'pagination'                    => (bool)$pagination,
    'pagination_type'               => $pagination_type,
    'autoplay'                      => (bool)$autoplay,
    'pause_on_hover'                => (bool)$pause_on_hover,
    'pause_on_interaction'          => true,
    'delay'                         => (int)$autoplay_speed,
    'loop'                          => (bool)$infinite,
    'speed'                         => (int)$speed
];
$widget->add_render_attribute( 'carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
if(isset($settings['testimonial']) && !empty($settings['testimonial']) && count($settings['testimonial'])): ?>
    <div class="pxl-swiper-slider pxl-testimonial-carousel pxl-testimonial-carousel1" <?php if($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('DRAG', 'garseo'); ?>"<?php endif; ?>>
        <div class="pxl-carousel-inner">

            <div <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['testimonial'] as $key => $value):
                        $title = isset($value['title']) ? $value['title'] : '';
                        $position = isset($value['position']) ? $value['position'] : '';
                        $desc = isset($value['desc']) ? $value['desc'] : '';
                        $image = isset($value['image']) ? $value['image'] : '';
                        $star = isset($value['star']) ? $value['star'] : '';
                        ?>
                        <div class="pxl-swiper-slide <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                            <div class="pxl-item--inner ">
                                <div class="pxl-item--star pxl-item--<?php echo esc_attr($star); ?>">
                                    <span class="count-star">
                                        <?php echo pxl_print_html($star).'.0'; ?>
                                    </span>
                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.1068 1.18653L6.06618 5.32403L1.50055 5.98965C0.681802 6.1084 0.353677 7.11778 0.947427 7.6959L4.25055 10.9147L3.4693 15.4615C3.32868 16.2834 4.1943 16.899 4.9193 16.5147L9.00368 14.3678L13.0881 16.5147C13.8131 16.8959 14.6787 16.2834 14.5381 15.4615L13.7568 10.9147L17.0599 7.6959C17.6537 7.11778 17.3256 6.1084 16.5068 5.98965L11.9412 5.32403L9.90055 1.18653C9.53493 0.449029 8.47555 0.439654 8.1068 1.18653Z" fill="black"/>
                                    </svg>

                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.1068 1.18653L6.06618 5.32403L1.50055 5.98965C0.681802 6.1084 0.353677 7.11778 0.947427 7.6959L4.25055 10.9147L3.4693 15.4615C3.32868 16.2834 4.1943 16.899 4.9193 16.5147L9.00368 14.3678L13.0881 16.5147C13.8131 16.8959 14.6787 16.2834 14.5381 15.4615L13.7568 10.9147L17.0599 7.6959C17.6537 7.11778 17.3256 6.1084 16.5068 5.98965L11.9412 5.32403L9.90055 1.18653C9.53493 0.449029 8.47555 0.439654 8.1068 1.18653Z" fill="black"/>
                                    </svg>

                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.1068 1.18653L6.06618 5.32403L1.50055 5.98965C0.681802 6.1084 0.353677 7.11778 0.947427 7.6959L4.25055 10.9147L3.4693 15.4615C3.32868 16.2834 4.1943 16.899 4.9193 16.5147L9.00368 14.3678L13.0881 16.5147C13.8131 16.8959 14.6787 16.2834 14.5381 15.4615L13.7568 10.9147L17.0599 7.6959C17.6537 7.11778 17.3256 6.1084 16.5068 5.98965L11.9412 5.32403L9.90055 1.18653C9.53493 0.449029 8.47555 0.439654 8.1068 1.18653Z" fill="black"/>
                                    </svg>

                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.1068 1.18653L6.06618 5.32403L1.50055 5.98965C0.681802 6.1084 0.353677 7.11778 0.947427 7.6959L4.25055 10.9147L3.4693 15.4615C3.32868 16.2834 4.1943 16.899 4.9193 16.5147L9.00368 14.3678L13.0881 16.5147C13.8131 16.8959 14.6787 16.2834 14.5381 15.4615L13.7568 10.9147L17.0599 7.6959C17.6537 7.11778 17.3256 6.1084 16.5068 5.98965L11.9412 5.32403L9.90055 1.18653C9.53493 0.449029 8.47555 0.439654 8.1068 1.18653Z" fill="black"/>
                                    </svg>

                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.1068 1.18653L6.06618 5.32403L1.50055 5.98965C0.681802 6.1084 0.353677 7.11778 0.947427 7.6959L4.25055 10.9147L3.4693 15.4615C3.32868 16.2834 4.1943 16.899 4.9193 16.5147L9.00368 14.3678L13.0881 16.5147C13.8131 16.8959 14.6787 16.2834 14.5381 15.4615L13.7568 10.9147L17.0599 7.6959C17.6537 7.11778 17.3256 6.1084 16.5068 5.98965L11.9412 5.32403L9.90055 1.18653C9.53493 0.449029 8.47555 0.439654 8.1068 1.18653Z" fill="black"/>
                                    </svg>

                                </div>
                                <div class="pxl-item--desc"><?php echo pxl_print_html($desc); ?></div>
                                <div class="meta-bottom">
                                    <?php if(!empty($image['id'])) { 
                                        $img = pxl_get_image_by_size( array(
                                            'attach_id'  => $image['id'],
                                            'thumb_size' => '90x90',
                                            'class' => 'no-lazyload',
                                        ));
                                        $thumbnail = $img['thumbnail'];?>
                                        <div class="pxl-item--avatar ">
                                            <?php echo wp_kses_post($thumbnail); ?>
                                        </div>
                                    <?php } ?>
                                    <div class="info">
                                        <h3 class="pxl-item--title"><?php echo pxl_print_html($title); ?></h3>
                                        <div class="pxl-item--position"><?php echo pxl_print_html($position); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
        <?php if($pagination !== false || $arrows !== false): ?>
            <div class="pxl-swiper-bottom ">
                <?php if($pagination !== false): ?>
                    <div class="pxl-swiper-dots style-1"></div>
                <?php endif; ?>
                <?php if($arrows !== false): ?>
                    <div class="pxl-wrap-arrow pxl-flex-middle">
                        <div class="pxl-swiper-arrow pxl-swiper-arrow-prev"  style="transform:scalex(-1);">
                            <i class="flaticon flaticon-next"></i>
                        </div>
                        <div class="pxl-swiper-arrow pxl-swiper-arrow-next">
                            <i class="flaticon flaticon-next"></i>
                        </div>
                    </div> 
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
<?php endif; ?>
