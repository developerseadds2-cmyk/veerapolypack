<?php
declare(strict_types=1);

session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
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
    <h1>Dashboard</h1>
    <p>Welcome to the Veera Polypack Admin Panel. Modules below are placeholders until database integration is completed.</p>
    <div class="admin-grid">
        <div class="admin-card">
            <h2>Pages &amp; SEO</h2>
            <p>Manage page content, titles, descriptions, and canonicals (Pending Phase 6).</p>
        </div>
        <div class="admin-card">
            <h2>Media Library</h2>
            <p>Upload, compress, and manage image ALT text (Pending Phase 7).</p>
        </div>
        <div class="admin-card">
            <h2>Redirects &amp; Sitemap</h2>
            <p>Manage 301/302 redirects and XML sitemap sync (Pending Phase 6).</p>
        </div>
        <div class="admin-card">
            <h2>Blog Posts</h2>
            <p>Create, schedule, and optimize blog articles (Pending Phase 8).</p>
        </div>
    </div>
</main>
    </div>
</div>
</body>
</html>
