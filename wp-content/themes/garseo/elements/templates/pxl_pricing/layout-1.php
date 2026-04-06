<?php
$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$randomId = '';
for ($i = 0; $i < 5; $i++) {
    $randomId .= $characters[rand(0, strlen($characters) - 1)];
}

if ( ! empty( $settings['button_link']['url'] ) ) {
    $widget->add_render_attribute( 'button', 'href', $settings['button_link']['url'] );

    if ( $settings['button_link']['is_external'] ) {
        $widget->add_render_attribute( 'button', 'target', '_blank' );
    }

    if ( $settings['button_link']['nofollow'] ) {
        $widget->add_render_attribute( 'button', 'rel', 'nofollow' );
    }
}
?>
<div class="pxl-pricing pxl-pricing1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="content-inner">
        <?php if(!empty($settings['title_box'])) : ?>
            <span class="pxl-item--title-box el-empty">
                <?php echo pxl_print_html($settings['title_box']); ?>
            </span>
        <?php endif; ?>
        <?php if(!empty($settings['title'])) : ?>
            <h5 class="pxl-title">
                <?php echo pxl_print_html($settings['title']); ?>
            </h5>
        <?php endif; ?>
        <?php if (!empty($settings['price']) ) : ?>
            <div class="pxl-item--price">
                <?php echo pxl_print_html($settings['price']); ?>
                <?php if (!empty($settings['time']) ) : ?>
                    <span class="time"><?php echo pxl_print_html($settings['time']); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if(isset($settings['feature']) && !empty($settings['feature']) && count($settings['feature'])): ?>
        <div class="pxl-item--feature ">
            <?php foreach ($settings['feature'] as $key => $value): ?>
                <div class="content ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10.1271 0.431641C4.85182 0.431641 0.522705 4.76075 0.522705 10.0361C0.522705 15.3114 4.85182 19.6405 10.1271 19.6405C15.4024 19.6405 19.7315 15.3114 19.7315 10.0361C19.7315 4.76075 15.4024 0.431641 10.1271 0.431641ZM8.9648 14.4046L4.75893 10.1987L6.35048 8.60717L9.03844 11.2951L14.4347 6.38968L15.9493 8.05488L8.9648 14.4046Z" fill="url(#<?php echo esc_attr($randomId); ?>)"/>
                            <defs>
                                <linearGradient id="<?php echo esc_attr($randomId);?>" x1="0.522705" y1="10.0361" x2="19.7315" y2="10.0361" gradientUnits="userSpaceOnUse">
                                    <stop class="st-1" stop-color="#FF4969"/>
                                    <stop class="st-2" offset="1" stop-color="#FC9D44"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <?php echo pxl_print_html($value['feature_text'])?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if(!empty($settings['button_text'])) : ?>
            <a class="btn btn-glossy  pxl-item--button" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>>
                <?php echo pxl_print_html($settings['button_text']); ?>
            </a>
        <?php endif; ?>
    </div>
</div>