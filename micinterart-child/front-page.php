<?php
/** MicInterArt: Atelierfolge auf der Startseite. */
defined('ABSPATH') || exit;

$story_product = static function ($type, $with_image = false) {
    if (!taxonomy_exists('product_type') || !function_exists('wc_get_product_visibility_term_ids')) {
        return 0;
    }
    $args = [
        'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1,
        'fields' => 'ids', 'suppress_filters' => false,
        'tax_query' => [
            ['taxonomy' => 'product_type', 'field' => 'slug', 'terms' => $type],
            ['taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id', 'terms' => wc_get_product_visibility_term_ids()['exclude-from-catalog'], 'operator' => 'NOT IN'],
        ],
        'has_password' => false,
    ];
    if ($with_image) {
        $args['meta_query'] = [['key' => '_thumbnail_id', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC']];
    }
    return (int) (get_posts($args)[0] ?? 0);
};
$art = $story_product('werk', true);
$workshop = $story_product('workshop');
$poem = post_type_exists('gedicht') ? (get_posts(['post_type' => 'gedicht', 'post_status' => 'publish', 'posts_per_page' => 1, 'has_password' => false, 'suppress_filters' => false])[0] ?? null) : null;
$image = $art ? get_post_thumbnail_id($art) : get_post_thumbnail_id($workshop ?: get_queried_object_id());
$hero = $image ? wp_get_attachment_image($image, 'full', false, ['class' => 'atelier-cover', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager']) : '';
$verse_source = $poem ? strip_shortcodes($poem->post_excerpt ?: $poem->post_content) : '';
$words = trim(wp_strip_all_tags(preg_replace('~<br\b[^>]*>|</(?:p|div|li)>~i', "\n", $verse_source)));
$translate = 'micinterart_t';
wp_enqueue_style('micinterart-atelierfolge', get_stylesheet_directory_uri() . '/assets/css/atelierfolge.css', [], '1.2');
get_header(); ?>
<div class="atelierfolge">
    <div class="atelier-opening"><header class="atelier-intro">
        <?php echo $hero; ?>
        <div class="atelier-inset"><span class="atelier-label"><?php bloginfo('name'); ?> / <?php echo esc_html($translate('Atelier Morsbach', 'Morsbach studio')); ?></span>
        <h1><?php echo $art ? esc_html(get_the_title($art)) : esc_html(get_bloginfo('name')); ?></h1>
        <?php if ($art) : ?><a class="atelier-next" href="#atelier-bild"><?php echo esc_html($translate('Vom Detail zum ganzen Bild', 'From detail to the whole work')); ?> <span aria-hidden="true">↓</span></a><?php endif; ?></div>
    </header></div>
    <?php if ($art || $poem || $workshop) : ?><nav class="atelier-nav" aria-label="<?php echo esc_attr($translate('Kapitel', 'Chapters')); ?>">
        <?php if ($art) : ?><a href="#atelier-bild"><?php echo esc_html($translate('Bild', 'Image')); ?></a><?php endif; ?>
        <?php if ($poem) : ?><a href="#atelier-wort"><?php echo esc_html($translate('Wort', 'Word')); ?></a><?php endif; ?>
        <?php if ($workshop) : ?><a href="#atelier-praxis">Atelier</a><?php endif; ?>
    </nav><?php endif; ?>
    <?php if ($art) : ?><section id="atelier-bild" class="atelier-wall">
        <figure class="atelier-study">
            <div class="atelier-plate"><?php echo get_the_post_thumbnail($art, 'full'); ?></div>
            <fieldset><legend><?php echo esc_html($translate('Werkansicht', 'Artwork view')); ?></legend>
            <?php foreach (['whole' => $translate('Gesamtwerk', 'Whole work'), 'left' => $translate('Detail links', 'Left detail'), 'right' => $translate('Detail rechts', 'Right detail')] as $view => $caption) : ?>
                <label><input type="radio" name="atelier-view" value="<?php echo esc_attr($view); ?>" <?php checked($view, 'whole'); ?>><span><?php echo esc_html($caption); ?></span></label>
            <?php endforeach; ?></fieldset>
        </figure>
        <div><span class="atelier-label"><?php echo esc_html($translate('Werkbetrachtung', 'Looking at art')); ?></span><h2><?php echo esc_html(get_the_title($art)); ?></h2>
        <p><?php echo esc_html(implode(' · ', array_filter(array_map(static function ($key) use ($art) { return get_post_meta($art, $key, true); }, ['_werk_year', '_werk_materials', '_werk_dimensions'])))); ?></p>
        <p><?php echo esc_html(wp_trim_words(get_the_excerpt($art), 42)); ?></p>
        <a href="<?php echo esc_url(get_permalink($art)); ?>"><?php echo esc_html($translate('Zum Werk', 'View artwork')); ?> →</a></div>
    </section><?php endif; ?>
    <?php if ($poem) : ?><section id="atelier-wort" class="atelier-verse"><span class="atelier-label"><?php echo esc_html($translate('Wortpause', 'Poetry')); ?></span><h2><?php echo esc_html(get_the_title($poem)); ?></h2>
        <?php if ($words !== '') : ?><blockquote><?php echo esc_html(wp_html_excerpt($words, 240, '…')); ?></blockquote><?php endif; ?>
        <a href="<?php echo esc_url(get_permalink($poem)); ?>"><?php echo esc_html($translate('Gedicht lesen', 'Read poem')); ?> →</a></section><?php endif; ?>
    <?php if ($workshop) : ?><section id="atelier-praxis" class="atelier-practice"><?php echo get_the_post_thumbnail($workshop, 'large'); ?><div><span class="atelier-label">Workshop / Morsbach</span><h2><?php echo esc_html(get_the_title($workshop)); ?></h2><a href="<?php echo esc_url(get_permalink($workshop)); ?>"><?php echo esc_html($translate('Zum Workshop', 'View workshop')); ?> →</a></div></section><?php endif; ?>
    <?php if (is_page()) : while (have_posts()) : the_post(); ?><div class="entry-content atelier-original"><?php the_content(); ?></div><?php endwhile; elseif (have_posts()) : while (have_posts()) : the_post(); ?><article class="atelier-original"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; the_posts_pagination(); endif; ?>
</div>
<?php get_footer();