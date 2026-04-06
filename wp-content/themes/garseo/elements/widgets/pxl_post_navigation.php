<?php
    pxl_add_custom_widget(
        array(
            'name' => 'pxl_post_navigation',
            'title' => esc_html__('Case  Post Navigation', 'garseo' ),
            'icon' => 'eicon-navigation-horizontal',
            'categories' => array('pxltheme-core'),
            'params' => array(
                'sections' => array(
                    array(
                        'name' => 'section_content',
                        'label' => esc_html__('Content', 'garseo' ),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'controls' => array(
                            array(
                                'name' => 'color',
                                'label' => esc_html__('Color', 'garseo' ),
                                'type' => \Elementor\Controls_Manager::COLOR,
                                'selectors' => [
                                    '{{WRAPPER}} .pxl-post-navigation a svg path' => 'stroke: {{VALUE}};',
                                ],
                            ),
                            array(
                                'name' => 'color_hv',
                                'label' => esc_html__('Color Hover', 'garseo' ),
                                'type' => \Elementor\Controls_Manager::COLOR,
                                'selectors' => [
                                    '{{WRAPPER}} .pxl-post-navigation a:hover svg path' => 'stroke: {{VALUE}};',
                                ],
                            ),
                            array(
                                'name' => 'border_width_outline_gradient',
                                'label' => esc_html__('Size', 'garseo' ),
                                'type' => \Elementor\Controls_Manager::SLIDER,
                                'control_type' => 'responsive',
                                'size_units' => [ 'px' ],
                                'range' => [
                                    'px' => [
                                        'min' => 0,
                                        'max' => 300,
                                    ],
                                ],
                                'selectors' => [
                                    '{{WRAPPER}} .pxl-post-navigation a svg' => 'width: {{SIZE}}{{UNIT}} !important;',
                                ],
                            ),
                        ),
                    ),
                ),
            ),
        ),
        garseo_get_class_widget_path()
    )
?>