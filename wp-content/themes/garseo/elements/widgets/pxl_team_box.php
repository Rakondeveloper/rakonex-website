<?php
// Register Team Box Widget
pxl_add_custom_widget(
    array(
        'name' => 'pxl_team_box',
        'title' => esc_html__('Case Team Box', 'garseo' ),
        'icon' => 'eicon-user-preferences',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'title',
                            'label' => esc_html__('Name', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'label_block' => true,
                        ),
                        array(
                            'name' => 'image',
                            'label' => esc_html__('Image', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                        ),
                        array(
                            'name' => 'pos',
                            'label' => esc_html__('Position', 'garseo'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                        ),
                        array(
                            'name' => 'image_sig',
                            'label' => esc_html__('Image Hover', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                        ),
                    ),
                ),
                array(
                    'name' => 'tab_style_cl1',
                    'label' => esc_html__('Content Style ', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'title_color',
                            'label' => esc_html__('Title Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box .box-title .pxl-item--title' => 'color: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' => 'title_typography',
                            'label' => esc_html__('Title Typography', 'garseo' ),
                            'type' => \Elementor\Group_Control_Typography::get_type(),
                            'control_type' => 'group',
                            'selector' => '{{WRAPPER}} .pxl-team-box .box-title .pxl-item--title',
                        ),
                        array(
                            'name' => 'position_color',
                            'label' => esc_html__('Position Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'separator' => 'before',
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box .box-title .pxl-item--position' => 'color: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' => 'position_typography',
                            'label' => esc_html__('Position Typography', 'garseo' ),
                            'type' => \Elementor\Group_Control_Typography::get_type(),
                            'control_type' => 'group',
                            'selector' => '{{WRAPPER}} .pxl-team-box .box-title .pxl-item--position',
                            'separator' => 'after',
                        ),
                    ),
                ),
                array(
                    'name' => 'tab_style_cl',
                    'label' => esc_html__('Box Gradient Color ', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'clf',
                            'label' => esc_html__('Gradient Color From', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box ' => '--gradient-color-from: {{VALUE}} !important;',
                            ],
                        ),
                        array(
                            'name' => 'clt',
                            'label' => esc_html__('Gradient Color To', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box ' => '--gradient-color-to: {{VALUE}} !important;',
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'im_cl',
                    'label' => esc_html__('Box Image Gradient Color ', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'imf',
                            'label' => esc_html__('Gradient Color From', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box .pxl-item--images .pxl-item--img-hover::before ' => '--gradient-color-from: {{VALUE}} !important; background: linear-gradient(90deg, var(--gradient-color-from) 0%, var(--gradient-color-to) 100%);',
                            ],
                        ),
                        array(
                            'name' => 'imt',
                            'label' => esc_html__('Gradient Color To', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-team-box .pxl-item--images .pxl-item--img-hover::before ' => '--gradient-color-to: {{VALUE}} !important;',
                            ],
                        ),
                    ),
                ),
                garseo_widget_animation_settings(),
            ),
        ),
    ),
    garseo_get_class_widget_path()
);