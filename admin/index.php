<?php
declare(strict_types=1);

session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';
$pdo = vp_db();

$kpi = [
    'pages'          => 0,
    'home_products'  => 0,
    'posts_total'    => 0,
    'posts_pub'      => 0,
    'posts_draft'    => 0,
    'categories'     => 0,
    'faqs_total'     => 0,
    'faqs_pub'       => 0,
];

if ($pdo) {
    $kpi['pages']         = (int) $pdo->query('SELECT COUNT(*) FROM product_pages')->fetchColumn();
    $kpi['home_products'] = (int) $pdo->query('SELECT COUNT(*) FROM product_pages WHERE show_on_home = 1')->fetchColumn();
    $kpi['posts_total']   = (int) $pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();
    $kpi['posts_pub']     = (int) $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
    $kpi['posts_draft']   = (int) $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'draft'")->fetchColumn();
    $kpi['categories']    = (int) $pdo->query('SELECT COUNT(*) FROM blog_categories')->fetchColumn();
    $kpi['faqs_total']    = (int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn();
    $kpi['faqs_pub']      = (int) $pdo->query("SELECT COUNT(*) FROM faqs WHERE status = 'published'")->fetchColumn();
}

$adminPageTitle = 'Admin Dashboard | Veera Polypack';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <header class="admin-topbar">
            <span>Signed in as <strong><?php echo htmlspecialchars((string) ($_SESSION['admin_email'] ?? 'Admin'), ENT_QUOTES, 'UTF-8'); ?></strong></span>
            <a class="admin-topbar__logout" href="logout.php">Logout</a>
        </header>
        <main class="admin-main">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
                <div>
                    <h1>Dashboard</h1>
                    <p>Live overview of Veera Polypack website content, blog, and FAQs.</p>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a class="admin-topbar__logout" href="post-add.php">+ New Post</a>
                    <a class="admin-topbar__logout" href="faq-edit.php">+ New FAQ</a>
                </div>
            </div>

            <div class="admin-grid">
                <a class="admin-card" href="pages.php" style="text-decoration:none;color:inherit;">
                    <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Pages &amp; SEO</div>
                    <div style="font-size:2.2rem;font-weight:800;color:#063d2c;margin:8px 0 4px;"><?php echo $kpi['pages']; ?></div>
                    <p style="margin:0;color:#475569;font-size:14px;"><?php echo $kpi['home_products']; ?> featured on Homepage</p>
                </a>

                <a class="admin-card" href="posts.php" style="text-decoration:none;color:inherit;">
                    <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Blog Posts</div>
                    <div style="font-size:2.2rem;font-weight:800;color:#063d2c;margin:8px 0 4px;"><?php echo $kpi['posts_total']; ?></div>
                    <p style="margin:0;color:#475569;font-size:14px;"><?php echo $kpi['posts_pub']; ?> Published &bull; <?php echo $kpi['posts_draft']; ?> Drafts</p>
                </a>

                <a class="admin-card" href="categories.php" style="text-decoration:none;color:inherit;">
                    <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Blog Categories</div>
                    <div style="font-size:2.2rem;font-weight:800;color:#063d2c;margin:8px 0 4px;"><?php echo $kpi['categories']; ?></div>
                    <p style="margin:0;color:#475569;font-size:14px;">Active master categories</p>
                </a>

                <a class="admin-card" href="faqs.php" style="text-decoration:none;color:inherit;">
                    <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">FAQs</div>
                    <div style="font-size:2.2rem;font-weight:800;color:#063d2c;margin:8px 0 4px;"><?php echo $kpi['faqs_total']; ?></div>
                    <p style="margin:0;color:#475569;font-size:14px;"><?php echo $kpi['faqs_pub']; ?> Published on website</p>
                </a>
            </div>
        </main>
    </div>
</div>
</body>
</html>
