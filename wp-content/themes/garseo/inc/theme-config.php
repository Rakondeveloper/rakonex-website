<?php if(!function_exists('garseo_configs')){
    function garseo_configs($value){
        $configs = [
            'theme_colors' => [
                'primary'   => [
                    'title' => esc_html__('Primary', 'garseo'), 
                    'value' => garseo()->get_opt('primary_color', '#0047FF')
                ],
                'secondary'   => [
                    'title' => esc_html__('Secondary', 'garseo'), 
                    'value' => garseo()->get_opt('secondary_color', '#000000')
                ],
                'third'   => [
                    'title' => esc_html__('Third', 'garseo'), 
                    'value' => garseo()->get_opt('third_color', '#3D4C5E')
                ],
                'four'   => [
                    'title' => esc_html__('Third', 'garseo'), 
                    'value' => garseo()->get_opt('four_color', '#85EE00')
                ],
                'body_bg'   => [
                    'title' => esc_html__('Body Background Color', 'garseo'), 
                    'value' => garseo()->get_opt('body_bg_color', '#fff')
                ],
            ],
            'gradient' => [
                'color-from' => garseo()->get_opt('gradient_color', ['from' => '#FF4969'])['from'],
                'color-to' => garseo()->get_opt('gradient_color', ['to' => '#FC9D44'])['to'],
            ],
            'gradient2' => [
                'color2-from' => garseo()->get_opt('gradient_color2', ['from' => '#8312FF'])['from'],
                'color2-to' => garseo()->get_opt('gradient_color2', ['to' => '#2CB0FF'])['to'],
            ],
        ];
        return $configs[$value];
    }
}
if(!function_exists('garseo_inline_styles')) {
    function garseo_inline_styles() {  

        $theme_colors      = garseo_configs('theme_colors');
        //$link_color        = garseo_configs('link');
        $gradient_color    = garseo_configs('gradient');
        $gradient_color2    = garseo_configs('gradient2');
        ob_start();
        echo ':root{';

        foreach ($theme_colors as $color => $value) {
            printf('--%1$s-color: %2$s;', str_replace('#', '',$color),  $value['value']);
        }
        foreach ($theme_colors as $color => $value) {
            printf('--%1$s-color-rgb: %2$s;', str_replace('#', '',$color),  garseo_hex_rgb($value['value']));
        }
            // foreach ($link_color as $color => $value) {
            //     printf('--link-%1$s: %2$s;', $color, $value);
            // }
        foreach ($gradient_color as $color => $value) {
            printf('--gradient-%1$s: %2$s;', $color, $value);
        }
        foreach ($gradient_color2 as $color => $value) {
            printf('--gradient-%1$s: %2$s;', $color, $value);
        }
        echo '}';

        return ob_get_clean();

    }
}
