<?php
/**
 * eLearning Hero Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Hero_Widget extends \Elementor\Widget_Base {
    
    /**
     * Get widget name
     */
    public function get_name() {
        return 'elearning_hero';
    }
    
    /**
     * Get widget title
     */
    public function get_title() {
        return __('eLearning Hero Section', 'elearning-elementor-child');
    }
    
    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-banner';
    }
    
    /**
     * Get widget categories
     */
    public function get_categories() {
        return ['elearning-widgets'];
    }
    
    /**
     * Register widget controls
     */
    protected function _register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'title',
            [
                'label'       => __('Title', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __('Best Online Courses for Your Learning', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'subtitle',
            [
                'label'       => __('Subtitle', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => __('Learn from the best instructors around the world. Start your learning journey today with our comprehensive courses.', 'elearning-elementor-child'),
                'rows'        => 3,
            ]
        );
        
        $this->add_control(
            'background_image',
            [
                'label'   => __('Background Image', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        
        $this->add_control(
            'show_search',
            [
                'label'        => __('Show Search Form', 'elearning-elementor-child'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Show', 'elearning-elementor-child'),
                'label_off'    => __('Hide', 'elearning-elementor-child'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );
        
        $this->add_control(
            'search_placeholder',
            [
                'label'     => __('Search Placeholder', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __('Search for courses...', 'elearning-elementor-child'),
                'condition' => [
                    'show_search' => 'yes',
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // Buttons Section
        $this->start_controls_section(
            'buttons_section',
            [
                'label' => __('Buttons', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'button_text',
            [
                'label'   => __('Button Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Get Started', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'button_link',
            [
                'label'       => __('Button Link', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elearning-elementor-child'),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );
        
        $repeater->add_control(
            'button_style',
            [
                'label'   => __('Button Style', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'primary',
                'options' => [
                    'primary' => __('Primary (Solid)', 'elearning-elementor-child'),
                    'outline' => __('Outline', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->add_control(
            'buttons',
            [
                'label'       => __('Buttons', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'button_text'  => __('Get Started', 'elearning-elementor-child'),
                        'button_style' => 'primary',
                    ],
                    [
                        'button_text'  => __('View Courses', 'elearning-elementor-child'),
                        'button_style' => 'outline',
                    ],
                ],
                'title_field' => '{{{ button_text }}}',
            ]
        );
        
        $this->end_controls_section();
        
        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'overlay_color',
            [
                'label'     => __('Overlay Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(74, 144, 226, 0.85)',
                'selectors' => [
                    '{{WRAPPER}} .elearning-hero::before' => 'background: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'title_color',
            [
                'label'     => __('Title Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .hero-title' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'subtitle_color',
            [
                'label'     => __('Subtitle Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.9)',
                'selectors' => [
                    '{{WRAPPER}} .hero-description' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => __('Title Typography', 'elearning-elementor-child'),
                'selector' => '{{WRAPPER}} .hero-title',
            ]
        );
        
        $this->add_responsive_control(
            'min_height',
            [
                'label'      => __('Min Height', 'elearning-elementor-child'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range'      => [
                    'px' => [
                        'min' => 300,
                        'max' => 1000,
                    ],
                    'vh' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'default'    => [
                    'size' => 600,
                    'unit' => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .elearning-hero' => 'min-height: {{SIZE}}{{UNIT}}',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    /**
     * Render widget output
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="elearning-hero" style="background-image: url('<?php echo esc_url($settings['background_image']['url']); ?>');">
            <div class="container">
                <h1 class="hero-title"><?php echo esc_html($settings['title']); ?></h1>
                <p class="hero-description"><?php echo esc_html($settings['subtitle']); ?></p>
                
                <?php if ($settings['show_search'] === 'yes') : ?>
                <form class="hero-search-form" action="<?php echo esc_url(home_url('/')); ?>" method="get">
                    <input type="text" name="s" placeholder="<?php echo esc_attr($settings['search_placeholder']); ?>">
                    <button type="submit"><?php _e('Search', 'elearning-elementor-child'); ?></button>
                </form>
                <?php endif; ?>
                
                <?php if (!empty($settings['buttons'])) : ?>
                <div class="hero-buttons">
                    <?php foreach ($settings['buttons'] as $button) : 
                        $target = $button['button_link']['is_external'] ? ' target="_blank"' : '';
                        $nofollow = $button['button_link']['nofollow'] ? ' rel="nofollow"' : '';
                        $btn_class = $button['button_style'] === 'outline' ? 'hero-btn-outline' : 'hero-btn-primary';
                    ?>
                        <a href="<?php echo esc_url($button['button_link']['url']); ?>" class="hero-btn <?php echo esc_attr($btn_class); ?>"<?php echo $target . $nofollow; ?>>
                            <?php echo esc_html($button['button_text']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}
