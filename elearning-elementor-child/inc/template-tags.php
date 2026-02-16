<?php
/**
 * eLearning Elementor Child Theme - Template Tags
 * 
 * @package eLearning_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display course price
 * 
 * @param int $post_id Course post ID
 */
function elearning_course_price($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $price_data = elearning_get_course_price($post_id);
    
    echo '<div class="elearning-price">';
    
    if ($price_data['is_sale']) {
        echo '<span class="original">$' . esc_html($price_data['regular']) . '</span>';
        echo '<span class="current">$' . esc_html($price_data['sale']) . '</span>';
    } elseif ($price_data['current']) {
        echo '<span class="current">$' . esc_html($price_data['current']) . '</span>';
    } else {
        echo '<span class="current free">' . __('Free', 'elearning-elementor-child') . '</span>';
    }
    
    echo '</div>';
}

/**
 * Display course rating
 * 
 * @param int $post_id Course post ID
 */
function elearning_course_rating($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $rating = get_post_meta($post_id, '_course_rating', true);
    
    if (!$rating) {
        return;
    }
    
    echo '<div class="course-rating">';
    echo elearning_get_rating_stars($rating);
    echo '<span class="rating-value">' . esc_html(number_format($rating, 1)) . '</span>';
    echo '</div>';
}

/**
 * Display course meta information
 * 
 * @param int $post_id Course post ID
 */
function elearning_course_meta($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $students = get_post_meta($post_id, '_course_students', true);
    $lessons = get_post_meta($post_id, '_course_lessons', true);
    $duration = get_post_meta($post_id, '_course_duration', true);
    
    echo '<div class="course-meta">';
    
    if ($students) {
        echo '<span><i class="fas fa-users"></i> ' . esc_html(elearning_format_number($students)) . ' ' . __('students', 'elearning-elementor-child') . '</span>';
    }
    
    if ($lessons) {
        echo '<span><i class="fas fa-book"></i> ' . esc_html($lessons) . ' ' . __('lessons', 'elearning-elementor-child') . '</span>';
    }
    
    if ($duration) {
        echo '<span><i class="fas fa-clock"></i> ' . esc_html($duration) . '</span>';
    }
    
    echo '</div>';
}

/**
 * Display course categories
 * 
 * @param int    $post_id Course post ID
 * @param string $separator Separator between categories
 */
function elearning_course_categories($post_id = null, $separator = ', ') {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $categories = elearning_get_course_categories($post_id);
    
    if (empty($categories)) {
        return;
    }
    
    $links = [];
    
    foreach ($categories as $category) {
        $links[] = '<a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . '</a>';
    }
    
    echo '<span class="course-categories">' . implode($separator, $links) . '</span>';
}

/**
 * Display course instructor
 * 
 * @param int $post_id Course post ID
 */
function elearning_course_instructor($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $instructor = elearning_get_course_instructor($post_id);
    
    echo '<div class="course-instructor">';
    echo '<img src="' . esc_url($instructor['avatar']) . '" alt="' . esc_attr($instructor['name']) . '" class="instructor-avatar">';
    echo '<span class="instructor-name">' . esc_html($instructor['name']) . '</span>';
    echo '</div>';
}

/**
 * Display breadcrumb
 */
function elearning_breadcrumb() {
    $breadcrumb = elearning_get_breadcrumb();
    
    if (count($breadcrumb) <= 1) {
        return;
    }
    
    echo '<nav class="elearning-breadcrumb">';
    echo '<ol itemscope itemtype="https://schema.org/BreadcrumbList">';
    
    foreach ($breadcrumb as $index => $item) {
        $position = $index + 1;
        
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        
        if (!empty($item['url'])) {
            echo '<a href="' . esc_url($item['url']) . '" itemprop="item">';
            echo '<span itemprop="name">' . esc_html($item['label']) . '</span>';
            echo '</a>';
        } else {
            echo '<span itemprop="name">' . esc_html($item['label']) . '</span>';
        }
        
        echo '<meta itemprop="position" content="' . esc_attr($position) . '">';
        echo '</li>';
        
        if ($index < count($breadcrumb) - 1) {
            echo '<li class="separator">/</li>';
        }
    }
    
    echo '</ol>';
    echo '</nav>';
}

/**
 * Display pagination
 * 
 * @param WP_Query $query Query object
 */
function elearning_pagination($query = null) {
    if (!$query) {
        global $wp_query;
        $query = $wp_query;
    }
    
    if ($query->max_num_pages <= 1) {
        return;
    }
    
    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
    $max = intval($query->max_num_pages);
    
    if ($paged >= 1) {
        $links[] = $paged;
    }
    
    if ($paged >= 3) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
    
    if (($paged + 2) <= $max) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
    
    echo '<nav class="elearning-pagination">';
    echo '<ul>';
    
    if (get_previous_posts_link()) {
        printf('<li class="prev">%s</li>', get_previous_posts_link(__('Previous', 'elearning-elementor-child')));
    }
    
    if (!in_array(1, $links)) {
        $class = 1 == $paged ? ' class="active"' : '';
        printf('<li%s><a href="%s">%s</a></li>', $class, esc_url(get_pagenum_link(1)), '1');
        
        if (!in_array(2, $links)) {
            echo '<li class="dots">...</li>';
        }
    }
    
    sort($links);
    
    foreach ((array) $links as $link) {
        $class = $paged == $link ? ' class="active"' : '';
        printf('<li%s><a href="%s">%s</a></li>', $class, esc_url(get_pagenum_link($link)), $link);
    }
    
    if (!in_array($max, $links)) {
        if (!in_array($max - 1, $links)) {
            echo '<li class="dots">...</li>';
        }
        
        $class = $paged == $max ? ' class="active"' : '';
        printf('<li%s><a href="%s">%s</a></li>', $class, esc_url(get_pagenum_link($max)), $max);
    }
    
    if (get_next_posts_link('', $max)) {
        printf('<li class="next">%s</li>', get_next_posts_link(__('Next', 'elearning-elementor-child'), $max));
    }
    
    echo '</ul>';
    echo '</nav>';
}

/**
 * Display social share buttons
 * 
 * @param string $title Page title
 * @param string $url   Page URL
 */
function elearning_social_share($title = '', $url = '') {
    if (!$title) {
        $title = get_the_title();
    }
    
    if (!$url) {
        $url = get_permalink();
    }
    
    $encoded_title = urlencode($title);
    $encoded_url = urlencode($url);
    
    $networks = [
        'facebook'  => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url,
        'twitter'   => 'https://twitter.com/intent/tweet?text=' . $encoded_title . '&url=' . $encoded_url,
        'linkedin'  => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $encoded_url . '&title=' . $encoded_title,
        'pinterest' => 'https://pinterest.com/pin/create/button/?url=' . $encoded_url . '&description=' . $encoded_title,
    ];
    
    echo '<div class="elearning-social-share">';
    echo '<span class="share-label">' . __('Share:', 'elearning-elementor-child') . '</span>';
    
    foreach ($networks as $network => $link) {
        echo '<a href="' . esc_url($link) . '" target="_blank" rel="noopener" class="share-' . esc_attr($network) . '">';
        echo '<i class="fab fa-' . esc_attr($network) . '"></i>';
        echo '</a>';
    }
    
    echo '</div>';
}
