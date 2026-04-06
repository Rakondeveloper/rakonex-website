<?php

add_action( 'pxl_post_metabox_register', 'garseo_page_options_register' );
function garseo_page_options_register( $metabox ) {

	$panels = [
		'post' => [
			'opt_name'            => 'post_option',
			'display_name'        => esc_html__( 'Post Settings', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'post_settings' => [
					'title'  => esc_html__( 'Post Settings', 'garseo' ),
					'icon'   => 'el el-refresh',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'post_', 'default' => true, 'default_value' => '-1']),
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'           => 'custom_main_title',
								'type'         => 'text',
								'title'        => esc_html__( 'Custom Main Title', 'garseo' ),
								'subtitle'     => esc_html__( 'Custom heading text title', 'garseo' ),
								'required' => array( 'pt_mode', '!=', 'none' )
							),
							array(
								'id'           => 'custom_sub_title',
								'type'         => 'text',
								'title'        => esc_html__( 'Custom Sub title', 'garseo' ),
								'subtitle'     => esc_html__( 'Add short description for page title', 'garseo' ),
								'required' => array( 'pt_mode', '!=', 'none' )
							)
						),
					)
				]
			]
		],
		'page' => [
			'opt_name'            => 'pxl_page_options',
			'display_name'        => esc_html__( 'Page Options', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__( 'Header', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						garseo_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						garseo_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'logo_m',
								'type'     => 'media',
								'title'    => esc_html__('Mobile Logo', 'garseo'),
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__( 'Menu', 'garseo' ),
								'options'  => garseo_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'garseo'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'garseo'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'garseo'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'garseo'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__( 'Page Title', 'garseo' ),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						])
					)
				],
				'content' => [
					'title'  => esc_html__( 'Content', 'garseo' ),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'       => 'site_loader',
								'type'     => 'switch',
								'title'    => esc_html__('Loader', 'garseo'),
								'default'  => false
							),
							array(
								'id'       => 'loader_logo',
								'type'     => 'media',
								'title'    => esc_html__('Logo', 'garseo'),
								'url'      => false,
								'required' => array( 0 => 'site_loader', 1 => 'equals', 2 => true ),
							),
							array(
								'id'       => 'loader_logo_height',
								'type'     => 'dimensions',
								'title'    => esc_html__('Logo Height', 'garseo'),
								'width'    => false,
								'unit'     => 'px',
								'output'    => array('.pxl-loader .loader-logo img'),
								'required' => array( 0 => 'site_loader', 1 => 'equals', 2 => true ),
							),
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array( '#pxl-wapper #pxl-main' ),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array( 'px' ),
								'units_extended' => 'false',
								'title'          => esc_html__( 'Spacing Top/Bottom', 'garseo' ),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							), 
						)
					)
				],
				'footer' => [
					'title'  => esc_html__( 'Footer', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						garseo_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'garseo'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'garseo'),
									'on' => esc_html__('On', 'garseo'),
									'off' => esc_html__('Off', 'garseo'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'garseo'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'garseo'),
									'style-round' => esc_html__('Round', 'garseo'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
				'colors' => [
					'title'  => esc_html__( 'Colors', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						array(
							array(
								'id'       => 'content_bgp_color',
								'type'     => 'color_rgba',
								'title'    => esc_html__('Body Background Color', 'garseo'),
								'subtitle' => esc_html__('Body Background color.', 'garseo'),
								'output'   => array('background-color' => 'body')
							),
							array(
								'id'          => 'primary_color',
								'type'        => 'color',
								'title'       => esc_html__('Primary Color', 'garseo'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'gradient_color',
								'type'        => 'color_gradient',
								'title'       => esc_html__('Gradient Color', 'garseo'),
								'transparent' => false,
								'default'  => array(
									'from' => '',
									'to'   => '', 
								),
							),
							array(
								'id'          => 'gradient_color2',
								'type'        => 'color_gradient',
								'title'       => esc_html__('Gradient Color2', 'garseo'),
								'transparent' => false,
								'default'  => array(
									'from' => '',
									'to'   => '', 
								),
							),
						)
					)
				],
				'extra' => [
					'title'  => esc_html__( 'Extra', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						array(
							array(
								'id' => 'body_custom_class',
								'type' => 'text',
								'title' => esc_html__('Body Custom Class', 'garseo'),
							),
						)
					)
				]
			]
		],
		'portfolio' => [
			'opt_name'            => 'pxl_portfolio_options',
			'display_name'        => esc_html__( 'Product Options', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header1' => [
					'title'  => esc_html__( 'Header', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						garseo_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						garseo_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__( 'Menu', 'garseo' ),
								'options'  => garseo_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'garseo'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'garseo'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'garseo'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'garseo'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__( 'Page Title', 'garseo' ),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						])
					)
				],
				'content' => [
					'title'  => esc_html__( 'Content', 'garseo' ),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array( '#pxl-wapper #pxl-main' ),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array( 'px' ),
								'units_extended' => 'false',
								'title'          => esc_html__( 'Spacing Top/Bottom', 'garseo' ),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							), 
						)
					)
				],
				'footer' => [
					'title'  => esc_html__( 'Footer', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						garseo_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'garseo'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'garseo'),
									'on' => esc_html__('On', 'garseo'),
									'off' => esc_html__('Off', 'garseo'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'garseo'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'garseo'),
									'style-round' => esc_html__('Round', 'garseo'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
			]
		],
		'product' => [
			'opt_name'            => 'pxl_product_options',
			'display_name'        => esc_html__( 'Portfolio Options', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header1' => [
					'title'  => esc_html__( 'Header', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						garseo_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						garseo_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__( 'Menu', 'garseo' ),
								'options'  => garseo_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'garseo'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'garseo'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'garseo'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'garseo'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__( 'Page Title', 'garseo' ),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						])
					)
				],
				'content' => [
					'title'  => esc_html__( 'Content', 'garseo' ),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array( '#pxl-wapper #pxl-main' ),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array( 'px' ),
								'units_extended' => 'false',
								'title'          => esc_html__( 'Spacing Top/Bottom', 'garseo' ),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							), 
						)
					)
				],
				'footer' => [
					'title'  => esc_html__( 'Footer', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						garseo_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
			]
		],
		'service' => [
			'opt_name'            => 'pxl_service_options',
			'display_name'        => esc_html__( 'Service Options', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__( 'General', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						array(
							array(
								'id'=> 'service_external_link',
								'type' => 'text',
								'title' => esc_html__('External Link', 'garseo'),
								'validate' => 'url',
								'default' => '',
							),
							array(
								'id'       => 'service_icon_type',
								'type'     => 'button_set',
								'title'    => esc_html__('Icon Type', 'garseo'),
								'options'  => array(
									'icon'  => esc_html__('Icon', 'garseo'),
									'image'  => esc_html__('Image', 'garseo'),
								),
								'default'  => 'icon'
							),
							array(
								'id'       => 'service_icon_font',
								'type'     => 'pxl_iconpicker',
								'title'    => esc_html__('Icon', 'garseo'),
								'required' => array( 0 => 'service_icon_type', 1 => 'equals', 2 => 'icon' ),
								'force_output' => true
							),
							array(
								'id'       => 'service_icon_img',
								'type'     => 'media',
								'title'    => esc_html__('Icon Image', 'garseo'),
								'default' => '',
								'required' => array( 0 => 'service_icon_type', 1 => 'equals', 2 => 'image' ),
								'force_output' => true
							),
						)
					)
				],
				'header1' => [
					'title'  => esc_html__( 'Header', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						garseo_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						garseo_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__( 'Menu', 'garseo' ),
								'options'  => garseo_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'garseo'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'garseo'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'garseo'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'garseo'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__( 'Page Title', 'garseo' ),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						])
					)
				],
				'content' => [
					'title'  => esc_html__( 'Content', 'garseo' ),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array( '#pxl-wapper #pxl-main' ),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array( 'px' ),
								'units_extended' => 'false',
								'title'          => esc_html__( 'Spacing Top/Bottom', 'garseo' ),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							), 
						)
					)
				],
				'footer' => [
					'title'  => esc_html__( 'Footer', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						garseo_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'garseo'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'garseo'),
									'on' => esc_html__('On', 'garseo'),
									'off' => esc_html__('Off', 'garseo'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'garseo'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'garseo'),
									'style-round' => esc_html__('Round', 'garseo'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
			]
		],
		'industries' => [
			'opt_name'            => 'pxl_industries_options',
			'display_name'        => esc_html__( 'Industries Options', 'garseo' ),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__( 'General', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						array(
							array(
								'id'=> 'industries_external_link',
								'type' => 'text',
								'title' => esc_html__('External Link', 'garseo'),
								'validate' => 'url',
								'default' => '',
							),
							array(
								'id'=> 'position',
								'type' => 'text',
								'title' => esc_html__('Position', 'garseo'),
								'default' => '',
							),
						)
					)
				],
				'header1' => [
					'title'  => esc_html__( 'Header', 'garseo' ),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						garseo_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						garseo_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__( 'Menu', 'garseo' ),
								'options'  => garseo_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'garseo'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'garseo'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'garseo'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'garseo'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__( 'Page Title', 'garseo' ),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						garseo_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						])
					)
				],
				'content' => [
					'title'  => esc_html__( 'Content', 'garseo' ),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						garseo_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array( '#pxl-wapper #pxl-main' ),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array( 'px' ),
								'units_extended' => 'false',
								'title'          => esc_html__( 'Spacing Top/Bottom', 'garseo' ),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							), 
						)
					)
				],
				'footer' => [
					'title'  => esc_html__( 'Footer', 'garseo' ),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						garseo_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'garseo'),
								'options'  => array(
									'show' => esc_html__('Show', 'garseo'),
									'hide'  => esc_html__('Hide', 'garseo'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'garseo'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'garseo'),
									'on' => esc_html__('On', 'garseo'),
									'off' => esc_html__('Off', 'garseo'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'garseo'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'garseo'),
									'style-round' => esc_html__('Round', 'garseo'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
			]
		],

		'pxl-template' => [ //post_type
		'opt_name'            => 'pxl_hidden_template_options',
		'display_name'        => esc_html__( 'Template Options', 'garseo' ),
		'show_options_object' => false,
		'context'  => 'advanced',
		'priority' => 'default',
		'sections'  => [
			'header' => [
				'title'  => esc_html__( 'General', 'garseo' ),
				'icon'   => 'el-icon-website',
				'fields' => array(
					array(
						'id'    => 'template_type',
						'type'  => 'select',
						'title' => esc_html__('Type', 'garseo'),
						'options' => [
							'df'       	   => esc_html__('Select Type', 'garseo'), 
							'header'       => esc_html__('Header Desktop', 'garseo'),
							'header-mobile'       => esc_html__('Header Mobile', 'garseo'),
							'footer'       => esc_html__('Footer', 'garseo'), 
							'mega-menu'    => esc_html__('Mega Menu', 'garseo'), 
							'page-title'   => esc_html__('Page Title', 'garseo'), 
							'tab' => esc_html__('Tab', 'garseo'),
							'hidden-panel' => esc_html__('Hidden Panel', 'garseo'),
							'popup' => esc_html__('Popup', 'garseo'),
							'widget' => esc_html__('Widget Sidebar', 'garseo'),
							'page' => esc_html__('Page', 'garseo'),
							'slider' => esc_html__('Slider', 'garseo'),
						],
						'default' => 'df',
					),
					array(
						'id'    => 'header_type',
						'type'  => 'select',
						'title' => esc_html__('Header Type', 'garseo'),
						'options' => [
							'px-header--default'       	   => esc_html__('Default', 'garseo'), 
							'px-header--transparent'       => esc_html__('Transparent', 'garseo'),
							'px-header--left_sidebar'       => esc_html__('Left Sidebar', 'garseo'),
						],
						'default' => 'px-header--default',
						'indent' => true,
						'required' => array( 0 => 'template_type', 1 => 'equals', 2 => 'header' ),
					),

					array(
						'id'    => 'header_mobile_type',
						'type'  => 'select',
						'title' => esc_html__('Header Type', 'garseo'),
						'options' => [
							'px-header--default'       	   => esc_html__('Default', 'garseo'), 
							'px-header--transparent'       => esc_html__('Transparent', 'garseo'),
						],
						'default' => 'px-header--default',
						'indent' => true,
						'required' => array( 0 => 'template_type', 1 => 'equals', 2 => 'header-mobile' ),
					),

					array(
						'id'    => 'hidden_panel_position',
						'type'  => 'select',
						'title' => esc_html__('Hidden Panel Position', 'garseo'),
						'options' => [
							'top'       	   => esc_html__('Top', 'garseo'),
							'right'       	   => esc_html__('Right', 'garseo'),
						],
						'default' => 'right',
						'required' => array( 0 => 'template_type', 1 => 'equals', 2 => 'hidden-panel' ),
					),
					array(
						'id'          => 'hidden_panel_height',
						'type'        => 'text',
						'title'       => esc_html__('Hidden Panel Height', 'garseo'),
						'subtitle'       => esc_html__('Enter number.', 'garseo'),
						'transparent' => false,
						'default'     => '',
						'force_output' => true,
						'required' => array( 0 => 'hidden_panel_position', 1 => 'equals', 2 => 'top' ),
					),
					array(
						'id'          => 'hidden_panel_boxcolor',
						'type'        => 'color',
						'title'       => esc_html__('Box Color', 'garseo'),
						'transparent' => false,
						'default'     => '',
						'required' => array( 0 => 'template_type', 1 => 'equals', 2 => 'hidden-panel' ),
					),

					array(
						'id'          => 'header_sidebar_width',
						'type'        => 'slider',
						'title'       => esc_html__('Header Sidebar Width', 'garseo'),
						"default"   => 300,
						"min"       => 50,
						"step"      => 1,
						"max"       => 900,
						'force_output' => true,
						'required' => array( 0 => 'header_type', 1 => 'equals', 2 => 'px-header--left_sidebar' ),
					),

					array(
						'id'          => 'header_sidebar_border',
						'type'        => 'border',
						'title'       => esc_html__('Header Sidebar Border', 'garseo'),
						'force_output' => true,
						'required' => array( 0 => 'header_type', 1 => 'equals', 2 => 'px-header--left_sidebar' ),
						'default' => '',
					),
				),

			],
		]
	],
];

$metabox->add_meta_data( $panels );
}
