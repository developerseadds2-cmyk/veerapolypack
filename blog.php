<?php
require_once __DIR__ . '/includes/cms-blog.php';

$selectedCategory = trim((string) ($_GET['category'] ?? ''));
$posts = vp_blog_published_posts($selectedCategory !== '' ? $selectedCategory : null);
$allPublished = vp_blog_published_posts();
$categories = array_values(array_unique(array_filter(array_map(static function (array $p): string {
    return trim((string) ($p['category'] ?? ''));
}, $allPublished))));

$seoMeta = [
    'title'       => 'Blog | Veera Polypack – Plastic Granules & Polymer Insights',
    'description' => 'Read articles, industry updates, and polymer guides from Veera Polypack, Ludhiana.',
];
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>
<main class="product-page-main">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Blog</span>
        </div>
    </nav>

    <section class="gallery-page">
        <div class="section-container">
            <div class="section-heading">
                <p class="about-eyebrow">Insights &amp; Updates</p>
                <h1>Veera Polypack Blog</h1>
                <p>Industry news, polymer guides, and packaging insights.</p>
            </div>

            <?php if (!empty($categories)): ?>
                <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-bottom:28px;">
                    <a class="product-tabs__btn <?php echo $selectedCategory === '' ? 'is-active' : ''; ?>" href="blog.php" style="text-decoration:none;">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a class="product-tabs__btn <?php echo strcasecmp($selectedCategory, $cat) === 0 ? 'is-active' : ''; ?>" href="blog.php?category=<?php echo urlencode($cat); ?>" style="text-decoration:none;"><?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($posts)): ?>
                <p style="text-align:center;color:#4b5563;">No blog posts published yet. Check back soon!</p>
            <?php else: ?>
                <div class="product-feature-grid">
                    <?php foreach ($posts as $slug => $post): ?>
                        <article class="product-feature-card" style="display:flex;flex-direction:column;gap:12px;cursor:pointer;" onclick="window.location='<?php echo htmlspecialchars(vp_blog_post_url($post), ENT_QUOTES, 'UTF-8'); ?>';">
                            <?php if (!empty($post['image'])): ?>
                                <img src="<?php echo htmlspecialchars((string) $post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($post['imageAlt'] ?? $post['title']), ENT_QUOTES, 'UTF-8'); ?>" style="display:block;width:100%;height:auto;border-radius:10px;" loading="lazy">
                            <?php endif; ?>
                            <div style="font-size:12.5px;color:#4b5563;font-weight:600;">
                                <?php if (!empty($post['category'])): ?>
                                    <span><?php echo htmlspecialchars((string) $post['category'], ENT_QUOTES, 'UTF-8'); ?></span> &bull;
                                <?php endif; ?>
                                <span><?php echo htmlspecialchars(date('M d, Y', strtotime((string) ($post['published_at'] ?? 'now'))), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <h2 style="margin:0;font-size:19px;color:var(--primary-color);font-family:'Outfit','Manrope',sans-serif;">
                                <a href="<?php echo htmlspecialchars(vp_blog_post_url($post), ENT_QUOTES, 'UTF-8'); ?>" style="color:inherit;text-decoration:none;">
                                    <?php echo htmlspecialchars((string) ($post['title'] ?? $slug), ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h2>
                            <?php if (!empty($post['excerpt'])): ?>
                                <p style="margin:0;flex:1;"><?php echo htmlspecialchars((string) $post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo htmlspecialchars(vp_blog_post_url($post), ENT_QUOTES, 'UTF-8'); ?>" style="color:var(--primary-color);font-weight:700;text-decoration:none;">Read More &rarr;</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/main.js" defer></script>
</body>
</html>
