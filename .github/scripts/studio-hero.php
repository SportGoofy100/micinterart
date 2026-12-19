<?php
declare(strict_types=1);

$target = $argv[1];
$source = __DIR__ . '/../../micinterart-studio';
$template = file_get_contents("$target/front-page.php");
$style = file_get_contents("$target/style.css");
$newStyle = file_get_contents("$source/style.css");
$newTemplate = file_get_contents("$source/front-page.php");
$header = strpos($newStyle, '/*');
if ($header === false || !str_starts_with($newStyle, '.mica-hero .mica-portrait {')) {
    throw new RuntimeException('Postcard CSS block not found.');
}
$postcard = rtrim(substr($newStyle, 0, $header));
if (!str_contains($style, $postcard)) {
    if (str_contains($style, '.mica-hero .mica-portrait {') || !str_contains($style, 'Theme Name: MicInterArt Studio')) {
        throw new RuntimeException('Unexpected staging stylesheet.');
    }
    $style = rtrim($style) . "\n\n$postcard\n";
}
$pattern = '/^(\h*\$intro = wp_strip_all_tags\(preg_replace\([^\r\n]+;)(?:\R(\h*\$intro = preg_split\([^\r\n]+;))?/m';
if (preg_match_all($pattern, $newTemplate, $sourceMatches) !== 1 || empty($sourceMatches[2][0]) || preg_match_all($pattern, $template, $matches) !== 1) {
    throw new RuntimeException('Biography extraction not recognized.');
}
if (trim($matches[1][0]) !== trim($sourceMatches[1][0])) {
    throw new RuntimeException('Unexpected biography extraction.');
}
if ($matches[2][0] === '') {
    $template = str_replace($matches[1][0], $matches[1][0] . "\n" . $sourceMatches[2][0], $template);
} elseif (trim($matches[2][0]) !== trim($sourceMatches[2][0])) {
    throw new RuntimeException('Unexpected biography sentence filter.');
}
$limit = 'wp_trim_words($intro, ';
if (substr_count($template, $limit) !== 1 || !preg_match('/wp_trim_words\(\$intro, (28|14),/', $template)) {
    throw new RuntimeException('Unexpected biography length.');
}
file_put_contents("$target/front-page.php", str_replace($limit . '28,', $limit . '14,', $template));
file_put_contents("$target/style.css", $style);