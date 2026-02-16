<?php
/**
 * eLearning Elementor Child Theme Functions
 * 
 * @package eLearning_Elementor_Child
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme Constants
define('ELEARNING_CHILD_VERSION', '1.0.0');
define('ELEARNING_CHILD_DIR', get_stylesheet_directory());
define('ELEARNING_CHILD_URL', get_stylesheet_directory_uri());

/**
 * Theme Setup
 */
function elearning_child_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);
    add_theme_support('customize-selective-refresh-widgets');
    
    // Load text domain
    load_child_theme_textdomain('elearning-elementor-child', ELEARNING_CHILD_DIR . '/languages');
}
add_action('after_setup_theme', 'elearning_child_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function elearning_child_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'elearning-google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap',
        [],
        null
    );
    
    // Parent theme style
    wp_enqueue_style(
        'hello-elementor-theme-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme('hello-elementor')->get('Version')
    );
    
    // Child theme style
    wp_enqueue_style(
        'elearning-child-style',
        ELEARNING_CHILD_URL . '/style.css',
        ['hello-elementor-theme-style', 'elearning-google-fonts'],
        ELEARNING_CHILD_VERSION
    );
    
    // Bootstrap CSS
    wp_enqueue_style(
        'elearning-bootstrap',
        ELEARNING_CHILD_URL . '/assets/css/bootstrap.min.css',
        [],
        '5.3.0'
    );
    
    // Custom CSS
    wp_enqueue_style(
        'elearning-custom',
        ELEARNING_CHILD_URL . '/assets/css/custom.css',
        ['elearning-child-style'],
        ELEARNING_CHILD_VERSION
    );
    
    // Bootstrap JS
    wp_enqueue_script(
        'elearning-bootstrap',
        ELEARNING_CHILD_URL . '/assets/js/bootstrap.bundle.min.js',
        ['jquery'],
        '5.3.0',
        true
    );
    
    // Main JS
    wp_enqueue_script(
        'elearning-main',
        ELEARNING_CHILD_URL . '/assets/js/main.js',
        ['jquery', 'elearning-bootstrap'],
        ELEARNING_CHILD_VERSION,
        true
    );
    
    // Localize script
    wp_localize_script('elearning-main', 'elearningData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('elearning_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'elearning_child_scripts');

/**
 * Register Elementor Widget Category
 */
function elearning_register_widget_category($elements_manager) {
    $elements_manager->add_category(
        'elearning-widgets',
        [
            'title' => __('eLearning Widgets', 'elearning-elementor-child'),
            'icon'  => 'fa fa-graduation-cap',
        ]
    );
}
add_action('elementor/elements/categories_registered', 'elearning_register_widget_category');

/**
 * Register Custom Elementor Widgets
 */
function elearning_register_elementor_widgets($widgets_manager) {
    // Include widget files
    $widget_files = [
        'class-hero-widget.php',
        'class-categories-widget.php',
        'class-courses-widget.php',
        'class-testimonials-widget.php',
        'class-stats-widget.php',
        'class-features-widget.php',
        'class-newsletter-widget.php',
        'class-footer-widget.php',
    ];
    
    foreach ($widget_files as $file) {
        $file_path = ELEARNING_CHILD_DIR . '/widgets/' . $file;
        if (file_exists($file_path)) {
            require_once $file_path;
        }
    }
    
    // Register widgets
    $widgets = [
        'Elearning_Hero_Widget',
        'Elearning_Categories_Widget',
        'Elearning_Courses_Widget',
        'Elearning_Testimonials_Widget',
        'Elearning_Stats_Widget',
        'Elearning_Features_Widget',
        'Elearning_Newsletter_Widget',
        'Elearning_Footer_Widget',
    ];
    
    foreach ($widgets as $widget_class) {
        if (class_exists($widget_class)) {
            $widgets_manager->register(new $widget_class());
        }
    }
}
add_action('elementor/widgets/register', 'elearning_register_elementor_widgets');

/**
 * Register Custom Post Types
 */
function elearning_register_custom_post_types() {
    // Courses Post Type
    register_post_type('courses', [
        'labels' => [
            'name'               => __('Courses', 'elearning-elementor-child'),
            'singular_name'      => __('Course', 'elearning-elementor-child'),
            'add_new'            => __('Add New Course', 'elearning-elementor-child'),
            'add_new_item'       => __('Add New Course', 'elearning-elementor-child'),
            'edit_item'          => __('Edit Course', 'elearning-elementor-child'),
            'new_item'           => __('New Course', 'elearning-elementor-child'),
            'view_item'          => __('View Course', 'elearning-elementor-child'),
            'search_items'       => __('Search Courses', 'elearning-elementor-child'),
            'not_found'          => __('No courses found', 'elearning-elementor-child'),
            'not_found_in_trash' => __('No courses found in trash', 'elearning-elementor-child'),
        ],
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-welcome-learn-more',
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'rewrite'       => ['slug' => 'courses'],
        'show_in_rest'  => true,
    ]);
    
    // Instructors Post Type
    register_post_type('instructors', [
        'labels' => [
            'name'               => __('Instructors', 'elearning-elementor-child'),
            'singular_name'      => __('Instructor', 'elearning-elementor-child'),
            'add_new'            => __('Add New Instructor', 'elearning-elementor-child'),
            'add_new_item'       => __('Add New Instructor', 'elearning-elementor-child'),
            'edit_item'          => __('Edit Instructor', 'elearning-elementor-child'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-groups',
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'elearning_register_custom_post_types');

/**
 * Register Custom Taxonomies
 */
function elearning_register_taxonomies() {
    // Course Category Taxonomy
    register_taxonomy('course_category', 'courses', [
        'labels' => [
            'name'          => __('Course Categories', 'elearning-elementor-child'),
            'singular_name' => __('Course Category', 'elearning-elementor-child'),
        ],
        'hierarchical'  => true,
        'public'        => true,
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'course-category'],
    ]);
    
    // Course Level Taxonomy
    register_taxonomy('course_level', 'courses', [
        'labels' => [
            'name'          => __('Course Levels', 'elearning-elementor-child'),
            'singular_name' => __('Course Level', 'elearning-elementor-child'),
        ],
        'hierarchical'  => true,
        'public'        => true,
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'elearning_register_taxonomies');

/**
 * Add Custom Meta Boxes
 */
function elearning_add_meta_boxes() {
    add_meta_box(
        'elearning_course_details',
        __('Course Details', 'elearning-elementor-child'),
        'elearning_course_details_callback',
        'courses',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'elearning_add_meta_boxes');

/**
 * Course Details Meta Box Callback
 */
function elearning_course_details_callback($post) {
    wp_nonce_field('elearning_course_details', 'elearning_course_details_nonce');
    
    $price = get_post_meta($post->ID, '_course_price', true);
    $sale_price = get_post_meta($post->ID, '_course_sale_price', true);
    $duration = get_post_meta($post->ID, '_course_duration', true);
    $students = get_post_meta($post->ID, '_course_students', true);
    $rating = get_post_meta($post->ID, '_course_rating', true);
    $lessons = get_post_meta($post->ID, '_course_lessons', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="course_price"><?php _e('Price ($)', 'elearning-elementor-child'); ?></label></th>
            <td><input type="number" id="course_price" name="course_price" value="<?php echo esc_attr($price); ?>" step="0.01" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="course_sale_price"><?php _e('Sale Price ($)', 'elearning-elementor-child'); ?></label></th>
            <td><input type="number" id="course_sale_price" name="course_sale_price" value="<?php echo esc_attr($sale_price); ?>" step="0.01" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="course_duration"><?php _e('Duration', 'elearning-elementor-child'); ?></label></th>
            <td><input type="text" id="course_duration" name="course_duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g., 10 hours"></td>
        </tr>
        <tr>
            <th><label for="course_lessons"><?php _e('Number of Lessons', 'elearning-elementor-child'); ?></label></th>
            <td><input type="number" id="course_lessons" name="course_lessons" value="<?php echo esc_attr($lessons); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="course_students"><?php _e('Number of Students', 'elearning-elementor-child'); ?></label></th>
            <td><input type="number" id="course_students" name="course_students" value="<?php echo esc_attr($students); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="course_rating"><?php _e('Rating (0-5)', 'elearning-elementor-child'); ?></label></th>
            <td><input type="number" id="course_rating" name="course_rating" value="<?php echo esc_attr($rating); ?>" step="0.1" min="0" max="5" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

/**
 * Save Course Details Meta Box
 */
function elearning_save_course_details($post_id) {
    if (!isset($_POST['elearning_course_details_nonce'])) {
        return;
    }
    
    if (!wp_verify_nonce($_POST['elearning_course_details_nonce'], 'elearning_course_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = ['course_price', 'course_sale_price', 'course_duration', 'course_students', 'course_rating', 'course_lessons'];
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_courses', 'elearning_save_course_details');

/**
 * Helper function to get course meta
 */
function elearning_get_course_meta($post_id, $key) {
    return get_post_meta($post_id, '_' . $key, true);
}

/**
 * Include Additional Files
 */
$inc_files = [
    'helper-functions.php',
    'template-tags.php',
];

foreach ($inc_files as $file) {
    $file_path = ELEARNING_CHILD_DIR . '/inc/' . $file;
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

// ============================================================================
// THEME ACTIVATION - CREATE HOME PAGE WITH WIDGETS
// ============================================================================

/**
 * Run on theme activation - Create home page with Elementor widgets
 */
function elearning_theme_activation() {
    // Check if we already created the home page
    $home_page = get_page_by_path('home');
    
    if (!$home_page) {
        // Create the home page with Elementor content
        $home_page_id = elearning_create_home_page();
        
        if ($home_page_id) {
            // Set as front page
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home_page_id);
            
            // Create sample courses
            elearning_create_sample_courses();
            
            // Set a flag that we've done the setup
            update_option('elearning_theme_activated', true);
        }
    }
}
add_action('after_switch_theme', 'elearning_theme_activation');

/**
 * Create the home page with Elementor widgets
 */
function elearning_create_home_page() {
    // Generate unique IDs for elements
    $ids = [
        'section1' => elearning_generate_elementor_id(),
        'section2' => elearning_generate_elementor_id(),
        'section3' => elearning_generate_elementor_id(),
        'section4' => elearning_generate_elementor_id(),
        'section5' => elearning_generate_elementor_id(),
        'section6' => elearning_generate_elementor_id(),
        'section7' => elearning_generate_elementor_id(),
    ];
    
    // Build Elementor content
    $elementor_content = [
        [
            'id' => $ids['section1'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'full_width',
                'content_width' => ['unit' => 'px', 'size' => ''],
                'height' => 'min-height',
                'custom_height' => ['unit' => 'px', 'size' => 600],
                'structure' => '10',
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_hero',
                            'settings' => [
                                'title' => 'Best Online Courses for Your Learning',
                                'subtitle' => 'Learn from the best instructors around the world. Start your learning journey today with our comprehensive courses.',
                                'show_search' => 'yes',
                                'search_placeholder' => 'Search for courses...',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section2'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 1200],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_categories',
                            'settings' => [
                                'section_title' => 'Browse Categories',
                                'section_subtitle' => 'Explore our wide range of course categories',
                                'columns' => '4',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section3'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 1200],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_courses',
                            'settings' => [
                                'section_title' => 'Featured Courses',
                                'section_subtitle' => 'Explore our most popular courses',
                                'source' => 'custom',
                                'columns' => '3',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section4'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 1200],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_features',
                            'settings' => [
                                'section_title' => 'Why Choose Us',
                                'section_subtitle' => 'We provide the best learning experience',
                                'columns' => '2',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section5'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 1200],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_stats',
                            'settings' => [],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section6'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 1200],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_testimonials',
                            'settings' => [
                                'section_title' => 'What Our Students Say',
                                'section_subtitle' => 'Read testimonials from our satisfied students',
                                'columns' => '3',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => $ids['section7'],
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'content_width' => ['unit' => 'px', 'size' => 600],
                'structure' => '10',
                'padding' => [
                    'unit' => 'px',
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
            ],
            'elements' => [
                [
                    'id' => elearning_generate_elementor_id(),
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => elearning_generate_elementor_id(),
                            'elType' => 'widget',
                            'widgetType' => 'elearning_newsletter',
                            'settings' => [
                                'section_title' => 'Subscribe to Our Newsletter',
                                'section_subtitle' => 'Get the latest updates on new courses and special offers directly in your inbox.',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];
    
    // Create the page
    $page_data = [
        'post_title'    => 'Home',
        'post_name'     => 'home',
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'post_content'  => '',
    ];
    
    $page_id = wp_insert_post($page_data);
    
    if (!is_wp_error($page_id)) {
        // Save Elementor data
        update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        update_post_meta($page_id, '_elementor_template_type', 'wp-page');
        update_post_meta($page_id, '_elementor_version', '3.0.0');
        update_post_meta($page_id, '_elementor_data', wp_json_encode($elementor_content));
        
        // Set page template
        update_post_meta($page_id, '_wp_page_template', 'elementor_canvas');
        
        return $page_id;
    }
    
    return false;
}

/**
 * Generate unique Elementor ID
 */
function elearning_generate_elementor_id() {
    return substr(md5(uniqid(rand(), true)), 0, 8);
}

/**
 * Create sample courses for demo
 */
function elearning_create_sample_courses() {
    $courses = [
        [
            'title' => 'Complete Web Development Bootcamp',
            'content' => 'Learn HTML, CSS, JavaScript, Node, React, MongoDB and more in this comprehensive course.',
            'price' => '49.99',
            'sale_price' => '29.99',
            'rating' => '4.8',
            'students' => '2500',
            'lessons' => '45',
            'duration' => '32 hours',
            'category' => 'Web Development',
        ],
        [
            'title' => 'Data Science & Machine Learning with Python',
            'content' => 'Master data analysis, visualization, and machine learning algorithms.',
            'price' => '79.99',
            'sale_price' => '',
            'rating' => '4.7',
            'students' => '1800',
            'lessons' => '60',
            'duration' => '45 hours',
            'category' => 'Data Science',
        ],
        [
            'title' => 'UI/UX Design Masterclass',
            'content' => 'Learn to design beautiful user interfaces and create amazing user experiences.',
            'price' => '59.99',
            'sale_price' => '39.99',
            'rating' => '4.9',
            'students' => '2100',
            'lessons' => '38',
            'duration' => '28 hours',
            'category' => 'Design',
        ],
        [
            'title' => 'Digital Marketing Complete Guide',
            'content' => 'Master SEO, social media marketing, email marketing, and paid advertising.',
            'price' => '39.99',
            'sale_price' => '',
            'rating' => '4.6',
            'students' => '3200',
            'lessons' => '52',
            'duration' => '35 hours',
            'category' => 'Marketing',
        ],
        [
            'title' => 'iOS App Development with Swift',
            'content' => 'Build iOS apps from scratch using Swift and SwiftUI.',
            'price' => '69.99',
            'sale_price' => '49.99',
            'rating' => '4.7',
            'students' => '1500',
            'lessons' => '42',
            'duration' => '38 hours',
            'category' => 'Mobile Development',
        ],
        [
            'title' => 'Python for Beginners',
            'content' => 'Start your programming journey with Python - the most popular programming language.',
            'price' => '29.99',
            'sale_price' => '',
            'rating' => '4.8',
            'students' => '4500',
            'lessons' => '35',
            'duration' => '20 hours',
            'category' => 'Programming',
        ],
    ];
    
    // Create categories first
    $categories = ['Web Development', 'Data Science', 'Design', 'Marketing', 'Mobile Development', 'Programming'];
    
    foreach ($categories as $cat_name) {
        if (!term_exists($cat_name, 'course_category')) {
            wp_insert_term($cat_name, 'course_category');
        }
    }
    
    // Create courses
    foreach ($courses as $course) {
        $existing = get_page_by_title($course['title'], OBJECT, 'courses');
        
        if (!$existing) {
            $post_id = wp_insert_post([
                'post_title'   => $course['title'],
                'post_content' => $course['content'],
                'post_status'  => 'publish',
                'post_type'    => 'courses',
            ]);
            
            if (!is_wp_error($post_id)) {
                // Add meta fields
                update_post_meta($post_id, '_course_price', $course['price']);
                update_post_meta($post_id, '_course_sale_price', $course['sale_price']);
                update_post_meta($post_id, '_course_rating', $course['rating']);
                update_post_meta($post_id, '_course_students', $course['students']);
                update_post_meta($post_id, '_course_lessons', $course['lessons']);
                update_post_meta($post_id, '_course_duration', $course['duration']);
                
                // Assign category
                $term = get_term_by('name', $course['category'], 'course_category');
                if ($term) {
                    wp_set_post_terms($post_id, [$term->term_id], 'course_category');
                }
            }
        }
    }
}

/**
 * Admin notice for theme activation
 */
function elearning_activation_notice() {
    if (get_option('elearning_theme_activated')) {
        ?>
        <div class="notice notice-success is-dismissible">
            <p>
                <strong><?php _e('eLearning Theme Activated!', 'elearning-elementor-child'); ?></strong><br>
                <?php _e('A home page has been created with all widgets pre-configured. Edit it with Elementor to customize.', 'elearning-elementor-child'); ?>
                <a href="<?php echo admin_url('post.php?post=' . get_option('page_on_front') . '&action=elementor'); ?>" class="button button-primary" style="margin-left: 10px;">
                    <?php _e('Edit Home Page', 'elearning-elementor-child'); ?>
                </a>
            </p>
        </div>
        <?php
        delete_option('elearning_theme_activated');
    }
}
add_action('admin_notices', 'elearning_activation_notice');
