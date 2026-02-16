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
