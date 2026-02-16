<?php
/**
 * eLearning Elementor Child Theme - Helper Functions
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get course price with sale price logic
 * 
 * @param int $post_id Course post ID
 * @return array Price data
 */
function elearning_get_course_price($post_id) {
    $price = get_post_meta($post_id, '_course_price', true);
    $sale_price = get_post_meta($post_id, '_course_sale_price', true);
    
    return [
        'regular' => $price,
        'sale'    => $sale_price,
        'current' => $sale_price ?: $price,
        'is_sale' => !empty($sale_price) && $sale_price < $price,
    ];
}

/**
 * Get course rating HTML
 * 
 * @param float $rating Rating value (0-5)
 * @return string HTML stars
 */
function elearning_get_rating_stars($rating) {
    $full_stars = floor($rating);
    $half_star = ($rating - $full_stars) >= 0.5;
    $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
    
    $html = '<span class="rating-stars">';
    
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '★';
    }
    
    if ($half_star) {
        $html .= '★';
    }
    
    for ($i = 0; $i < $empty_stars; $i++) {
        $html .= '<span class="empty">★</span>';
    }
    
    $html .= '</span>';
    
    return $html;
}

/**
 * Format large numbers (e.g., 1200 -> 1.2K)
 * 
 * @param int $number Number to format
 * @return string Formatted number
 */
function elearning_format_number($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return $number;
}

/**
 * Get course categories
 * 
 * @param int $post_id Course post ID
 * @return array Categories
 */
function elearning_get_course_categories($post_id) {
    $terms = get_the_terms($post_id, 'course_category');
    
    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }
    
    return $terms;
}

/**
 * Get course instructor data
 * 
 * @param int $post_id Course post ID
 * @return array Instructor data
 */
function elearning_get_course_instructor($post_id) {
    $author_id = get_post_field('post_author', $post_id);
    
    return [
        'id'     => $author_id,
        'name'   => get_the_author_meta('display_name', $author_id),
        'avatar' => get_avatar_url($author_id, ['size' => 96]),
        'bio'    => get_the_author_meta('description', $author_id),
    ];
}

/**
 * Calculate course duration
 * 
 * @param int $post_id Course post ID
 * @return string Duration string
 */
function elearning_get_course_duration($post_id) {
    $duration = get_post_meta($post_id, '_course_duration', true);
    
    if (empty($duration)) {
        return '';
    }
    
    return $duration;
}

/**
 * Get popular courses
 * 
 * @param int $limit Number of courses to return
 * @return WP_Query Query object
 */
function elearning_get_popular_courses($limit = 6) {
    return new WP_Query([
        'post_type'      => 'courses',
        'posts_per_page' => $limit,
        'meta_key'       => '_course_students',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    ]);
}

/**
 * Get featured courses
 * 
 * @param int $limit Number of courses to return
 * @return WP_Query Query object
 */
function elearning_get_featured_courses($limit = 6) {
    return new WP_Query([
        'post_type'      => 'courses',
        'posts_per_page' => $limit,
        'meta_key'       => '_course_featured',
        'meta_value'     => 'yes',
    ]);
}

/**
 * Get recent courses
 * 
 * @param int $limit Number of courses to return
 * @return WP_Query Query object
 */
function elearning_get_recent_courses($limit = 6) {
    return new WP_Query([
        'post_type'      => 'courses',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
}

/**
 * Get courses by category
 * 
 * @param string $category_slug Category slug
 * @param int    $limit        Number of courses to return
 * @return WP_Query Query object
 */
function elearning_get_courses_by_category($category_slug, $limit = 6) {
    return new WP_Query([
        'post_type'      => 'courses',
        'posts_per_page' => $limit,
        'tax_query'      => [
            [
                'taxonomy' => 'course_category',
                'field'    => 'slug',
                'terms'    => $category_slug,
            ],
        ],
    ]);
}

/**
 * Get all course categories with count
 * 
 * @return array Categories with course count
 */
function elearning_get_categories_with_count() {
    $terms = get_terms([
        'taxonomy'   => 'course_category',
        'hide_empty' => true,
    ]);
    
    if (is_wp_error($terms)) {
        return [];
    }
    
    return $terms;
}

/**
 * AJAX handler for newsletter subscription
 */
function elearning_newsletter_subscribe() {
    check_ajax_referer('elearning_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error([
            'message' => __('Please enter a valid email address.', 'elearning-elementor-child'),
        ]);
    }
    
    // Here you can integrate with your email marketing service
    // For example: Mailchimp, ConvertKit, etc.
    
    // For now, just save to a custom table or options
    $subscribers = get_option('elearning_newsletter_subscribers', []);
    
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('elearning_newsletter_subscribers', $subscribers);
    }
    
    wp_send_json_success([
        'message' => __('Thank you for subscribing!', 'elearning-elementor-child'),
    ]);
}
add_action('wp_ajax_elearning_newsletter_subscribe', 'elearning_newsletter_subscribe');
add_action('wp_ajax_nopriv_elearning_newsletter_subscribe', 'elearning_newsletter_subscribe');

/**
 * Get breadcrumb for course pages
 * 
 * @return array Breadcrumb items
 */
function elearning_get_breadcrumb() {
    $breadcrumb = [
        ['label' => __('Home', 'elearning-elementor-child'), 'url' => home_url('/')],
    ];
    
    if (is_post_type_archive('courses')) {
        $breadcrumb[] = ['label' => __('Courses', 'elearning-elementor-child'), 'url' => ''];
    } elseif (is_singular('courses')) {
        $breadcrumb[] = ['label' => __('Courses', 'elearning-elementor-child'), 'url' => get_post_type_archive_link('courses')];
        $breadcrumb[] = ['label' => get_the_title(), 'url' => ''];
    } elseif (is_tax('course_category')) {
        $breadcrumb[] = ['label' => __('Courses', 'elearning-elementor-child'), 'url' => get_post_type_archive_link('courses')];
        $breadcrumb[] = ['label' => single_term_title('', false), 'url' => ''];
    }
    
    return $breadcrumb;
}

/**
 * Sanitize hex color
 * 
 * @param string $color Hex color
 * @return string Sanitized color
 */
function elearning_sanitize_hex_color($color) {
    if ('' === $color) {
        return '';
    }
    
    // 3 or 6 hex digits, or the empty string.
    if (preg_match('|^#([A-Fa-f0-9]{3}){1,2}$|', $color)) {
        return $color;
    }
    
    return '';
}

/**
 * Convert hex color to rgba
 * 
 * @param string $hex   Hex color
 * @param float  $alpha Alpha value (0-1)
 * @return string RGBA color
 */
function elearning_hex_to_rgba($hex, $alpha = 1) {
    $hex = ltrim($hex, '#');
    
    if (strlen($hex) === 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    
    return "rgba($r, $g, $b, $alpha)";
}
