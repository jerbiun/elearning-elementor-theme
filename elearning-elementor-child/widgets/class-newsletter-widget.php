<?php
/**
 * eLearning Newsletter Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Newsletter_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'elearning_newsletter';
    }
    
    public function get_title() {
        return __('eLearning Newsletter', 'elearning-elementor-child');
    }
    
    public function get_icon() {
        return 'eicon-email';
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
                'default'     => __('Subscribe to Our Newsletter', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'section_subtitle',
            [
                'label'   => __('Section Subtitle', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Get the latest updates on new courses and special offers directly in your inbox.', 'elearning-elementor-child'),
                'rows'    => 2,
            ]
        );
        
        $this->add_control(
            'placeholder_text',
            [
                'label'   => __('Input Placeholder', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Enter your email address', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'button_text',
            [
                'label'   => __('Button Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Subscribe', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'form_action',
            [
                'label'       => __('Form Action URL', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'description' => __('Enter your email marketing service form action URL (e.g., Mailchimp)', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'success_message',
            [
                'label'   => __('Success Message', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Thank you for subscribing!', 'elearning-elementor-child'),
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
                'default'   => '#F1F3F4',
                'selectors' => [
                    '{{WRAPPER}} .elearning-newsletter' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'button_color',
            [
                'label'     => __('Button Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#4A90E2',
                'selectors' => [
                    '{{WRAPPER}} .newsletter-form button' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'button_hover_color',
            [
                'label'     => __('Button Hover Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#3A7BC8',
                'selectors' => [
                    '{{WRAPPER}} .newsletter-form button:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $form_action = !empty($settings['form_action']['url']) ? $settings['form_action']['url'] : '';
        ?>
        <section class="elearning-newsletter">
            <div class="container">
                <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                <p class="section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                
                <?php if ($form_action) : ?>
                    <form class="newsletter-form" action="<?php echo esc_url($form_action); ?>" method="post" target="_blank">
                <?php else : ?>
                    <form class="newsletter-form" id="elearning-newsletter-form">
                <?php endif; ?>
                    <input type="email" name="email" placeholder="<?php echo esc_attr($settings['placeholder_text']); ?>" required>
                    <button type="submit"><?php echo esc_html($settings['button_text']); ?></button>
                </form>
                
                <div id="newsletter-message" style="display: none; margin-top: 15px; padding: 10px; border-radius: 5px;"></div>
            </div>
        </section>
        
        <?php if (empty($form_action)) : ?>
        <script>
        jQuery(document).ready(function($) {
            $('#elearning-newsletter-form').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var $message = $('#newsletter-message');
                var email = $form.find('input[type="email"]').val();
                
                $.ajax({
                    url: elearningData.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'elearning_newsletter_subscribe',
                        email: email,
                        nonce: elearningData.nonce
                    },
                    success: function(response) {
                        $message.show().removeClass('error').addClass('success')
                            .text('<?php echo esc_js($settings['success_message']); ?>');
                        $form[0].reset();
                    },
                    error: function() {
                        $message.show().removeClass('success').addClass('error')
                            .text('Something went wrong. Please try again.');
                    }
                });
            });
        });
        </script>
        <?php endif; ?>
        <?php
    }
}
