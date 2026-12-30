<?php
require_once __DIR__ . '/includes/cms-blog.php';

$slug = basename((string) ($_GET['slug'] ?? ''));
$post = $slug !== '' ? vp_blog_find_post($slug) : null;
$now = time();
$pubTime = $post ? (strtotime((string) ($post['published_at'] ?? '')) ?: 0) : 0;
$isLive = $post && (($post['status'] ?? '') === 'published' || (($post['status'] ?? '') === 'scheduled' && $pubTime > 0 && $pubTime <= $now));

if (!$isLive) {
    http_response_code(404);
    exit('Blog post not found.');
}

$seoMeta = [
    'title'          => !empty($post['metaTitle']) ? $post['metaTitle'] : ($post['title'] . ' | Veera Polypack'),
    'description'    => !empty($post['metaDescription']) ? $post['metaDescription'] : ($post['excerpt'] ?? ''),
    'canonical'      => $post['canonical'] ?? '',
    'robots'         => $post['robots'] ?? '',
    'og_title'       => $post['og_title'] ?? '',
    'og_description' => $post['og_description'] ?? '',
    'og_image'       => $post['og_image'] ?? ($post['image'] ?? ''),
    'twitter_card'   => $post['twitter_card'] ?? '',
];
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>
<main class="product-page-main">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <a href="blog.php">Blog</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </nav>

    <div class="section-container product-layout">
        <article class="product-layout__main">
            <h1 class="product-title-bar"><?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="product-article">
                <p style="font-size:13.5px;color:#4b5563;font-weight:600;">
                    By <?php echo htmlspecialchars((string) ($post['author'] ?? 'Veera Polypack'), ENT_QUOTES, 'UTF-8'); ?>
                    &bull; <?php echo htmlspecialchars(date('F d, Y', $pubTime ?: time()), ENT_QUOTES, 'UTF-8'); ?>
                    <?php if (!empty($post['category'])): ?>
                        &bull; <?php echo htmlspecialchars((string) $post['category'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php endif; ?>
                </p>
                <?php if (!empty($post['image'])): ?>
                    <div class="product-hero-image">
                        <img src="<?php echo htmlspecialchars((string) $post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($post['imageAlt'] ?? $post['title']), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                <?php endif; ?>
                <div class="product-cms-body">
                    <?php echo vp_cms_sanitize_html((string) ($post['bodyHtml'] ?? '')); ?>
                </div>
                <?php if (!empty($post['tags'])): ?>
                    <p style="margin-top:20px;font-size:13.5px;color:#4b5563;">
                        <strong>Tags:</strong> <?php echo htmlspecialchars((string) $post['tags'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                <?php endif; ?>
            </div>
        </article>

        <aside class="product-sidebar" aria-label="Products and enquiry">
            <div class="product-sidebar__box">
                <h2 class="product-sidebar__heading">Products</h2>
                <nav class="product-sidebar__nav" aria-label="Product categories">
                    <?php foreach (vp_cms_product_nav_links() as $link): ?>
                        <a href="<?php echo htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </aside>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/main.js" defer></script>
</body>
</html>
