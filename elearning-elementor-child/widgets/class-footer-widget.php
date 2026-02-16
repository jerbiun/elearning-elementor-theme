<?php
/**
 * eLearning Footer Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Footer_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'elearning_footer';
    }
    
    public function get_title() {
        return __('eLearning Footer', 'elearning-elementor-child');
    }
    
    public function get_icon() {
        return 'eicon-footer';
    }
    
    public function get_categories() {
        return ['elearning-widgets'];
    }
    
    protected function _register_controls() {
        
        // About Column
        $this->start_controls_section(
            'about_section',
            [
                'label' => __('About Column', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'logo',
            [
                'label'   => __('Logo', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
            ]
        );
        
        $this->add_control(
            'about_text',
            [
                'label'   => __('About Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Empowering learners worldwide with quality education. Join thousands of students achieving their goals through our expert-led courses.', 'elearning-elementor-child'),
                'rows'    => 3,
            ]
        );
        
        $this->add_control(
            'copyright_text',
            [
                'label'   => __('Copyright Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('© 2024 eLearning. All rights reserved.', 'elearning-elementor-child'),
            ]
        );
        
        $this->end_controls_section();
        
        // Quick Links Column
        $this->start_controls_section(
            'links_section',
            [
                'label' => __('Quick Links', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'links_title',
            [
                'label'   => __('Links Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Quick Links', 'elearning-elementor-child'),
            ]
        );
        
        $links_repeater = new \Elementor\Repeater();
        
        $links_repeater->add_control(
            'link_text',
            [
                'label'   => __('Link Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('About Us', 'elearning-elementor-child'),
            ]
        );
        
        $links_repeater->add_control(
            'link_url',
            [
                'label'       => __('Link URL', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'quick_links',
            [
                'label'       => __('Quick Links', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $links_repeater->get_controls(),
                'default'     => [
                    ['link_text' => __('About Us', 'elearning-elementor-child')],
                    ['link_text' => __('Courses', 'elearning-elementor-child')],
                    ['link_text' => __('Instructors', 'elearning-elementor-child')],
                    ['link_text' => __('Pricing', 'elearning-elementor-child')],
                    ['link_text' => __('Contact', 'elearning-elementor-child')],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );
        
        $this->end_controls_section();
        
        // Support Column
        $this->start_controls_section(
            'support_section',
            [
                'label' => __('Support Links', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'support_title',
            [
                'label'   => __('Support Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Support', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'support_links',
            [
                'label'       => __('Support Links', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $links_repeater->get_controls(),
                'default'     => [
                    ['link_text' => __('Help Center', 'elearning-elementor-child')],
                    ['link_text' => __('FAQs', 'elearning-elementor-child')],
                    ['link_text' => __('Privacy Policy', 'elearning-elementor-child')],
                    ['link_text' => __('Terms of Service', 'elearning-elementor-child')],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );
        
        $this->end_controls_section();
        
        // Contact Column
        $this->start_controls_section(
            'contact_section',
            [
                'label' => __('Contact Info', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'contact_title',
            [
                'label'   => __('Contact Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Contact Us', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'address',
            [
                'label'   => __('Address', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('123 Learning Street, Education City, 12345', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'phone',
            [
                'label'   => __('Phone', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('+1 (555) 123-4567', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'email',
            [
                'label'   => __('Email', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('info@elearning.com', 'elearning-elementor-child'),
            ]
        );
        
        $this->end_controls_section();
        
        // Social Links
        $this->start_controls_section(
            'social_section',
            [
                'label' => __('Social Links', 'elearning-elementor-child'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $social_repeater = new \Elementor\Repeater();
        
        $social_repeater->add_control(
            'social_icon',
            [
                'label'   => __('Icon', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => ['value' => 'fab fa-facebook-f', 'library' => 'brands'],
            ]
        );
        
        $social_repeater->add_control(
            'social_url',
            [
                'label'       => __('URL', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://social-media.com', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'social_links',
            [
                'label'       => __('Social Links', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $social_repeater->get_controls(),
                'default'     => [
                    ['social_icon' => ['value' => 'fab fa-facebook-f', 'library' => 'brands']],
                    ['social_icon' => ['value' => 'fab fa-twitter', 'library' => 'brands']],
                    ['social_icon' => ['value' => 'fab fa-instagram', 'library' => 'brands']],
                    ['social_icon' => ['value' => 'fab fa-linkedin-in', 'library' => 'brands']],
                ],
                'title_field' => '<# if (social_icon.value) { #>{{{ social_icon.value }}}<# } #>',
            ]
        );
        
        $this->end_controls_section();
        
        // Style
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
                'default'   => '#1A1A2E',
                'selectors' => [
                    '{{WRAPPER}} .elearning-footer' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'text_color',
            [
                'label'     => __('Text Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#B2BEC3',
                'selectors' => [
                    '{{WRAPPER}} .elearning-footer, {{WRAPPER}} .footer-widget p, {{WRAPPER}} .footer-widget ul li a' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'heading_color',
            [
                'label'     => __('Heading Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .footer-widget h5' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <footer class="elearning-footer">
            <div class="container">
                <div class="footer-grid">
                    <!-- About Column -->
                    <div class="footer-widget">
                        <?php if (!empty($settings['logo']['url'])) : ?>
                            <img src="<?php echo esc_url($settings['logo']['url']); ?>" alt="Logo" style="max-width: 150px; margin-bottom: 20px;">
                        <?php endif; ?>
                        <p><?php echo esc_html($settings['about_text']); ?></p>
                        
                        <?php if (!empty($settings['social_links'])) : ?>
                            <div class="footer-social">
                                <?php foreach ($settings['social_links'] as $social) : ?>
                                    <a href="<?php echo esc_url($social['social_url']['url'] ?: '#'); ?>" target="<?php echo $social['social_url']['is_external'] ? '_blank' : ''; ?>">
                                        <?php \Elementor\Icons_Manager::render_icon($social['social_icon'], ['aria-hidden' => 'true']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Quick Links Column -->
                    <div class="footer-widget">
                        <h5><?php echo esc_html($settings['links_title']); ?></h5>
                        <ul>
                            <?php foreach ($settings['quick_links'] as $link) : ?>
                                <li>
                                    <a href="<?php echo esc_url($link['link_url']['url'] ?: '#'); ?>"><?php echo esc_html($link['link_text']); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Support Column -->
                    <div class="footer-widget">
                        <h5><?php echo esc_html($settings['support_title']); ?></h5>
                        <ul>
                            <?php foreach ($settings['support_links'] as $link) : ?>
                                <li>
                                    <a href="<?php echo esc_url($link['link_url']['url'] ?: '#'); ?>"><?php echo esc_html($link['link_text']); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Contact Column -->
                    <div class="footer-widget">
                        <h5><?php echo esc_html($settings['contact_title']); ?></h5>
                        <p><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i> <?php echo esc_html($settings['address']); ?></p>
                        <p><i class="fas fa-phone" style="margin-right: 10px;"></i> <?php echo esc_html($settings['phone']); ?></p>
                        <p><i class="fas fa-envelope" style="margin-right: 10px;"></i> <?php echo esc_html($settings['email']); ?></p>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <p><?php echo esc_html($settings['copyright_text']); ?></p>
                </div>
            </div>
        </footer>
        <?php
    }
}
