<?php
/**
 * eLearning Features Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Features_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'elearning_features';
    }
    
    public function get_title() {
        return __('eLearning Features', 'elearning-elementor-child');
    }
    
    public function get_icon() {
        return 'eicon-features';
    }
    
    public function get_categories() {
        return ['elearning-widgets'];
    }
    
    protected function _register_controls() {
        
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'section_title',
            [
                'label'       => __('Section Title', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __('Why Choose Us', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'section_subtitle',
            [
                'label'   => __('Section Subtitle', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('We provide the best learning experience', 'elearning-elementor-child'),
            ]
        );
        
        $this->end_controls_section();
        
        $this->start_controls_section(
            'features_section',
            [
                'label' => __('Features', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'feature_title',
            [
                'label'   => __('Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Expert Instructors', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'feature_description',
            [
                'label'   => __('Description', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Learn from industry professionals with years of experience in their fields.', 'elearning-elementor-child'),
                'rows'    => 2,
            ]
        );
        
        $repeater->add_control(
            'feature_icon',
            [
                'label'   => __('Icon', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-award',
                    'library' => 'solid',
                ],
            ]
        );
        
        $repeater->add_control(
            'icon_color',
            [
                'label'   => __('Icon Color', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::COLOR,
                'default' => '#4A90E2',
            ]
        );
        
        $this->add_control(
            'features',
            [
                'label'       => __('Features', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'feature_title'       => __('Expert Instructors', 'elearning-elementor-child'),
                        'feature_description' => __('Learn from industry professionals with years of experience.', 'elearning-elementor-child'),
                        'feature_icon'        => ['value' => 'fas fa-award', 'library' => 'solid'],
                    ],
                    [
                        'feature_title'       => __('Flexible Learning', 'elearning-elementor-child'),
                        'feature_description' => __('Study at your own pace with lifetime access to all courses.', 'elearning-elementor-child'),
                        'feature_icon'        => ['value' => 'fas fa-clock', 'library' => 'solid'],
                    ],
                    [
                        'feature_title'       => __('Certification', 'elearning-elementor-child'),
                        'feature_description' => __('Receive recognized certificates upon course completion.', 'elearning-elementor-child'),
                        'feature_icon'        => ['value' => 'fas fa-certificate', 'library' => 'solid'],
                    ],
                    [
                        'feature_title'       => __('24/7 Support', 'elearning-elementor-child'),
                        'feature_description' => __('Get help whenever you need it from our support team.', 'elearning-elementor-child'),
                        'feature_icon'        => ['value' => 'fas fa-headset', 'library' => 'solid'],
                    ],
                ],
                'title_field' => '{{{ feature_title }}}',
            ]
        );
        
        $this->end_controls_section();
        
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'columns',
            [
                'label'   => __('Columns', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '2',
                'options' => [
                    '1' => __('1 Column', 'elearning-elementor-child'),
                    '2' => __('2 Columns', 'elearning-elementor-child'),
                    '3' => __('3 Columns', 'elearning-elementor-child'),
                    '4' => __('4 Columns', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->add_control(
            'icon_bg_color',
            [
                'label'     => __('Icon Background Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#E8F4FD',
                'selectors' => [
                    '{{WRAPPER}} .feature-icon' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="elearning-features">
            <div class="container">
                <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                <p class="section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                
                <div class="features-grid" style="grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr);">
                    <?php foreach ($settings['features'] as $feature) : ?>
                        <div class="feature-item">
                            <div class="feature-icon" style="background-color: <?php echo esc_attr($feature['icon_color']); ?>20; color: <?php echo esc_attr($feature['icon_color']); ?>;">
                                <?php \Elementor\Icons_Manager::render_icon($feature['feature_icon'], ['aria-hidden' => 'true']); ?>
                            </div>
                            <div class="feature-content">
                                <h4><?php echo esc_html($feature['feature_title']); ?></h4>
                                <p><?php echo esc_html($feature['feature_description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
