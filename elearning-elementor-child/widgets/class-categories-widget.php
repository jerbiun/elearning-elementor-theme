<?php
/**
 * eLearning Categories Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Categories_Widget extends \Elementor\Widget_Base {
    
    /**
     * Get widget name
     */
    public function get_name() {
        return 'elearning_categories';
    }
    
    /**
     * Get widget title
     */
    public function get_title() {
        return __('eLearning Categories', 'elearning-elementor-child');
    }
    
    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-posts-grid';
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
            'section_title',
            [
                'label'       => __('Section Title', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __('Browse Categories', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'section_subtitle',
            [
                'label'       => __('Section Subtitle', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __('Explore our wide range of course categories', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'source',
            [
                'label'   => __('Source', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'custom',
                'options' => [
                    'custom'   => __('Custom Categories', 'elearning-elementor-child'),
                    'taxonomy' => __('From Course Categories', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // Categories Repeater Section
        $this->start_controls_section(
            'categories_section',
            [
                'label'     => __('Categories', 'elearning-elementor-child'),
                'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'source' => 'custom',
                ],
            ]
        );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'category_title',
            [
                'label'   => __('Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Category Name', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'category_icon',
            [
                'label'   => __('Icon', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-graduation-cap',
                    'library' => 'solid',
                ],
            ]
        );
        
        $repeater->add_control(
            'category_count',
            [
                'label'   => __('Course Count', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 0,
            ]
        );
        
        $repeater->add_control(
            'category_link',
            [
                'label'       => __('Link', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'category_color',
            [
                'label'   => __('Icon Background Color', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::COLOR,
                'default' => '#4A90E2',
            ]
        );
        
        $this->add_control(
            'categories',
            [
                'label'       => __('Categories', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'category_title' => __('Web Development', 'elearning-elementor-child'),
                        'category_count' => 45,
                        'category_color' => '#4A90E2',
                    ],
                    [
                        'category_title' => __('Data Science', 'elearning-elementor-child'),
                        'category_count' => 32,
                        'category_color' => '#FF6B6B',
                    ],
                    [
                        'category_title' => __('UI/UX Design', 'elearning-elementor-child'),
                        'category_count' => 28,
                        'category_color' => '#48DBFB',
                    ],
                    [
                        'category_title' => __('Digital Marketing', 'elearning-elementor-child'),
                        'category_count' => 19,
                        'category_color' => '#1DD1A1',
                    ],
                ],
                'title_field' => '{{{ category_title }}}',
                'condition'   => [
                    'source' => 'custom',
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // Taxonomy Settings
        $this->start_controls_section(
            'taxonomy_section',
            [
                'label'     => __('Taxonomy Settings', 'elearning-elementor-child'),
                'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'source' => 'taxonomy',
                ],
            ]
        );
        
        $this->add_control(
            'number_of_categories',
            [
                'label'   => __('Number of Categories', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );
        
        $this->add_control(
            'show_count',
            [
                'label'        => __('Show Course Count', 'elearning-elementor-child'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Show', 'elearning-elementor-child'),
                'label_off'    => __('Hide', 'elearning-elementor-child'),
                'return_value' => 'yes',
                'default'      => 'yes',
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
            'columns',
            [
                'label'   => __('Columns', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => __('2 Columns', 'elearning-elementor-child'),
                    '3' => __('3 Columns', 'elearning-elementor-child'),
                    '4' => __('4 Columns', 'elearning-elementor-child'),
                    '5' => __('5 Columns', 'elearning-elementor-child'),
                    '6' => __('6 Columns', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->add_control(
            'card_bg_color',
            [
                'label'     => __('Card Background', 'elearning-elementor-child'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .category-card' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'label'    => __('Card Shadow', 'elearning-elementor-child'),
                'selector' => '{{WRAPPER}} .category-card',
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
        <section class="elearning-categories">
            <div class="container">
                <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                <p class="section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                
                <div class="categories-grid" style="grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr);">
                    <?php 
                    if ($settings['source'] === 'custom' && !empty($settings['categories'])) :
                        foreach ($settings['categories'] as $category) :
                            $target = $category['category_link']['is_external'] ? ' target="_blank"' : '';
                            $nofollow = $category['category_link']['nofollow'] ? ' rel="nofollow"' : '';
                    ?>
                        <a href="<?php echo esc_url($category['category_link']['url'] ?: '#'); ?>" class="category-card"<?php echo $target . $nofollow; ?>>
                            <div class="category-icon" style="background: <?php echo esc_attr($category['category_color']); ?>20; color: <?php echo esc_attr($category['category_color']); ?>;">
                                <?php \Elementor\Icons_Manager::render_icon($category['category_icon'], ['aria-hidden' => 'true']); ?>
                            </div>
                            <h3 class="category-title"><?php echo esc_html($category['category_title']); ?></h3>
                            <span class="category-count"><?php echo esc_html($category['category_count']); ?> <?php _e('Courses', 'elearning-elementor-child'); ?></span>
                        </a>
                    <?php 
                        endforeach;
                    elseif ($settings['source'] === 'taxonomy') :
                        $terms = get_terms([
                            'taxonomy'   => 'course_category',
                            'number'     => $settings['number_of_categories'],
                            'hide_empty' => false,
                        ]);
                        
                        if (!is_wp_error($terms) && !empty($terms)) :
                            foreach ($terms as $term) :
                    ?>
                        <a href="<?php echo esc_url(get_term_link($term)); ?>" class="category-card">
                            <div class="category-icon">
                                <i class="fas fa-folder"></i>
                            </div>
                            <h3 class="category-title"><?php echo esc_html($term->name); ?></h3>
                            <?php if ($settings['show_count'] === 'yes') : ?>
                                <span class="category-count"><?php echo esc_html($term->count); ?> <?php _e('Courses', 'elearning-elementor-child'); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php
                            endforeach;
                        endif;
                    endif;
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}
