<?php
/**
 * Plugin Name: RX Features Elementor Widget
 * Description: Editable repeater-based features grid widget with icon, SVG or image support.
 * Version: 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ================= ENQUEUE CSS ================= */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'rx-features-widget',
        plugins_url( 'assets/css/rx-features.css', __FILE__ ),
        [],
        '1.1.0'
    );
});

/* ================= REGISTER WIDGET ================= */
add_action( 'elementor/widgets/register', function ( $widgets_manager ) {

class RX_Features_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'rx_features_grid';
    }

    public function get_title() {
        return __( 'RX – Features Grid', 'rx' );
    }

    public function get_icon() {
        return 'eicon-featured-image';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {

        /* ================= CONTENT ================= */
        $this->start_controls_section(
            'rx_content_section',
            [ 'label' => __( 'Features', 'rx' ) ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'icon_type',
            [
                'label' => 'Icon Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'icon'  => 'Icon',
                    'svg'   => 'SVG',
                    'image' => 'Image'
                ]
            ]
        );

        $repeater->add_control(
            'icon',
            [
                'type' => \Elementor\Controls_Manager::ICONS,
                'condition' => [ 'icon_type' => 'icon' ]
            ]
        );

        $repeater->add_control(
            'svg',
            [
                'label' => 'SVG Code',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'condition' => [ 'icon_type' => 'svg' ]
            ]
        );

        $repeater->add_control(
            'image',
            [
                'type' => \Elementor\Controls_Manager::MEDIA,
                'condition' => [ 'icon_type' => 'image' ]
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => 'Title',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Feature Title'
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => 'Description',
                'type' => \Elementor\Controls_Manager::TEXTAREA
            ]
        );

        $this->add_control(
            'features',
            [
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ title }}}'
            ]
        );

        $this->end_controls_section();

        /* ================= STYLE ================= */
        $this->start_controls_section(
            'rx_style_section',
            [
                'label' => __( 'Style', 'rx' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE
            ]
        );

        /* Divider Color */
        $this->add_control(
            'divider_color',
            [
                'label' => 'Divider Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f2c94c',
                'selectors' => [
                    '{{WRAPPER}} .rx-item.mid' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .rx-divider'  => 'background-color: {{VALUE}}'
                ]
            ]
        );

        /* Icon Color (Font & SVG) */
        $this->add_control(
            'icon_color',
            [
                'label' => 'Icon Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rx-icon' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .rx-icon svg' => 'fill: {{VALUE}}'
                ]
            ]
        );

        /* Icon Size */
        $this->add_responsive_control(
            'icon_size',
            [
                'label' => 'Icon Size',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 14, 'max' => 80 ]
                ],
                'selectors' => [
                    '{{WRAPPER}} .rx-icon' => 'font-size: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}} .rx-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}'
                ]
            ]
        );

        /* IMAGE WIDTH (NEW) */
        $this->add_responsive_control(
            'image_width',
            [
                'label' => 'Image Width',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => 20, 'max' => 200 ],
                    '%'  => [ 'min' => 10, 'max' => 100 ]
                ],
                'selectors' => [
                    '{{WRAPPER}} .rx-icon img' => 'width: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        /* Typography */
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => 'Title Typography',
                'selector' => '{{WRAPPER}} .rx-item h4'
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => 'Title Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rx-item h4' => 'color: {{VALUE}}'
                ]
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => 'Description Typography',
                'selector' => '{{WRAPPER}} .rx-item p'
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => 'Description Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rx-item p' => 'color: {{VALUE}}'
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        if ( empty( $settings['features'] ) ) return;
        ?>

        <div class="rx-features-wrap">
            <?php foreach ( $settings['features'] as $index => $item ) : ?>
                <div class="rx-item <?php echo ( $index % 3 === 1 ) ? 'mid' : ''; ?>">
                    <div class="rx-icon">
                        <?php
                        if ( $item['icon_type'] === 'icon' && ! empty( $item['icon']['value'] ) ) {
                            \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
                        } elseif ( $item['icon_type'] === 'svg' && ! empty( $item['svg'] ) ) {
                            echo $item['svg'];
                        } elseif ( $item['icon_type'] === 'image' && ! empty( $item['image']['url'] ) ) {
                            echo '<img src="' . esc_url( $item['image']['url'] ) . '" alt="">';
                        }
                        ?>
                    </div>
                    <div class="rx-content">
                        <h4><?php echo esc_html( $item['title'] ); ?></h4>
                        <p><?php echo esc_html( $item['description'] ); ?></p>
                    </div>
                </div>

                <?php if ( $index === 2 ) : ?>
                    <div class="rx-divider"></div>
                <?php endif; ?>

            <?php endforeach; ?>
        </div>

        <?php
    }
}

$widgets_manager->register( new RX_Features_Widget() );

});
