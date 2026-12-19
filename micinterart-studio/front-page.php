<?php
get_header();
$bio = mica_bio();
$portrait = $bio ? get_post_thumbnail_id($bio) : 0;
$intro = '';
if ($bio) {
    if (!$portrait && preg_match('/\bwp-image-(\d+)\b/', $bio->post_content, $match)) { $portrait = (int) $match[1]; }
    if (preg_match('~<p\b[^>]*>(.*?)</p>~is', $bio->post_content, $match)) {
        $intro = wp_strip_all_tags(preg_replace('~<br\s*/?>~i', ' ', $match[1]));
        $intro = preg_split('/(?<=[.!?])\s+/u', trim($intro), 2)[0];
    }
}
$works = mica_products('werk');
$events = mica_products('workshop');
$poems = get_posts(['post_type' => 'gedicht', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 1, 'suppress_filters' => false]);
$chapters = $poems ? '06' : '05';
$studio_photo = (int) get_theme_mod('mica_studio_image');
$detail = $studio_photo ?: ($works ? get_post_thumbnail_id($works[0]) : 0);
?>
<main id="primary" class="mica-tour">
<section class="mica-hero<?php echo $portrait ? '' : ' no-portrait'; ?>">
<?php if ($portrait) : ?><div class="mica-portrait"><?php echo wp_get_attachment_image($portrait, '1536x1536', false, ['alt' => get_post_meta($portrait, '_wp_attachment_image_alt', true) ?: mica_text('Micaella Cervinscaia, Mixed-Media-Künstlerin in Morsbach', 'Micaella Cervinscaia, mixed-media artist in Morsbach'), 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '(max-width: 680px) 100vw, 68vw']); ?></div><?php endif; ?>
<div class="mica-sign"><p class="mica-mark">01 / <?php echo esc_html($chapters); ?> &nbsp; Morsbach</p><h1>Micaella<br><span>Cervinscaia</span></h1><div class="mica-lead"><?php echo esc_html(wp_trim_words($intro, 14, ' …')); ?></div><div class="mica-links"><?php if ($bio) : ?><a href="<?php echo esc_url(get_permalink($bio)); ?>"><?php echo esc_html(mica_text('Über mich', 'About me')); ?> →</a><?php endif; ?><a href="#atelier"><?php echo esc_html(mica_text('Das Atelier entdecken', 'Discover the studio')); ?> ↓</a></div></div></section>
<section id="atelier" class="mica-room"><div class="mica-room-head"><p class="mica-mark">02 / <?php echo esc_html($chapters); ?></p><h2><?php echo esc_html(mica_text('Im Atelier', 'In the studio')); ?></h2></div>
<?php if ($detail) : ?><figure class="mica-material"><?php echo wp_get_attachment_image($detail, 'full'); ?><figcaption><?php echo esc_html($studio_photo ? mica_text('Atelier Morsbach', 'Morsbach studio') : mica_text('Werkdetail', 'Artwork detail') . ' / ' . get_the_title($works[0])); ?></figcaption></figure><?php endif; ?>
<section id="schichten" class="mica-process" aria-labelledby="mica-process-title"><header><p class="mica-mark">01 — 03</p><h3 id="mica-process-title"><?php echo esc_html(mica_text('Schicht für Schicht', 'Layer by layer')); ?></h3></header><div class="mica-stages"><?php foreach (['ground', 'layers', 'finished'] as $slot) { mica_tour_frame($slot); } ?></div></section></section>
<section id="workshops" class="mica-agenda"><p class="mica-mark">03 / <?php echo esc_html($chapters); ?> &nbsp; <?php echo esc_html(mica_text('Kalender', 'Calendar')); ?></p><h2>Workshops</h2>
<?php foreach ($events as $event) : $date = date_create_immutable(get_post_meta($event->ID, '_workshop_datum', true), wp_timezone()); if (!$date) { continue; } ?>
<?php $product = wc_get_product($event->ID);
$price = $product ? $product->get_price_html() : '';
$hours = get_post_meta($event->ID, '_workshop_dauer_stunden', true); ?>
<a class="mica-event" href="<?php echo esc_url(get_permalink($event)); ?>"><time datetime="<?php echo esc_attr($date->format('Y-m-d')); ?>"><?php echo esc_html(wp_date('d. M Y', $date->getTimestamp(), wp_timezone())); ?></time><span><strong><?php echo esc_html(get_the_title($event)); ?></strong><?php if ($price || $hours) : ?><small class="mica-event-info"><?php echo wp_kses_post($price); ?><?php if ($price && $hours) { echo ' · '; } ?><?php if ($hours) { echo esc_html($hours . mica_text(' Std.', ' h')); } ?></small><?php endif; ?></span><span aria-hidden="true">→</span></a><?php endforeach; ?>
<?php if (!$events) : ?><p><?php echo esc_html(mica_text('Aktuell sind keine neuen Termine angekündigt.', 'No upcoming dates have been announced.')); ?></p><?php endif; ?><a class="mica-more" href="<?php echo esc_url(get_post_type_archive_link('workshop') ?: home_url('/workshops/')); ?>"><?php echo esc_html(mica_text('Alle Workshops', 'All workshops')); ?> →</a>
<section id="werktisch" class="mica-table" aria-labelledby="mica-table-title"><h3 id="mica-table-title"><?php echo esc_html(mica_text('Am selben Tisch', 'At the same table')); ?></h3><?php mica_tour_frame('table'); ?><div class="mica-results"><?php foreach (['result_1', 'result_2', 'result_3'] as $slot) { mica_tour_frame($slot); } ?></div></section></section>
<section id="werke" class="mica-works"><p class="mica-mark">04 / <?php echo esc_html($chapters); ?> &nbsp; <?php echo esc_html(mica_text('Auswahl', 'Selection')); ?></p><h2><?php echo esc_html(mica_text('Die Werke', 'The artworks')); ?></h2><div class="mica-hang"><?php foreach ($works as $work) : ?><a href="<?php echo esc_url(get_permalink($work)); ?>"><?php echo get_the_post_thumbnail($work, 'large'); ?><strong><?php echo esc_html(get_the_title($work)); ?> →</strong></a><?php endforeach; ?></div><a class="mica-more" href="<?php echo esc_url(home_url('/werke/')); ?>"><?php echo esc_html(mica_text('Zur Werkschau', 'View all artworks')); ?> →</a></section>
<?php if ($poems) : $poem = $poems[0]; ?>
<section class="mica-reading" aria-labelledby="mica-reading-title"><p class="mica-mark">05 / 06 &nbsp; <?php echo esc_html(mica_text('Lyrik', 'Poetry')); ?></p>
<h2 id="mica-reading-title"><?php echo esc_html(get_the_title($poem)); ?></h2>
<?php $verse = preg_replace('~<br\b[^>]*>\s*~i', "\n", strip_shortcodes($poem->post_content));
$verse = preg_replace('~</p>\s*~i', "\n\n", $verse);
$lines = preg_split('/\R/u', trim(wp_strip_all_tags($verse)));
$excerpt = rtrim(implode("\n", array_slice($lines, 0, 8))); ?>
<blockquote><?php echo nl2br(esc_html($excerpt)); ?><?php if (count($lines) > 8) : ?><br>…<?php endif; ?></blockquote>
<a class="mica-more" href="<?php echo esc_url(get_permalink($poem)); ?>"><?php echo esc_html(mica_text('Gedicht lesen', 'Read the poem')); ?> →</a></section>
<?php endif; ?>
<section id="anfahrt" class="mica-arrival" aria-labelledby="mica-arrival-title">
<div class="mica-arrival-scene">
<div class="mica-atlas" aria-hidden="true"><img src="<?php echo esc_url(get_theme_file_uri('morsbach-earth.jpg')); ?>" alt="" width="1280" height="800" loading="lazy"><img class="mica-air" src="<?php echo esc_url(get_theme_file_uri('bitze-region.jpg')); ?>" alt="" width="1280" height="800" loading="lazy"><img class="mica-building" src="<?php echo esc_url(get_theme_file_uri('bitze-2.jpg')); ?>" alt="" width="1280" height="800" loading="lazy"><span class="mica-pin">Bitze 2</span></div>
<div class="mica-arrival-copy"><p class="mica-mark"><?php echo esc_html($chapters . ' / ' . $chapters); ?> &nbsp; Oberbergisches Land</p><h2 id="mica-arrival-title"><?php echo esc_html(mica_text('Nach Morsbach', 'To Morsbach')); ?></h2>
<p><?php echo esc_html(mica_text('Dein Ziel fürs Navi:', 'Your destination:')); ?> Bitze 2, 51597 Morsbach.</p>
<?php if ($arrival_note = get_theme_mod('mica_arrival_note')) : ?><p><?php echo esc_html($arrival_note); ?></p><?php endif; ?>
<a class="mica-more" href="https://www.google.com/maps/dir/?api=1&amp;destination=Bitze+2%2C+51597+Morsbach"><?php echo esc_html(mica_text('Route zum Atelier', 'Directions to the studio')); ?> →</a></div>
<small class="mica-map-credit">NASA Blue Marble / GIBS · Land NRW / Geobasis NRW</small></div></section>
<section id="ateliertuer" class="mica-doorway" aria-labelledby="mica-door-title"><div><p class="mica-mark">Bitze 2 · 51597 Morsbach</p><h2 id="mica-door-title"><?php echo esc_html(mica_text('Vor der Ateliertür', 'At the studio door')); ?></h2><a class="mica-more" href="<?php echo esc_url(home_url('/kontakt/')); ?>"><?php echo esc_html(mica_text('Schreib mir', 'Get in touch')); ?> →</a></div><?php mica_tour_frame('door'); ?></section>
</main><?php get_footer(); ?>