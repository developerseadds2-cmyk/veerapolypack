<?php
require_once __DIR__ . '/seo-config.php';

$seo = vp_seo_resolve($seoMeta ?? []);
?>
<!doctype html>
<html lang="en">
<head>
    <base href="<?php echo htmlspecialchars(rtrim(vp_seo_base_url(), '/') . '/', ENT_QUOTES, 'UTF-8'); ?>">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#063d2c">
<?php if (!empty($seo['description'])): ?>
    <meta name="description" content="<?php echo htmlspecialchars($seo['description'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($seoMeta['robots'])): ?>
    <meta name="robots" content="<?php echo htmlspecialchars($seo['robots'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
    <title><?php echo htmlspecialchars($seo['title'], ENT_QUOTES, 'UTF-8'); ?></title>
<?php if (!empty($seoMeta['canonical'])): ?>
    <?php $canonicalOut = preg_match('#^https?://#i', (string) $seoMeta['canonical']) ? (string) $seoMeta['canonical'] : (string) $seo['canonical']; ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalOut, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($seoMeta['og_title'])): ?>
    <meta property="og:title" content="<?php echo htmlspecialchars($seo['og_title'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($seoMeta['og_description'])): ?>
    <meta property="og:description" content="<?php echo htmlspecialchars($seo['og_description'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($seoMeta['og_image'])): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($seo['og_image'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($seoMeta['twitter_card'])): ?>
    <meta name="twitter:card" content="<?php echo htmlspecialchars($seo['twitter_card'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
<?php
require_once __DIR__ . '/schema.php';
vp_render_schemas($seo, $seoMeta ?? []);
?>
</head>
<body>
