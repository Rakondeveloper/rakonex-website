<?php 
/*
    General Custom Options
*/
add_action( 'elementor/element/container/section_layout/after_section_end', 'garseo_element_custom_options', 1, 1 ); 
function garseo_element_custom_options( \Elementor\Element_Base $el ) {
    $el->start_controls_section(
        'el_custom_opts',
        [
            'label' => esc_html__( 'Garseo Custom Options', 'garseo' ),
            'tab' => \Elementor\Controls_Manager::TAB_LAYOUT,
        ]
    );
    $el->add_control(
        'el_position',
        [
            'label' => esc_html__( 'Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '',
            'options' => [
                ''         => esc_html__('Default', 'garseo'),
                'static'   => esc_html__('Static', 'garseo'),
                'relative' => esc_html__('Relative', 'garseo'),
                'absolute' => esc_html__('Absolute', 'garseo'),
                'fixed'    => esc_html__('Fixed', 'garseo'),
                'sticky'   => esc_html__('Sticky', 'garseo'),
            ],
            'selectors_dictionary' => [
                '1' => 'static',
                '2' => 'relative',
                '3' => 'absolute' ,
                '4' => 'fixed',
                '5' => 'sticky',
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'position: {{VALUE}}',
            ],
        ]
    );
    // 
    $el->add_control(
        'el_popover_position',
        [
            'label' => esc_html__( 'Controls Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'label_off' => esc_html__( 'Default', 'garseo' ),
            'label_on' => esc_html__( 'Custom', 'garseo' ),
            'return_value' => 'yes',
            'condition' => [
                'el_position' => ['absolute', 'fixed', 'sticky'],
            ],
        ],
    );
    $el->start_popover();
    $el->add_responsive_control(
        'el_offset_t',
        [
            'label' => esc_html__('Top', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'top: {{SIZE}}{{UNIT}};;',
            ],
        ]
    );
    $el->add_responsive_control(
        'el_offset_r',
        [
            'label' => esc_html__('Right', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'right: {{SIZE}}{{UNIT}};',
                
            ],
        ]
    );
    $el->add_responsive_control(
        'el_offset_b',
        [
            'label' => esc_html__('Bottom', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'bottom: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $el->add_responsive_control(
        'el_offset_l',
        [
            'label' => esc_html__('Left', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'left: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $el->end_popover();
    // 
    $el->add_responsive_control(
        'el_max_w',
        [
            'label' => esc_html__('Max Width', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'max-width: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $el->add_responsive_control(
        'el_min_w',
        [
            'label' => esc_html__('Min Width', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'custom' ],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}}' => 'min-width: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $el->end_controls_section();
}

/*
    Background Parallax
*/
add_action( 'elementor/element/container/section_layout/after_section_end', 'garseo_element_custom_background_parallax', 1, 1 ); 
function garseo_element_custom_background_parallax( \Elementor\Element_Base $el ) {
    $el->start_controls_section(
        'el_custom_bg_parallax',
        [
            'label' => esc_html__( 'Garseo Background Parallax', 'garseo' ),
            'tab' => \Elementor\Controls_Manager::TAB_LAYOUT,
        ]
    );
    $el->add_control(
        'el_bg_parallax_img',
        [
            'label' => esc_html__( 'Background', 'garseo' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-image: url( {{URL}} );',
            ],
        ]
    );
    $el->add_responsive_control(
        'el_bg_parallax_position',
        [
            'label' => esc_html__( 'Background Position', 'garseo' ),
            'type'         => \Elementor\Controls_Manager::SELECT,
            'options'      => array(
                ''              => esc_html__( 'Default', 'garseo' ),
                'center center' => esc_html__( 'Center Center', 'garseo' ),
                'center left'   => esc_html__( 'Center Left', 'garseo' ),
                'center right'  => esc_html__( 'Center Right', 'garseo' ),
                'top center'    => esc_html__( 'Top Center', 'garseo' ),
                'top left'      => esc_html__( 'Top Left', 'garseo' ),
                'top right'     => esc_html__( 'Top Right', 'garseo' ),
                'bottom center' => esc_html__( 'Bottom Center', 'garseo' ),
                'bottom left'   => esc_html__( 'Bottom Left', 'garseo' ),
                'bottom right'  => esc_html__( 'Bottom Right', 'garseo' ),
                'custom'       => esc_html__( 'Custom', 'garseo' ),
            ),
            'default'      => '',
            'selectors_dictionary' => [
                '1' => 'center center' , 
                '2' => 'center left' , 
                '3' => 'center right' , 
                '4' => 'top center' , 
                '5' => 'top left' , 
                '6' => 'top right' ,
                '7' => 'bottom center' , 
                '8' => 'bottom left' , 
                '9' => 'bottom right' , 
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-position: {{VALUE}};',
            ],
            'condition' => [
                'el_bg_parallax_img[url]!' => ''
            ],        
        ],
    );
    $el->add_control(
        'el_bg_parallax_popover_position',
        [
            'label' => esc_html__( 'Background Custom Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'label_off' => esc_html__( 'Default', 'garseo' ),
            'label_on' => esc_html__( 'Custom', 'garseo' ),
            'return_value' => 'yes',
            'separator' => 'after',
            'condition' => [
                'el_bg_parallax_position'  => 'custom',
            ],
        ]
    );
    $el->start_popover();
    $el->add_responsive_control(
        'el_bg_parallax_position_x',
        [
            'label' => esc_html__( 'X Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,  
            'size_units' => [ 'px', 'em', '%', 'vw' ],
            'default' => [
                'unit' => 'px',
                'size' => 0,
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-position: {{SIZE}}{{UNIT}} {{el_bg_parallax_position_y.SIZE}}{{el_bg_parallax_position_y.UNIT}}',
            ],
            'condition' => [
                'el_bg_parallax_position'  => 'custom',
            ],
        ]
    );
    $el->add_responsive_control(
        'el_bg_parallax_position_y',
        [
            'label' => esc_html__( 'Y Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,  
            'size_units' => [ 'px', 'em', '%', 'vw' ],
            'default' => [
                'unit' => 'px',
                'size' => 0,
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-position: {{el_bg_parallax_position_x.SIZE}}{{el_bg_parallax_position_x.UNIT}} {{SIZE}}{{UNIT}}',
            ],
            'condition' => [
                'el_bg_parallax_position'  => 'custom',
            ],
        ]
    );
    $el->end_popover();
    $el->add_responsive_control(
        'el_bg_parallax_size',
        [
            'label'    => esc_html__( 'Background Size', 'garseo' ), 
            'type'     => \Elementor\Controls_Manager::SELECT,
            'options'  => array(
                ''        => esc_html__( 'Default', 'garseo' ),
                'auto'    => esc_html__( 'Auto', 'garseo' ),
                'cover'   => esc_html__( 'Cover', 'garseo' ),
                'contain' => esc_html__( 'Contain', 'garseo' ),
                'custom' => esc_html__( 'Custom', 'garseo' ),
            ),
            'default'   => '',
            'selectors_dictionary' => [
                '1' => 'auto' , 
                '2' => 'cover' , 
                '3' => 'contain' , 
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-size: {{VALUE}};',
            ],
            'condition' => [
                'el_bg_parallax_img[url]!' => ''
            ]        
        ]
    );
    $el->add_responsive_control(
        'el_bg_parallax_size_custom',
        [
            'label' => esc_html__( 'Background Custom Size', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SLIDER,  
            'size_units' => [ 'px', 'em', '%', 'vw' ],
            'separator' => 'after',
            'default' => [
                'size' => 100,
                'unit' => '%',
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-background-parallax' => 'background-size: {{SIZE}}{{UNIT}} auto',
            ],
            'condition' => [
                'el_bg_parallax_size' => [ 'custom' ],
            ],
        ]
    );
    $el->add_control(
        'el_bg_parallax_popover_effects',
        [
            'label' => esc_html__( 'Parallax Effects', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'label_off' => esc_html__( 'Default', 'garseo' ),
            'label_on' => esc_html__( 'Custom', 'garseo' ),
            'return_value' => 'yes',
            'condition'     => [
                'el_bg_parallax_img[url]!' => ''
            ] 
        ]
    );
    $el->start_popover();
    $el->add_control(
        'el_bg_parallax_effect_opacity',
        [
            'label' => esc_html__( 'Opacity', 'garseo' ),
            'type' => 'number',
            'default' => 1,
            'min' => 0,
            'max' => 1,
            'step' => 0.1,
        ]
    );
    $el->add_control(
        'el_bg_parallax_effect_translate_dir',
        [
            'label' => esc_html__( 'Translate Direction', 'garseo' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'x' => esc_html__('X', 'garseo'), 
                'y' => esc_html__('Y', 'garseo'), 
            ],
            'default' => 'y',
        ],
    );
    $el->add_control(
        'el_bg_parallax_effect_x',
        [
            'label' => esc_html__( 'TranslateX', 'garseo' ),
            'type' => 'slider',
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => -1000,
                    'max' => 1000,
                ],
            ],
            'default' => [
                'unit' => 'px',
                'size' => 100,
            ],
            'condition' => [
                'el_bg_parallax_effect_translate_dir' => 'x',
            ],
        ],
    );
    $el->add_control(
        'el_bg_parallax_effect_y',
        [
            'label' => esc_html__( 'TranslateY', 'garseo' ),
            'type' => 'slider',
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => -1000,
                    'max' => 1000,
                ],
            ],
            'default' => [
                'unit' => 'px',
                'size' => 200,
            ],
            'condition' => [
                'el_bg_parallax_effect_translate_dir' => 'y',
            ],
        ],
    );
    $el->add_control(
        'el_bg_parallax_effect_rotate',
        [
            'label' => esc_html__( 'Rotate', 'garseo' ),
            'type' => 'number',
            'min' => -360,
            'max' => 360,
            'default' => 0,
            'placeholder' => esc_html__('Ex: 50', 'garseo'),
        ]
    );
    $el->add_control(
        'el_bg_parallax_effect_scale',
        [
            'label' => esc_html__( 'Scale', 'garseo' ),
            'type' => 'number',
            'default' => 1,
            'min' => -2,
            'max' => 2,
            'step' => 0.1,
            'placeholder' => esc_html__('Ex: 1.2', 'garseo'),
        ]
    );
    $el->end_popover(); 
    $el->end_controls_section();
}

/*
    Overlay
*/
add_action( 'elementor/element/container/section_layout/after_section_end', 'garseo_element_custom_overlay', 1, 1 ); 
function garseo_element_custom_overlay( \Elementor\Element_Base $el ) {
    $el->start_controls_section(
        'el_custom_overlay',
        [
            'label' => esc_html__( 'Garseo Overlay', 'garseo' ),
            'tab' => \Elementor\Controls_Manager::TAB_LAYOUT,
        ],
    );

    $el->add_control(
        'el_number_layer_overlay',
        [
            'label' => esc_html__( 'Number of Overlay', 'garseo' ),
            'type' => 'select',
            'options' => [
                ''  => 'None',
                '1' => 'One Layer',
                'multiple' => 'Multilayer',
            ],
            'default' => '',
        ],
    );

    $el->add_control(
        'el_overlay_effects',
        [
            'label' => esc_html__( 'Effect', 'garseo' ),
            'type' => 'select',
            'options' => [
                ''  => 'None',
                'cursor-spotlight' => 'Cursor Spotlight',
            ],
            'default' => '',
            'condition' => [
                'el_number_layer_overlay!' => '',
            ],
        ],
    );

    // Onelayer
    $el->add_group_control(
        \Elementor\Group_Control_Background::get_type(),
        [
            'name' => 'el_bg_overlay',
            'types' => [ 'classic', 'gradient'],
            'fields_options' => [
                'background' => [
                    'label' => __( 'Background', 'garseo' ),
                ],
                'color' => [
                    'selectors' => [
                        '{{WRAPPER}} .e-con-overlay' => '--pxl-background-color: {{VALUE}};',
                    ],
                ],
            ],
            'selector' => '{{WRAPPER}} .e-con-overlay',
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ]
    );
    $el->add_control(
        'el_divider3', 
        [ 
            'type' => \Elementor\Controls_Manager::DIVIDER,
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ],
    );
    $el->add_responsive_control(
        'el_overlay_opacity',
        [
            'label' => esc_html__('Opacity', 'garseo'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%', 'custom'],
            'default' => [
                'unit' => '%',
                'size' => 50,
            ],
            'range' => [
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .e-con-overlay' => 'opacity: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ],
    );
    $el->add_group_control(
        \Elementor\Group_Control_Css_Filter::get_type(),
        [
            'name' => 'el_overlay_css_filters',
            'selector' => '{{WRAPPER}} .e-con-overlay',
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ]
    );
    $el->add_control(
        'el_overlay_size',
        [
            'label' => esc_html__( 'Size', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ]
    );
    $el->start_popover();
        $el->add_responsive_control(
            'el_overlay_width',
            [
                'label' => esc_html__('Width', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'el_number_layer_overlay' => '1',
                ],
            ],
        );
        $el->add_responsive_control(
            'el_overlay_height',
            [
                'label' => esc_html__('Height', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'el_number_layer_overlay' => '1',
                ],
            ],
        );
    $el->end_popover();
    $el->add_control(
        'el_overlay_border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'garseo' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'custom' ],
            'selectors' => [
                '{{WRAPPER}} .e-con-overlay' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ]
    );
    $el->add_control(
        'el_divider4', 
        [ 
            'type' => \Elementor\Controls_Manager::DIVIDER,
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ],
    );
    $el->add_control(
        'el_overlay_position',
        [
            'label' => esc_html__( 'Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
            'condition' => [
                'el_number_layer_overlay' => '1',
            ],
        ],
    );
    $el->start_popover();

        $el->add_responsive_control(
            'el_overlay_t',
            [
                'label' => esc_html__('Top', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'el_number_layer_overlay' => '1',
                ],
            ]
        );
        $el->add_responsive_control(
            'el_overlay_r',
            [
                'label' => esc_html__('Right', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $el->add_responsive_control(
            'el_overlay_b',
            [
                'label' => esc_html__('Bottom', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $el->add_responsive_control(
            'el_overlay_l',
            [
                'label' => esc_html__('Left', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%','em','rem', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .e-con-overlay' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    $el->end_popover();

    // Multilayer
    $item = new \Elementor\Repeater();
    $item->add_group_control(
        \Elementor\Group_Control_Background::get_type(),
        [
            'name' => 'el_bg_overlay',
            'types' => [ 'classic', 'gradient'],
            'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}',
            'exclude' => ['image'],
        ],
    );
    $item->add_control(
        'el_divider6', 
        [ 'type' => \Elementor\Controls_Manager::DIVIDER]
    );
    $item->add_responsive_control(
        'el_item_overlay_opacity',
        [
            'label' => esc_html__('Opacity', 'garseo'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%', 'custom'],
            'default' => [
                'unit' => '%',
                'size' => 50,
            ],
            'range' => [
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'opacity: {{SIZE}}{{UNIT}};',
            ],
        ],
    );
    $item->add_group_control(
        \Elementor\Group_Control_Css_Filter::get_type(),
        [
            'name' => 'el_item_overlay_css_filters',
            'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}',
        ]
    );
    $item->add_control(
        'el_item_overlay_size',
        [
            'label' => esc_html__( 'Size', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
        ]
    );
    $item->start_popover();
        $item->add_responsive_control(
            'el_item_overlay_width',
            [
                'label' => esc_html__('Width', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ],
        );
        $item->add_responsive_control(
            'el_item_overlay_height',
            [
                'label' => esc_html__('Height', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ],
        );
    $item->end_popover();
    $item->add_control(
        'el_item_overlay_border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'garseo' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    $item->add_control(
        'el_divider5', 
        [ 'type' => \Elementor\Controls_Manager::DIVIDER]
    );
    $item->add_control(
        'el_item_overlay_position',
        [
            'label' => esc_html__( 'Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
        ]
    );
    $item->start_popover();

        $item->add_responsive_control(
            'el_item_overlay_t',
            [
                'label' => esc_html__('Top', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $item->add_responsive_control(
            'el_item_overlay_r',
            [
                'label' => esc_html__('Right', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'right: {{SIZE}}{{UNIT}};',
                    
                ],
            ]
        );
        $item->add_responsive_control(
            'el_item_overlay_b',
            [
                'label' => esc_html__('Bottom', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $item->add_responsive_control(
            'el_item_overlay_l',
            [
                'label' => esc_html__('Left', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    $item->end_popover();
    $el->add_control(
        'el_overlays',
        [
            'label'   => esc_html__( 'Overlays', 'garseo' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $item->get_controls(),
            'default' => [],
            'condition' => [
                'el_number_layer_overlay' => 'multiple',
            ],
        ],
    );
    $el->end_controls_section();
};

/*
    Overlay
*/
add_action( 'elementor/element/container/section_layout/after_section_end', 'garseo_element_custom_layers', 1, 1 ); 
function garseo_element_custom_layers( \Elementor\Element_Base $el ) {
    $el->start_controls_section(
        'el_custom_layers',
        [
            'label' => esc_html__( 'Garseo Layers', 'garseo' ),
            'tab' => \Elementor\Controls_Manager::TAB_LAYOUT,
        ],
    );
    $item = new \Elementor\Repeater();
    $item->add_control(
        'el_bg_parallax_img',
        [
            'label' => esc_html__( 'Image', 'garseo' ),
            'type' => 'media',
        ]
    );
    $item->add_control(
        'el_divider6', 
        [ 'type' => \Elementor\Controls_Manager::DIVIDER]
    );
    $item->add_responsive_control(
        'el_layer_opacity',
        [
            'label' => esc_html__('Opacity', 'garseo'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%', 'custom'],
            'default' => [
                'unit' => '%',
                'size' => 50,
            ],
            'range' => [
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'opacity: {{SIZE}}{{UNIT}};',
            ],
        ],
    );
    $item->add_group_control(
        \Elementor\Group_Control_Css_Filter::get_type(),
        [
            'name' => 'el_layer_css_filters',
            'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}',
        ]
    );
    $item->add_control(
        'el_layer_size',
        [
            'label' => esc_html__( 'Size', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
        ]
    );
    $item->start_popover();
        $item->add_responsive_control(
            'el_layer_width',
            [
                'label' => esc_html__('Width', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ],
        );
        $item->add_responsive_control(
            'el_layer_height',
            [
                'label' => esc_html__('Height', 'garseo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ],
        );
    $item->end_popover();
    $item->add_control(
        'el_layer_border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'garseo' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    $item->add_control(
        'el_divider5', 
        [ 'type' => \Elementor\Controls_Manager::DIVIDER]
    );
    $item->add_control(
        'el_layer_position',
        [
            'label' => esc_html__( 'Position', 'garseo' ),
            'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
            'default' => '',
        ]
    );
    $item->start_popover();
        $item->add_responsive_control(
            'el_layer_t',
            [
                'label' => esc_html__('Top', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $item->add_responsive_control(
            'el_layer_r',
            [
                'label' => esc_html__('Right', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'default' => [
                    'unit' => 'custom',
                    'size' => 'auto',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'right: {{SIZE}}{{UNIT}};',
                    
                ],
            ]
        );
        $item->add_responsive_control(
            'el_layer_b',
            [
                'label' => esc_html__('Bottom', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'default' => [
                    'unit' => 'custom',
                    'size' => 'auto',
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $item->add_responsive_control(
            'el_layer_l',
            [
                'label' => esc_html__('Left', 'garseo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    $item->end_popover();
    $el->add_control(
        'el_layers',
        [
            'label'   => esc_html__( 'Layers', 'garseo' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $item->get_controls(),
            'default' => [],
        ],
    );
    $el->end_controls_section();
};

/*
    HTML Render
*/
add_filter( 'pxl_element_container/before-render', 'garseo_element_before_render', 1, 2) ;
function garseo_element_before_render($output, $settings) {
    // Background parallax
    if(!empty($settings['el_bg_parallax_img']['url'])){
        wp_enqueue_script( 'gsap' );
        wp_enqueue_script( 'scroll-trigger' );
        wp_enqueue_script( 'garseo-parallax' );
        $translate_x = (!empty($settings['el_bg_parallax_effect_x']) && isset($settings['el_bg_parallax_effect_x'])) ? ($settings['el_bg_parallax_effect_x']['size'] ?? 0) : 0;
        $translate_y = (!empty($settings['el_bg_parallax_effect_y']) && isset($settings['el_bg_parallax_effect_y'])) ? ($settings['el_bg_parallax_effect_y']['size'] ?? 0) : 0;
        $rotate      = (!empty($settings['el_bg_parallax_effect_rotate'])) ? $settings['el_bg_parallax_effect_rotate'] : 0;
        $scale       = (!empty($settings['el_bg_parallax_effect_scale'])) ? $settings['el_bg_parallax_effect_scale'] : 1;
        $opacity     = (!empty($settings['el_bg_parallax_effect_opacity'])) ? $settings['el_bg_parallax_effect_opacity'] : 1;
        $effects = [
            'translateX' => $translate_x,
            'translateY' => $translate_y,
            'rotate'     => $rotate,
            'scale'      => $scale,
            'opacity'    => $opacity
        ];
        $data_parallax = json_encode($effects);
        $output .= '<div class="e-con-background-parallax" data-parallax="'.esc_attr($data_parallax).'"></div>';
    }
    
    // Overlay
    if($settings['el_number_layer_overlay'] == '1') {
        $output .= '<div class="e-con-overlay '.$settings['el_overlay_effects'].'"></div>';
    }else{
        $is_overlays = isset($settings['el_overlays']) && !empty($settings['el_overlays']) && count($settings['el_overlays']) || false;
        if($is_overlays) {
            foreach($settings['el_overlays'] as $key => $overlay) {
                $output .= '<div class="e-con-overlay elementor-repeater-item-'.esc_attr($overlay['_id']).'"></div>';
            }
        }
    }
    $is_layers = isset($settings['el_layers']) && !empty($settings['el_layers']) && count($settings['el_layers']) || false;
    if($is_layers) {
        foreach($settings['el_layers'] as $key => $layer) {
            $output .= '<span class="e-con-layer elementor-repeater-item-'.esc_attr($layer['_id']).'"></span>';
        }
    }

    return $output;
}
