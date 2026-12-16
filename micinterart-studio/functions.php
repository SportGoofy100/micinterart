<?php
defined('ABSPATH') || exit;

// The staging package includes the existing commerce hooks and product templates.
if (is_readable(__DIR__ . '/commerce.php')) {
    require_once __DIR__ . '/commerce.php';
}

add_action('after_setup_theme', static function () {
    foreach (['title-tag', 'post-thumbnails', 'custom-logo', 'woocommerce', 'responsive-embeds'] as $support) {
        add_theme_support($support);
    }
    register_nav_menus(['menu_1' => 'Navigation', 'footer' => 'Footer']);
});

add_filter('body_class', static function ($classes) {
    if (!is_front_page()) {
        $classes[] = 'mica-interior';
    }
    return $classes;
});

add_action('wp_enqueue_scripts', static function () {
    wp_enqueue_style('mica-studio', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
}, 50);

function mica_text($de, $en) {
    return function_exists('micinterart_t') ? micinterart_t($de, $en) : $de;
}

function mica_bio() {
    $page = get_page_by_path('wer-ich-bin');
    if ($page && function_exists('pll_get_post')) {
        $page = get_post(pll_get_post($page->ID) ?: $page->ID);
    }
    return $page && $page->post_status === 'publish' && !$page->post_password ? $page : null;
}

function mica_products($type) {
    if (!function_exists('wc_get_product_visibility_term_ids') || !taxonomy_exists('product_type')) {
        return [];
    }
    $args = ['post_type' => 'product', 'post_status' => 'publish', 'has_password' => false,
        'suppress_filters' => false, 'posts_per_page' => 3, 'tax_query' => [
            ['taxonomy' => 'product_type', 'field' => 'slug', 'terms' => $type],
            ['taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id', 'terms' => wc_get_product_visibility_term_ids()['exclude-from-catalog'], 'operator' => 'NOT IN'],
        ]];
    if ($type === 'workshop') {
        $args += ['meta_key' => '_workshop_datum', 'meta_value' => current_datetime()->format('Y-m-d'), 'meta_compare' => '>=', 'meta_type' => 'DATE', 'orderby' => ['meta_value' => 'ASC', 'ID' => 'ASC']];
    } else {
        $args['meta_query'] = [['key' => '_thumbnail_id', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC']];
    }
    return get_posts($args);
}

add_action('customize_register', static function ($manager) {
    $manager->add_section('mica_studio', ['title' => 'MicInterArt Atelier']);
    $manager->add_setting('mica_studio_image', ['sanitize_callback' => 'absint']);
    $manager->add_control(new WP_Customize_Media_Control($manager, 'mica_studio_image', ['label' => 'Atelierfoto', 'section' => 'mica_studio', 'mime_type' => 'image']));
});