<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RX_Features_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'rx_features_grid';
    }

    public function get_title() {
        return __('RX – Features Grid','rx');
    }

    public function get_icon() {
        return 'eicon-featured-image';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {

        /* ===== CONTENT ===== */
        $this->start_controls_section('content_section', [
            'label' => __('Features','rx')
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('icon_type', [
            'label' => 'Icon Type',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'icon',
            'options' => [
                'icon' => 'Icon',
                'svg'  => 'SVG',
                'image'=> 'Image'
            ]
        ]);

        $repeater->add_control('icon', [
            'type' => \Elementor\Controls_Manager::ICONS,
            'condition' => ['icon_type' => 'icon']
        ]);

        $repeater->add_control('svg', [
            'label' => 'SVG Code',
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'condition' => ['icon_type' => 'svg']
        ]);

        $repeater->add_control('image', [
            'type' => \Elementor\Controls_Manager::MEDIA,
            'condition' => ['icon_type' => 'image']
        ]);

        $repeater->add_control('title', [
            'label' => 'Title',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Feature Title'
        ]);

        $repeater->add_control('description', [
            'label' => 'Description',
            'type' => \Elementor\Controls_Manager::TEXTAREA
        ]);

        $this->add_control('features', [
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [],
            'title_field' => '{{{ title }}}'
        ]);

        $this->end_controls_section();

        /* ===== STYLE ===== */
        $this->start_controls_section('style_section', [
            'label' => __('Style','rx'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE
        ]);

        $this->add_control('border_color', [
            'label' => 'Border Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .rx-item.mid' => 'border-left-color: {{VALUE}}; border-right-color: {{VALUE}};',
                '{{WRAPPER}} .rx-divider' => 'background: {{VALUE}};'
            ]
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="rx-features-wrap">
            <?php foreach ( $settings['features'] as $i => $item ): ?>
                <div class="rx-item <?php echo ($i % 3 === 1) ? 'mid' : ''; ?>">
                    <div class="rx-icon">
                        <?php
                        if ($item['icon_type'] === 'icon') {
                            \Elementor\Icons_Manager::render_icon($item['icon']);
                        } elseif ($item['icon_type'] === 'svg') {
                            echo $item['svg'];
                        } else {
                            echo '<img src="'.$item['image']['url'].'" alt="">';
                        }
                        ?>
                    </div>
                    <div>
                        <h4><?php echo esc_html($item['title']); ?></h4>
                        <p><?php echo esc_html($item['description']); ?></p>
                    </div>
                </div>
                <?php if ($i === 2): ?>
                    <div class="rx-divider"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
