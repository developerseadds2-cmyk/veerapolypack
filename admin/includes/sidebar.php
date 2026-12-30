<?php
$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<aside class="admin-sidebar" aria-label="Admin navigation">
    <div class="admin-sidebar__brand">Veera Polypack</div>
    <nav class="admin-sidebar__nav">
        <a class="<?php echo $currentAdminPage === 'index.php' ? 'is-active' : ''; ?>" href="index.php">Dashboard</a>
        <a class="<?php echo in_array($currentAdminPage, ['pages.php', 'page-edit.php'], true) ? 'is-active' : ''; ?>" href="pages.php">Pages &amp; SEO</a>
        <span>Media Library <em class="admin-sidebar__badge">Soon</em></span>
        <span>Redirects &amp; Sitemap <em class="admin-sidebar__badge">Soon</em></span>
        <a class="<?php echo in_array($currentAdminPage, ['posts.php', 'post-edit.php'], true) ? 'is-active' : ''; ?>" href="posts.php">Blog Posts</a>
        <a class="<?php echo $currentAdminPage === 'categories.php' ? 'is-active' : ''; ?>" href="categories.php">Categories</a>
        <span>Settings <em class="admin-sidebar__badge">Soon</em></span>
    </nav>
    <div class="admin-sidebar__footer">
        <a href="../index.php" target="_blank" rel="noopener">View Website &rarr;</a>
        <a href="logout.php">Logout</a>
    </div>
</aside>
