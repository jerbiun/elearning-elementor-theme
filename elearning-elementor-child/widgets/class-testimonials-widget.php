<?php
/**
 * eLearning Testimonials Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Testimonials_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'elearning_testimonials';
    }
    
    public function get_title() {
        return __('eLearning Testimonials', 'elearning-elementor-child');
    }
    
    public function get_icon() {
        return 'eicon-testimonial-carousel';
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
                'default'     => __('What Our Students Say', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'section_subtitle',
            [
                'label'   => __('Section Subtitle', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Read testimonials from our satisfied students', 'elearning-elementor-child'),
            ]
        );
        
        $this->end_controls_section();
        
        $this->start_controls_section(
            'testimonials_section',
            [
                'label' => __('Testimonials', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'testimonial_content',
            [
                'label'   => __('Content', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('This platform has completely transformed my learning experience. The courses are well-structured and the instructors are top-notch.', 'elearning-elementor-child'),
                'rows'    => 4,
            ]
        );
        
        $repeater->add_control(
            'author_name',
            [
                'label'   => __('Author Name', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Sarah Johnson', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'author_role',
            [
                'label'   => __('Author Role', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Web Developer', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'author_image',
            [
                'label'   => __('Author Image', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
            ]
        );
        
        $repeater->add_control(
            'rating',
            [
                'label'   => __('Rating', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 5,
                'min'     => 1,
                'max'     => 5,
            ]
        );
        
        $this->add_control(
            'testimonials',
            [
                'label'       => __('Testimonials', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'testimonial_content' => __('This platform has completely transformed my learning experience. The courses are well-structured and the instructors are top-notch.', 'elearning-elementor-child'),
                        'author_name'         => __('Sarah Johnson', 'elearning-elementor-child'),
                        'author_role'         => __('Web Developer', 'elearning-elementor-child'),
                        'rating'              => 5,
                    ],
                    [
                        'testimonial_content' => __('I was able to switch careers thanks to the comprehensive courses offered here. The support team is amazing!', 'elearning-elementor-child'),
                        'author_name'         => __('Michael Chen', 'elearning-elementor-child'),
                        'author_role'         => __('Data Scientist', 'elearning-elementor-child'),
                        'rating'              => 5,
                    ],
                    [
                        'testimonial_content' => __('Best investment I\'ve made in my education. The quality of content is exceptional and the community is very supportive.', 'elearning-elementor-child'),
                        'author_name'         => __('Emily Davis', 'elearning-elementor-child'),
                        'author_role'         => __('UX Designer', 'elearning-elementor-child'),
                        'rating'              => 5,
                    ],
                ],
                'title_field' => '{{{ author_name }}}',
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
            'bg_color',
            [
                'label'     => __('Background Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#4A90E2',
                'selectors' => [
                    '{{WRAPPER}} .elearning-testimonials' => 'background: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'card_bg',
            [
                'label'     => __('Card Background', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .testimonial-item' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'columns',
            [
                'label'   => __('Columns', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => __('1 Column', 'elearning-elementor-child'),
                    '2' => __('2 Columns', 'elearning-elementor-child'),
                    '3' => __('3 Columns', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="elearning-testimonials">
            <div class="container">
                <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                <p class="section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                
                <div class="testimonials-grid" style="display: grid; grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr); gap: 30px; margin-top: 40px;">
                    <?php foreach ($settings['testimonials'] as $testimonial) : ?>
                        <div class="testimonial-item">
                            <?php if (!empty($testimonial['author_image']['url'])) : ?>
                                <img src="<?php echo esc_url($testimonial['author_image']['url']); ?>" alt="<?php echo esc_attr($testimonial['author_name']); ?>" class="testimonial-avatar">
                            <?php else : ?>
                                <div class="testimonial-avatar" style="background: #4A90E2; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold;">
                                    <?php echo esc_html(substr($testimonial['author_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="testimonial-rating" style="color: #FECA57; margin-bottom: 15px;">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <span<?php echo $i > $testimonial['rating'] ? ' style="opacity: 0.3;"' : ''; ?>>★</span>
                                <?php endfor; ?>
                            </div>
                            
                            <p class="testimonial-content">"<?php echo esc_html($testimonial['testimonial_content']); ?>"</p>
                            <h4 class="testimonial-author"><?php echo esc_html($testimonial['author_name']); ?></h4>
                            <span class="testimonial-role"><?php echo esc_html($testimonial['author_role']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
