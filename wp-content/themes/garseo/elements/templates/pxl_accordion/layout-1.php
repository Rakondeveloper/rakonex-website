<?php
$active = intval($settings['active']);
$accordion = $widget->get_settings('accordion');
$wg_id = pxl_get_element_id($settings);
$count_acc = 1;
if(!empty($accordion)) : ?>
    <div class="pxl-accordion pxl-accordion1 <?php echo esc_attr($settings['style'].' '.$settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
        <?php foreach ($accordion as $key => $value):
            $is_active = ($key + 1) == $active;
            $pxl_id = isset($value['_id']) ? $value['_id'] : '';
            $title = isset($value['title']) ? $value['title'] : '';
            $desc = isset($value['desc']) ? $value['desc'] : '';
            $image = isset($value['image']) ? $value['image'] : '';
            $icon_key = $widget->get_repeater_setting_key( 'pxl_icon', 'icons', $key );
            $widget->add_render_attribute( $icon_key, [
                'class' => $value['pxl_icon'],
                'aria-hidden' => 'true',
            ] ); ?>
            <div class="pxl--item <?php if($settings['style'] != 'style5') : ?> <?php echo esc_attr($is_active ? 'active' : ''); ?> <?php endif; ?>">

                <<?php pxl_print_html($settings['title_tag']); ?> class="pxl-accordion--title" data-target="<?php echo esc_attr('#'.$wg_id.'-'.$pxl_id); ?>">
                
                <span class="pxl-count">
                    <?php
                    if ($count_acc < 10) {
                        echo wp_kses_post('0'.$count_acc++); 
                    }else{
                        echo wp_kses_post($count_acc++); 
                    }
                    ?>
                </span>
                <span class="pxl-title--text pxl-pr-20"><?php echo wp_kses_post($title); ?></span>

                <?php if($settings['style'] == 'style1') : ?>
                    <div class="pxl-icon--arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
                          <path d="M1.88 0L8 6.18084L14.12 0L16 1.90283L8 10L0 1.90283L1.88 0Z" fill="#151515"/>
                      </svg>
                  </div>
              <?php endif; ?> 
              </<?php pxl_print_html($settings['title_tag']); ?>>
              <div id="<?php echo esc_attr($wg_id.'-'.$pxl_id); ?>" class="pxl-accordion--content" <?php if($is_active){ ?>style="display: block;"<?php } ?>>
                <?php echo wp_kses_post(nl2br($desc)); ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>