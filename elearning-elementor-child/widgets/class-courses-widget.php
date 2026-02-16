<?php
/**
 * eLearning Courses Widget
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

class Elearning_Courses_Widget extends \Elementor\Widget_Base {
    
    /**
     * Get widget name
     */
    public function get_name() {
        return 'elearning_courses';
    }
    
    /**
     * Get widget title
     */
    public function get_title() {
        return __('eLearning Courses', 'elearning-elementor-child');
    }
    
    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-posts-ticker';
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
                'default'     => __('Featured Courses', 'elearning-elementor-child'),
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'section_subtitle',
            [
                'label'   => __('Section Subtitle', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Explore our most popular courses', 'elearning-elementor-child'),
            ]
        );
        
        $this->add_control(
            'source',
            [
                'label'   => __('Source', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'cpt',
                'options' => [
                    'cpt'    => __('From Courses (CPT)', 'elearning-elementor-child'),
                    'custom' => __('Custom Courses', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // Query Section
        $this->start_controls_section(
            'query_section',
            [
                'label'     => __('Query', 'elearning-elementor-child'),
                'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'source' => 'cpt',
                ],
            ]
        );
        
        $this->add_control(
            'number_of_courses',
            [
                'label'   => __('Number of Courses', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );
        
        $this->add_control(
            'orderby',
            [
                'label'   => __('Order By', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date'  => __('Date', 'elearning-elementor-child'),
                    'title' => __('Title', 'elearning-elementor-child'),
                    'rand'  => __('Random', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->add_control(
            'order',
            [
                'label'   => __('Order', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC'  => __('Ascending', 'elearning-elementor-child'),
                    'DESC' => __('Descending', 'elearning-elementor-child'),
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // Custom Courses Repeater
        $this->start_controls_section(
            'custom_courses_section',
            [
                'label'     => __('Custom Courses', 'elearning-elementor-child'),
                'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'source' => 'custom',
                ],
            ]
        );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'course_title',
            [
                'label'   => __('Title', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Course Title', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'course_image',
            [
                'label'   => __('Image', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
            ]
        );
        
        $repeater->add_control(
            'course_category',
            [
                'label'   => __('Category', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('Web Development', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'course_price',
            [
                'label'   => __('Price', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '$49.99',
            ]
        );
        
        $repeater->add_control(
            'course_sale_price',
            [
                'label'   => __('Sale Price', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
            ]
        );
        
        $repeater->add_control(
            'course_rating',
            [
                'label'   => __('Rating (0-5)', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 4.5,
                'min'     => 0,
                'max'     => 5,
                'step'    => 0.1,
            ]
        );
        
        $repeater->add_control(
            'course_students',
            [
                'label'   => __('Number of Students', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 1200,
            ]
        );
        
        $repeater->add_control(
            'course_lessons',
            [
                'label'   => __('Number of Lessons', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 24,
            ]
        );
        
        $repeater->add_control(
            'instructor_name',
            [
                'label'   => __('Instructor Name', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __('John Doe', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'instructor_image',
            [
                'label'   => __('Instructor Image', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
            ]
        );
        
        $repeater->add_control(
            'course_link',
            [
                'label'       => __('Link', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elearning-elementor-child'),
            ]
        );
        
        $repeater->add_control(
            'course_badge',
            [
                'label'   => __('Badge Text', 'elearning-elementor-child'),
                'type'    => \Elementor\Controls_Manager::TEXT,
            ]
        );
        
        $this->add_control(
            'courses',
            [
                'label'       => __('Courses', 'elearning-elementor-child'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'course_title'    => __('Complete Web Development Bootcamp', 'elearning-elementor-child'),
                        'course_category' => __('Web Development', 'elearning-elementor-child'),
                        'course_price'    => '$49.99',
                        'course_rating'   => 4.8,
                        'course_students' => 2500,
                    ],
                    [
                        'course_title'    => __('Data Science Fundamentals', 'elearning-elementor-child'),
                        'course_category' => __('Data Science', 'elearning-elementor-child'),
                        'course_price'    => '$79.99',
                        'course_rating'   => 4.6,
                        'course_students' => 1800,
                    ],
                    [
                        'course_title'    => __('UI/UX Design Masterclass', 'elearning-elementor-child'),
                        'course_category' => __('Design', 'elearning-elementor-child'),
                        'course_price'    => '$59.99',
                        'course_rating'   => 4.7,
                        'course_students' => 2100,
                    ],
                ],
                'title_field' => '{{{ course_title }}}',
                'condition'   => [
                    'source' => 'custom',
                ],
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
                'default' => '3',
                'options' => [
                    '2' => __('2 Columns', 'elearning-elementor-child'),
                    '3' => __('3 Columns', 'elearning-elementor-child'),
                    '4' => __('4 Columns', 'elearning-elementor-child'),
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
                    '{{WRAPPER}} .course-card' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'label'    => __('Card Shadow', 'elearning-elementor-child'),
                'selector' => '{{WRAPPER}} .course-card',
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
        <section class="elearning-courses">
            <div class="container">
                <h2 class="section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                <p class="section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                
                <div class="courses-grid" style="grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr);">
                    <?php 
                    if ($settings['source'] === 'cpt') :
                        $args = [
                            'post_type'      => 'courses',
                            'posts_per_page' => $settings['number_of_courses'],
                            'orderby'        => $settings['orderby'],
                            'order'          => $settings['order'],
                        ];
                        
                        $query = new WP_Query($args);
                        
                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                                $post_id = get_the_ID();
                                $price = get_post_meta($post_id, '_course_price', true);
                                $sale_price = get_post_meta($post_id, '_course_sale_price', true);
                                $rating = get_post_meta($post_id, '_course_rating', true);
                                $students = get_post_meta($post_id, '_course_students', true);
                                $lessons = get_post_meta($post_id, '_course_lessons', true);
                                $duration = get_post_meta($post_id, '_course_duration', true);
                                $terms = get_the_terms($post_id, 'course_category');
                    ?>
                        <article class="course-card">
                            <div class="course-thumbnail">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php endif; ?>
                                <?php if ($sale_price) : ?>
                                    <span class="course-badge"><?php _e('Sale', 'elearning-elementor-child'); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="course-content">
                                <?php if ($terms && !is_wp_error($terms)) : ?>
                                    <span class="course-category"><?php echo esc_html($terms[0]->name); ?></span>
                                <?php endif; ?>
                                <h3 class="course-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="course-meta">
                                    <?php if ($rating) : ?>
                                        <span class="course-rating">
                                            <span class="stars">★</span>
                                            <span class="rating-value"><?php echo esc_html($rating); ?></span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($students) : ?>
                                        <span><i class="fas fa-users"></i> <?php echo esc_html($students); ?></span>
                                    <?php endif; ?>
                                    <?php if ($lessons) : ?>
                                        <span><i class="fas fa-book"></i> <?php echo esc_html($lessons); ?> <?php _e('Lessons', 'elearning-elementor-child'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="course-footer">
                                    <div class="course-instructor">
                                        <?php echo get_avatar(get_the_author_meta('ID'), 32); ?>
                                        <span class="course-instructor-name"><?php the_author(); ?></span>
                                    </div>
                                    <div class="course-price">
                                        <?php if ($sale_price) : ?>
                                            <del><?php echo esc_html('$' . $price); ?></del>
                                        <?php endif; ?>
                                        <?php echo esc_html($sale_price ? '$' . $sale_price : ($price ? '$' . $price : __('Free', 'elearning-elementor-child'))); ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                    elseif ($settings['source'] === 'custom' && !empty($settings['courses'])) :
                        foreach ($settings['courses'] as $course) :
                    ?>
                        <article class="course-card">
                            <div class="course-thumbnail">
                                <?php if (!empty($course['course_image']['url'])) : ?>
                                    <img src="<?php echo esc_url($course['course_image']['url']); ?>" alt="<?php echo esc_attr($course['course_title']); ?>">
                                <?php endif; ?>
                                <?php if (!empty($course['course_badge'])) : ?>
                                    <span class="course-badge"><?php echo esc_html($course['course_badge']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="course-content">
                                <span class="course-category"><?php echo esc_html($course['course_category']); ?></span>
                                <h3 class="course-title">
                                    <a href="<?php echo esc_url($course['course_link']['url'] ?: '#'); ?>"><?php echo esc_html($course['course_title']); ?></a>
                                </h3>
                                <div class="course-meta">
                                    <span class="course-rating">
                                        <span class="stars">★</span>
                                        <span class="rating-value"><?php echo esc_html($course['course_rating']); ?></span>
                                    </span>
                                    <span><i class="fas fa-users"></i> <?php echo esc_html($course['course_students']); ?></span>
                                    <span><i class="fas fa-book"></i> <?php echo esc_html($course['course_lessons']); ?></span>
                                </div>
                                <div class="course-footer">
                                    <div class="course-instructor">
                                        <?php if (!empty($course['instructor_image']['url'])) : ?>
                                            <img src="<?php echo esc_url($course['instructor_image']['url']); ?>" alt="<?php echo esc_attr($course['instructor_name']); ?>">
                                        <?php endif; ?>
                                        <span class="course-instructor-name"><?php echo esc_html($course['instructor_name']); ?></span>
                                    </div>
                                    <div class="course-price">
                                        <?php if (!empty($course['course_sale_price'])) : ?>
                                            <del><?php echo esc_html($course['course_price']); ?></del>
                                        <?php endif; ?>
                                        <?php echo esc_html($course['course_sale_price'] ?: $course['course_price']); ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}
