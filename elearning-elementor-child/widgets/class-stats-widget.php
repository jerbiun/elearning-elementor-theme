<?php
/**
 * eLearning Statistics Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Stats_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'elearning_stats';
    }
    
    public function get_title() {
        return __('eLearning Statistics', 'elearning-elementor-child');
    }
    
    public function get_icon() {
        return 'eicon-counter';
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
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'stat_number',
            [
                'label'   => __('Number', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '5000',
            ]
        );
        
        $repeater->add_control(
            'stat_suffix',
            [
                'label'   => __('Suffix', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '+',
            ]
        );
        
        $repeater->add_control(
            'stat_label',
            [
                'label'   => __('Label', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Students', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'stat_icon',
            [
                'label'   => __('Icon', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-users',
                    'library' => 'solid',
                ],
            ]
        );
        
        $this->add_control(
            'stats',
            [
                'label'       => __('Statistics', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'stat_number' => '5000',
                        'stat_suffix' => '+',
                        'stat_label'  => __('Students', 'elearning-elementor-child'),
                        'stat_icon'   => ['value' => 'fas fa-users', 'library' => 'solid'],
                    ],
                    [
                        'stat_number' => '200',
                        'stat_suffix' => '+',
                        'stat_label'  => __('Courses', 'elearning-elementor-child'),
                        'stat_icon'   => ['value' => 'fas fa-book', 'library' => 'solid'],
                    ],
                    [
                        'stat_number' => '50',
                        'stat_suffix' => '+',
                        'stat_label'  => __('Instructors', 'elearning-elementor-child'),
                        'stat_icon'   => ['value' => 'fas fa-chalkboard-teacher', 'library' => 'solid'],
                    ],
                    [
                        'stat_number' => '98',
                        'stat_suffix' => '%',
                        'stat_label'  => __('Satisfaction', 'elearning-elementor-child'),
                        'stat_icon'   => ['value' => 'fas fa-smile', 'library' => 'solid'],
                    ],
                ],
                'title_field' => '{{{ stat_label }}}',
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
                'default'   => '#1A1A2E',
                'selectors' => [
                    '{{WRAPPER}} .elearning-stats' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'number_color',
            [
                'label'     => __('Number Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .stat-number' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'label_color',
            [
                'label'     => __('Label Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#B2BEC3',
                'selectors' => [
                    '{{WRAPPER}} .stat-label' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'icon_color',
            [
                'label'     => __('Icon Color', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#4A90E2',
                'selectors' => [
                    '{{WRAPPER}} .stat-icon' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'number_typography',
                'label'    => __('Number Typography', 'elearning-elementor-child'),
                'selector' => '{{WRAPPER}} .stat-number',
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="elearning-stats">
            <div class="container">
                <div class="stats-grid">
                    <?php foreach ($settings['stats'] as $stat) : ?>
                        <div class="stat-item">
                            <div class="stat-icon">
                                <?php \Elementor\Icons_Manager::render_icon($stat['stat_icon'], ['aria-hidden' => 'true']); ?>
                            </div>
                            <div class="stat-number" data-count="<?php echo esc_attr($stat['stat_number']); ?>">
                                <?php echo esc_html($stat['stat_number'] . $stat['stat_suffix']); ?>
                            </div>
                            <div class="stat-label"><?php echo esc_html($stat['stat_label']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        
        <script>
        jQuery(document).ready(function($) {
            // Animate counter on scroll
            var $stats = $('.stat-number');
            var animated = false;
            
            function animateStats() {
                if (animated) return;
                
                var windowTop = $(window).scrollTop();
                var windowHeight = $(window).height();
                var statsTop = $('.elearning-stats').offset().top;
                
                if (windowTop + windowHeight > statsTop + 100) {
                    animated = true;
                    $stats.each(function() {
                        var $this = $(this);
                        var count = parseInt($this.data('count'));
                        var suffix = $this.text().replace(/[0-9]/g, '');
                        var duration = 2000;
                        var start = 0;
                        var increment = count / (duration / 16);
                        
                        function updateCounter() {
                            start += increment;
                            if (start < count) {
                                $this.text(Math.floor(start) + suffix);
                                requestAnimationFrame(updateCounter);
                            } else {
                                $this.text(count + suffix);
                            }
                        }
                        
                        updateCounter();
                    });
                }
            }
            
            $(window).scroll(animateStats);
            animateStats();
        });
        </script>
        <?php
    }
}
