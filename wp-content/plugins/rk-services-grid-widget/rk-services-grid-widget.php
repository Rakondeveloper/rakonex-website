<?php
/**
 * Plugin Name: RK Services Grid – Elementor Widget
 * Description: Services grid with icon/image, hover effects, typography & responsive controls.
 * Version: 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =============================
   ENQUEUE CSS
============================= */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'rk-services-grid',
        plugins_url( 'assets/css/rk-services-grid.css', __FILE__ ),
        [],
        '1.3.0'
    );
});

/* =============================
   REGISTER WIDGET SAFELY
============================= */
add_action( 'elementor/widgets/register', function ( $widgets_manager ) {

    if ( ! did_action( 'elementor/loaded' ) ) return;

class RK_Services_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'rk_services_grid'; }
    public function get_title() { return __( 'RK – Services Grid', 'rk' ); }
    public function get_icon() { return 'eicon-featured-image'; }
    public function get_categories() { return [ 'general' ]; }

    protected function register_controls() {

    /* ================= CONTENT ================= */
    $this->start_controls_section( 'content_section', [ 'label' => 'Services' ] );

    $repeater = new \Elementor\Repeater();

    $repeater->add_control( 'icon_type', [
        'label' => 'Icon Type',
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'icon',
        'options' => [
            'icon'  => 'Icon',
            'image' => 'Image'
        ]
    ]);

    $repeater->add_control( 'icon', [
        'type' => \Elementor\Controls_Manager::ICONS,
        'condition' => [ 'icon_type' => 'icon' ]
    ]);

    $repeater->add_control( 'image', [
        'type' => \Elementor\Controls_Manager::MEDIA,
        'condition' => [ 'icon_type' => 'image' ]
    ]);

    $repeater->add_control( 'title', [
        'label' => 'Title',
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => 'Service Title'
    ]);

    $repeater->add_control( 'description', [
        'label' => 'Description',
        'type' => \Elementor\Controls_Manager::WYSIWYG,
        'default' => 'Service description text.'
    ]);

    $this->add_control( 'services', [
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $repeater->get_controls(),
        'title_field' => '{{{ title }}}'
    ]);

    $this->end_controls_section();

    /* ================= LAYOUT ================= */
    $this->start_controls_section( 'layout_section', [
        'label' => 'Layout',
        'tab' => \Elementor\Controls_Manager::TAB_STYLE
    ]);

    $this->add_responsive_control( 'columns', [
        'label' => 'Columns',
        'type' => \Elementor\Controls_Manager::SELECT,
        'devices' => [ 'desktop','tablet','mobile' ],
        'options' => [
            '2' => '2',
            '3' => '3',
            '4' => '4'
        ],
        'default' => '2',
        'selectors' => [
            '{{WRAPPER}} .rk-services-grid' =>
                'grid-template-columns: repeat({{VALUE}}, 1fr);'
        ]
    ]);

    $this->end_controls_section();

    /* ================= BOX ================= */
    $this->start_controls_section( 'box_style', [
        'label' => 'Box',
        'tab' => \Elementor\Controls_Manager::TAB_STYLE
    ]);

    $this->add_control( 'box_bg', [
        'label' => 'Background',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-item' => 'background-color: {{VALUE}}'
        ]
    ]);

    $this->add_control( 'box_hover_bg', [
        'label' => 'Hover Background',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-item:hover' => 'background-color: {{VALUE}}'
        ]
    ]);

    $this->add_group_control(
        \Elementor\Group_Control_Border::get_type(),
        [
            'name' => 'box_border',
            'selector' => '{{WRAPPER}} .rk-service-item'
        ]
    );

    $this->add_control( 'box_border_hover_color', [
        'label' => 'Border Hover Color',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-item:hover' => 'border-color: {{VALUE}}'
        ]
    ]);

    $this->add_group_control(
        \Elementor\Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'box_shadow',
            'selector' => '{{WRAPPER}} .rk-service-item'
        ]
    );

    $this->end_controls_section();

    /* ================= ICON ================= */
    $this->start_controls_section( 'icon_style', [
        'label' => 'Icon',
        'tab' => \Elementor\Controls_Manager::TAB_STYLE
    ]);

    $this->add_responsive_control( 'icon_size', [
        'label' => 'Icon Size',
        'type' => \Elementor\Controls_Manager::SLIDER,
        'range' => [ 'px' => [ 'min' => 24, 'max' => 120 ] ],
        // 'selectors' => [
        //     '{{WRAPPER}} .rk-icon-box' => '
        //         width: {{SIZE}}{{UNIT}};
        //         height: {{SIZE}}{{UNIT}};
        //     ',
        //     '{{WRAPPER}} .rk-icon-box i,
        //      {{WRAPPER}} .rk-icon-box svg' => '
        //         width: calc({{SIZE}}{{UNIT}} * 0.5);
        //         height: calc({{SIZE}}{{UNIT}} * 0.5);
        //     ',
        //     '{{WRAPPER}} .rk-icon-box img' => '
        //         width: calc({{SIZE}}{{UNIT}} * 0.5);
        //         height: auto;
        //     '
        // ]
    ]);

    $this->add_control( 'icon_color', [
        'label' => 'Icon Color',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-icon-box' => 'color: {{VALUE}}'
        ]
    ]);

    $this->add_control( 'icon_hover_color', [
        'label' => 'Icon Hover Color',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-item:hover .rk-icon-box' => 'color: {{VALUE}}'
        ]
    ]);

    $this->add_control( 'icon_bg', [
        'label' => 'Icon Background',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-icon-box' => 'background-color: {{VALUE}}'
        ]
    ]);

    $this->add_control( 'icon_hover_bg', [
        'label' => 'Icon Hover Background',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-item:hover .rk-icon-box' => 'background-color: {{VALUE}}'
        ]
    ]);

    $this->end_controls_section();

    /* ================= TEXT ================= */
    $this->start_controls_section( 'text_style', [
        'label' => 'Text',
        'tab' => \Elementor\Controls_Manager::TAB_STYLE
    ]);

    $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .rk-service-title'
        ]
    );

    $this->add_control( 'title_color', [
        'label' => 'Title Color',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-title' => 'color: {{VALUE}}'
        ]
    ]);

    $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
            'name' => 'desc_typo',
            'selector' => '{{WRAPPER}} .rk-service-text'
        ]
    );

    $this->add_control( 'desc_color', [
        'label' => 'Description Color',
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rk-service-text' => 'color: {{VALUE}}'
        ]
    ]);

    $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ( empty( $s['services'] ) ) return;
        ?>
        <div class="rk-services-grid">
            <?php foreach ( $s['services'] as $item ) : ?>
                <div class="rk-service-item">
                    <div class="rk-icon-box">
                        <?php
                        if ( $item['icon_type'] === 'icon' && ! empty( $item['icon']['value'] ) ) {
                            \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
                        } elseif ( ! empty( $item['image']['url'] ) ) {
                            echo '<img src="' . esc_url( $item['image']['url'] ) . '" alt="">';
                        }
                        ?>
                    </div>
                    <div class="rk-service-content">
                        <h3 class="rk-service-title"><?php echo esc_html( $item['title'] ); ?></h3>
                        <div class="rk-service-text"><?php echo wp_kses_post( $item['description'] ); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}

$widgets_manager->register( new RK_Services_Grid_Widget() );

});
