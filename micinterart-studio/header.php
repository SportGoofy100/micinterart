<!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="mica-mast"><a class="mica-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php
$logo = get_theme_mod('custom_logo') ?: attachment_url_to_postid(content_url('uploads/2026/02/cropped-IMG_4525-scaled-1.png'));
if ($logo) { echo wp_get_attachment_image($logo, 'thumbnail', false, ['alt' => '']); }
?>MicInterArt</a><nav aria-label="<?php echo esc_attr(mica_text('Rundgang', 'Studio tour')); ?>"><?php foreach (['atelier' => 'Atelier', 'workshops' => 'Workshops', 'werke' => mica_text('Werke', 'Artworks')] as $id => $label) : ?><a href="<?php echo esc_url((is_front_page() ? '' : home_url('/')) . '#' . $id); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav></header>