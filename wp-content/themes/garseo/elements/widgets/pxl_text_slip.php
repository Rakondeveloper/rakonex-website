<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_text_slip',
        'title' => esc_html__('BR Title Slip', 'garseo' ),
        'icon' => 'eicon-heading',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'items',
                            'label' => esc_html__('Content', 'garseo'),
                            'type' => \Elementor\Controls_Manager::REPEATER,
                            'controls' => array(
                                array(
                                    'name' => 'text',
                                    'label' => esc_html__('Text', 'garseo' ),
                                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                                    'label_block' => true,
                                ),
                                array(
                                    'name' => 'pxl_icon',
                                    'label' => esc_html__('Icon', 'garseo' ),
                                    'type' => \Elementor\Controls_Manager::ICONS,
                                    'fa4compatibility' => 'icon',
                                ),
                            ),
                            'title_field' => '{{{ text }}}',
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style_text',
                    'label' => esc_html__('Text', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'text_tag',
                            'label' => esc_html__('HTML Tag', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'h1' => 'H1',
                                'h2' => 'H2',
                                'h3' => 'H3',
                                'h4' => 'H4',
                                'h5' => 'H5',
                                'h6' => 'H6',
                                'div' => 'div',
                                'span' => 'span',
                                'p' => 'p',
                            ],
                            'default' => 'h3',
                        ),
                        array(
                            'name' => 'banner',
                            'label' => esc_html__('Banner', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'no' => 'No',
                                'yes' => 'Yes',
                            ],
                            'default' => 'no',
                        ),
                        array(
                            'name' => 'hi_ic',
                            'label' => esc_html__('Hide Dot', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'ic-no' => 'No',
                                'ic-yes' => 'Yes',
                            ],
                            'default' => 'ic-no',
                        ),
                        array(
                            'name' => 'background_color',
                            'label' => esc_html__('Background Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'dot_color',
                            'label' => esc_html__('Dot Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--text:before' => 'background-color: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' => 'text_color',
                            'label' => esc_html__('Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--text' => 'color: {{VALUE}};',
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--text svg path' => 'fill: {{VALUE}};',
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--text i' => 'color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'text_typography',
                            'label' => esc_html__('Typography', 'garseo' ),
                            'type' => \Elementor\Group_Control_Typography::get_type(),
                            'control_type' => 'group',
                            'selector' => '{{WRAPPER}} .pxl-text-slip .pxl-item--text',
                        ),
                        array(
                            'name' => 'text_effect',
                            'label' => esc_html__('Effect', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'no-effect' => 'None',
                                'pxl-slide-to-left' => 'Slide Right To Left',
                                'pxl-slide-to-right' => 'Slide Left To Right',
                            ],
                            'default' => 'no-effect',
                        ),
                        array(
                            'name' => 'effect_speed',
                            'label' => esc_html__('Effect Speed', 'garseo'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'label_block' => true,
                            'description' => 'Default: 10000 - Unit: ms',
                            'condition' => [
                                'text_effect' => ['pxl-slide-to-left', 'pxl-slide-to-right'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style_banner_1',
                    'label' => esc_html__('Banner 1', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'tfr1',
                            'label' => esc_html__('Transform Rotate', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => [ 'deg' ],
                            'range' => [
                                'deg' => [
                                    'min' => 0,
                                    'max' => 360,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(1)' => 'transform: rotate({{SIZE}}deg) !important;',
                            ],
                        ),
                        array(
                            'name' =>'gr_color_from_1',
                            'label' => esc_html__('From', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(1)' => 'background-image: linear-gradient(to right, var(--gradient-color-from), var(--gradient-color-to));--gradient-color-from: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' =>'gr_color_to_1',
                            'label' => esc_html__('To', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(1)' => '--gradient-color-to: {{VALUE}} !important;',
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style_banner_2',
                    'label' => esc_html__('Banner 2', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'condition' => [
                        'banner' => 'yes',
                    ],
                    'controls' => array(
                        array(
                            'name' => 'tfr2',
                            'label' => esc_html__('Transform Rotate', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => [ 'deg' ],
                            'range' => [
                                'deg' => [
                                    'min' => 0,
                                    'max' => 360,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2)' => 'transform: rotate({{SIZE}}deg) !important;',
                            ],
                        ),
                        array(
                            'name' => 'spt',
                            'label' => esc_html__('Margin Top', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => [ 'px' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 360,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2)' => 'margin-top:{{SIZE}}{{UNIT}}',
                            ],
                        ),
                        array(
                            'name' =>'cl_bn2',
                            'label' => esc_html__('Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2) .pxl-item--text' => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2) .pxl-item--text:before' => 'background-color: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' =>'gr_color_from_2',
                            'label' => esc_html__('From', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2)' => 'background-image: linear-gradient(to right, var(--gradient-color-from), var(--gradient-color-to));--gradient-color-from: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' =>'gr_color_to_2',
                            'label' => esc_html__('To', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-text-slip .pxl-item--container:nth-child(2)' => '--gradient-color-to: {{VALUE}} !important;',
                            ],
                        ),
                    ),
                ),garseo_widget_animation_settings(),
            ),
        ),
    ),garseo_get_class_widget_path()
);