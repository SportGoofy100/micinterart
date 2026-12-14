$ErrorActionPreference = 'Stop'
$target = Join-Path $PSScriptRoot 'dist/micinterart-studio'
New-Item -ItemType Directory -Force $target | Out-Null
Copy-Item "$PSScriptRoot/micinterart-studio/*" $target -Recurse -Force
$legacy = Join-Path $PSScriptRoot 'micinterart-child'
foreach ($pattern in @('archive-*.php','single-*.php','page-*.php','taxonomy-*.php','micinterart-*-woocommerce.php','gedicht-pattern.php')) {
    Copy-Item "$legacy/$pattern" $target -Force
}
foreach ($dir in @('includes','assets/css')) { New-Item -ItemType Directory -Force "$target/$dir" | Out-Null }
foreach ($module in @('gutscheine','info-banner','publikationen','review-mail','seo','shop-tiles','theme-setup','workshop-checkout')) {
    if (Test-Path "$legacy/includes/$module.php") { Copy-Item "$legacy/includes/$module.php" "$target/includes/" -Force }
}
Copy-Item "$legacy/assets/css/frontend.css","$legacy/assets/css/werke-archive.css" "$target/assets/css/" -Force
Copy-Item "$legacy/functions.php" "$target/commerce.php" -Force