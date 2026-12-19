<?php
declare(strict_types=1);

$target = $argv[1];
$source = __DIR__ . '/../../micinterart-studio';
$template = file_get_contents("$target/front-page.php");
$style = file_get_contents("$target/style.css");
$newStyle = file_get_contents("$source/style.css");
$newTemplate = file_get_contents("$source/front-page.php");
$header = strpos($newStyle, '/*');
if ($header === false || !str_starts_with($newStyle, '.mica-tour .mica-hero {') || !str_contains($style, 'Theme Name: MicInterArt Studio')) {
    throw new RuntimeException('Unexpected Studio stylesheet.');
}
$heroStyle = rtrim(substr($newStyle, 0, $header));
if (!str_contains($style, $heroStyle)) {
    $style = preg_replace('/^\.mica-hero \.mica-portrait \{\R\h*inset: 9% 6% 10% 50%;\R.*?^\h*transform: rotate\(1\.5deg\);\R\h*}\R}\R?/ms', '', $style);
    if ($style === null || preg_match('/^\.mica-(?:tour \.mica-hero|hero \.mica-portrait) \{/m', $style)) {
        throw new RuntimeException('Unexpected installed Hero override.');
    }
    $style = rtrim($style) . "\n\n$heroStyle\n";
}
$pattern = '/^<section class="mica-hero<\?php .*?\R(?=<section id="atelier")/ms';
if (preg_match_all($pattern, $newTemplate, $sourceMatches) !== 1 || preg_match_all($pattern, $template, $matches) !== 1 || !str_contains($matches[0][0], 'mica-portrait')) {
    throw new RuntimeException('Unexpected Studio Hero markup.');
}
$template = str_replace($matches[0][0], $sourceMatches[0][0], $template);
file_put_contents("$target/front-page.php", $template);
file_put_contents("$target/style.css", $style);