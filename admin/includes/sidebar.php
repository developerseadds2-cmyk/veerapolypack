<?php
$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<aside class="admin-sidebar" aria-label="Admin navigation">
    <div class="admin-sidebar__brand">Veera Polypack</div>
    <nav class="admin-sidebar__nav">
        <a class="<?php echo $currentAdminPage === 'index.php' ? 'is-active' : ''; ?>" href="index.php">Dashboard</a>
        <?php $currentTab = $_GET['tab'] ?? ''; ?>
        <a class="<?php echo in_array($currentAdminPage, ['pages.php', 'page-edit.php', 'page-create.php'], true) && $currentTab === '' ? 'is-active' : ''; ?>" href="pages.php">Pages &amp; SEO</a>
        <a class="<?php echo $currentAdminPage === 'pages.php' && $currentTab === 'products' ? 'is-active' : ''; ?>" href="pages.php?tab=products" style="padding-left: 28px; font-size: 0.88rem; opacity: 0.92;">Products</a>
        <a class="<?php echo $currentAdminPage === 'pages.php' && $currentTab === 'distributors' ? 'is-active' : ''; ?>" href="pages.php?tab=distributors" style="padding-left: 28px; font-size: 0.88rem; opacity: 0.92;">Distributors</a>
        <a class="<?php echo in_array($currentAdminPage, ['posts.php', 'post-edit.php', 'post-add.php'], true) ? 'is-active' : ''; ?>" href="posts.php">Blog Posts</a>
        <a class="<?php echo $currentAdminPage === 'categories.php' ? 'is-active' : ''; ?>" href="categories.php" style="padding-left: 28px; font-size: 0.88rem; opacity: 0.92;">Categories</a>
        <a class="<?php echo in_array($currentAdminPage, ['faqs.php', 'faq-edit.php'], true) ? 'is-active' : ''; ?>" href="faqs.php">FAQs</a>
        <a class="<?php echo in_array($currentAdminPage, ['schemas.php', 'schema-edit.php'], true) ? 'is-active' : ''; ?>" href="schemas.php">Schemas</a>
    </nav>
    <div class="admin-sidebar__footer">
        <a href="../index.php" target="_blank" rel="noopener">View Website &rarr;</a>
        <a href="logout.php">Logout</a>
    </div>
</aside>
