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
        $featured_args = $args;
        $featured_args['tax_query'][] = ['taxonomy' => 'product_visibility', 'field' => 'slug', 'terms' => 'featured'];
        $featured = get_posts($featured_args);
        if (count($featured) === 3) { return $featured; }
        $args['post__not_in'] = wp_list_pluck($featured, 'ID');
        $args['posts_per_page'] -= count($featured);
        return array_merge($featured, get_posts($args));
    }
    return get_posts($args);
}

function mica_tour_frame($slot, $photo_url = '') {
    $labels = [
        'ground' => mica_text('Der erste Farbauftrag', 'The first layer of colour'),
        'layers' => mica_text('Die nächste Schicht', 'The next layer'),
        'finished' => mica_text('Das fertige Werk', 'The finished piece'),
        'table' => mica_text('Drei Teilnehmerinnen arbeiten am selben Tisch', 'Three participants working at the same table'),
        'result_1' => mica_text('Ein Lächeln am Arbeitstisch', 'A smile at the worktable'),
        'result_2' => mica_text('Papier, Farbe und Werkzeuge für die Collage', 'Paper, paint and tools for collage'),
        'result_3' => mica_text('Ein Blumenbild aus dem Workshop', 'A floral piece from the workshop'),
        'door' => mica_text('Die Ateliertür', 'The studio door'),
    ];
    ?>
    <figure class="mica-frame mica-frame-<?php echo esc_attr($slot); ?>">
        <?php if ($photo_url) : ?>
        <img src="<?php echo esc_url($photo_url); ?>" alt="<?php echo esc_attr($labels[$slot]); ?>" loading="lazy" decoding="async">
        <?php else : ?>
        <div class="mica-proof" aria-hidden="true"><span><?php echo esc_html(mica_text('Bildplatz', 'Photo placeholder')); ?></span></div>
        <?php endif; ?>
        <figcaption><?php echo esc_html($labels[$slot]); ?></figcaption>
    </figure>
    <?php
}

add_action('customize_register', static function ($manager) {
    $manager->add_section('mica_studio', ['title' => 'MicInterArt Atelier']);
    $manager->add_setting('mica_arrival_note', ['sanitize_callback' => 'sanitize_text_field']);
    $manager->add_control('mica_arrival_note', ['label' => 'Hinweis zum Eingang', 'section' => 'mica_studio', 'type' => 'text']);
    $manager->add_setting('mica_studio_image', ['sanitize_callback' => 'absint']);
    $manager->add_control(new WP_Customize_Media_Control($manager, 'mica_studio_image', ['label' => 'Atelierfoto', 'section' => 'mica_studio', 'mime_type' => 'image']));
});