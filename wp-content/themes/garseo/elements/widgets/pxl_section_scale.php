<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_section_scale',
        'title' => esc_html__('Case Section Scale', 'garseo' ),
        'icon' => 'eicon-animation',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'garseo' ),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'bg_type',
                            'label' => esc_html__('Background Type', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'img' => 'Image',
                                'video' => 'Video',
                            ],
                            'default' => 'img',
                        ),
                        array(
                            'name' => 'bg_img',
                            'label' => esc_html__('Background Image', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'bg_type' => ['img'],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-section-scale .pxl-sticky-parallax' => 'background-image: url( {{URL}} );',
                            ],  
                        ),
                        array(
                            'name' => 'bg_img_position',
                            'label' => esc_html__( 'Background Image Position', 'garseo' ),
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
                                'initial'       =>  esc_html__( 'Custom', 'garseo' ),
                            ),
                            'default' => '',
                            'selectors' => [
                                '{{WRAPPER}} .pxl-section-scale .pxl-sticky-parallax' => 'background-position: {{VALUE}};',
                            ],
                            'condition' => [
                                'bg_type' => 'img',
                                'bg_img[url]!' => '',
                            ]        
                        ),
                        array(
                            'name' => 'bg_img_size',
                            'label' => esc_html__( 'Background Image Size', 'garseo' ),
                            'type'         => \Elementor\Controls_Manager::SELECT,
                            'hide_in_inner' => true,
                            'options'      => array(
                                ''              => esc_html__( 'Default', 'garseo' ),
                                'auto' => esc_html__( 'Auto', 'garseo' ),
                                'cover'   => esc_html__( 'Cover', 'garseo' ),
                                'contain'  => esc_html__( 'Contain', 'garseo' ),
                            ),
                            'default'      => '',
                            'selectors' => [
                                '{{WRAPPER}} .pxl-section-scale .pxl-sticky-parallax' => 'background-size: {{VALUE}};',
                            ],
                            'condition' => [
                                'bg_type' => 'img',
                                'bg_img[url]!' => '',
                            ]       
                        ),
                        array(
                            'name' => 'bg_video',
                            'label' => esc_html__('Video Link', 'garseo'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'condition' => [
                                'bg_type' => ['video'],
                            ],
                            'description' => 'Video file (mp4 is recommended).'
                        ),
                        array(
                            'name' => 'overlay_color',
                            'label' => esc_html__('Overlay Color', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-section-scale .pxl-section-overlay' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'shape_1',
                            'label' => esc_html__('Shape 1', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                        ),
                        array(
                            'name' => 'shape_2',
                            'label' => esc_html__('Shape 2', 'garseo' ),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                        ),
                    ),
                ),
            ),
        ),
    ),
    garseo_get_class_widget_path()
);