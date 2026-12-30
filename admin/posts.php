<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../includes/cms-blog.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    $delSlug = basename((string) ($_POST['slug'] ?? ''));
    if (hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        if (vp_blog_delete_post($delSlug, (string) ($_SESSION['admin_email'] ?? 'admin'))) {
            $message = 'Post "' . $delSlug . '" deleted and logged to data/deleted-posts-log.json.';
        }
    }
}

$posts = vp_blog_all_posts();
uasort($posts, static function (array $a, array $b): int {
    return strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? ''));
});

$adminPageTitle = 'Blog Posts | Veera Polypack Admin';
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
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                <div>
                    <h1>Blog Posts</h1>
                    <p>Create, schedule, edit, and manage WordPress-style blog articles.</p>
                </div>
                <a class="admin-topbar__logout" href="post-edit.php">+ New Post</a>
            </div>
            <?php if ($message !== ''): ?>
                <p style="margin-top:14px;padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Publish Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;color:#6b7280;">No blog posts yet. Click <strong>+ New Post</strong> to create one.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($posts as $slug => $post): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars((string) ($post['title'] ?? $slug), ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td><?php echo htmlspecialchars((string) ($post['category'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php $st = (string) ($post['status'] ?? 'draft'); ?>
                                        <span class="admin-status <?php echo $st === 'published' ? 'admin-status--edited' : ''; ?>"><?php echo htmlspecialchars(ucfirst($st), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime((string) ($post['published_at'] ?? 'now'))), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="admin-table__actions">
                                        <a class="admin-topbar__logout" href="post-edit.php?slug=<?php echo urlencode((string) $slug); ?>">Edit</a>
                                        <a class="admin-btn-outline" href="../blog-post.php?slug=<?php echo urlencode((string) $slug); ?>" target="_blank" rel="noopener">View</a>
                                        <form method="post" action="posts.php" style="display:inline;" onsubmit="return confirm('Delete this post?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="slug" value="<?php echo htmlspecialchars((string) $slug, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" style="padding:6px 12px;border:1px solid #b91c1c;border-radius:6px;background:#fee2e2;color:#7f1d1d;font-weight:700;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>
