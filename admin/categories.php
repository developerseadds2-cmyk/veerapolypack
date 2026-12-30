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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        $action = (string) ($_POST['action'] ?? '');
        $catName = trim((string) ($_POST['category_name'] ?? ''));
        if ($action === 'add' && $catName !== '') {
            vp_blog_save_category($catName);
            if (!empty($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['ok' => true, 'category' => $catName]);
                exit;
            }
            $message = 'Category "' . $catName . '" added.';
        } elseif ($action === 'delete' && $catName !== '') {
            vp_blog_delete_category($catName);
            $message = 'Category "' . $catName . '" deleted.';
        }
    }
}

$categories = vp_blog_all_categories();
$adminPageTitle = 'Blog Categories | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <header class="admin-topbar">
            <span>Signed in as <strong><?php echo htmlspecialchars((string) ($_SESSION['admin_email'] ?? 'Admin'), ENT_QUOTES, 'UTF-8'); ?></strong></span>
            <a class="admin-topbar__logout" href="posts.php">&larr; Back to Posts</a>
        </header>
        <main class="admin-main">
            <h1>Blog Categories</h1>
            <p>Manage master categories for blog posts.</p>
            <?php if ($message !== ''): ?>
                <p style="margin-top:14px;padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form class="admin-card login-form" method="post" action="categories.php" style="margin-top:20px;max-width:480px;display:flex;gap:10px;align-items:flex-end;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="action" value="add">
                <div style="flex:1;">
                    <label for="category_name">New Category</label>
                    <input id="category_name" name="category_name" type="text" placeholder="e.g. Engineering Polymers" required>
                </div>
                <button type="submit" style="margin-top:0;">Add</button>
            </form>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>
                                    <form method="post" action="categories.php" style="display:inline;" onsubmit="return confirm('Delete this category?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="category_name" value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" style="padding:6px 12px;border:1px solid #b91c1c;border-radius:6px;background:#fee2e2;color:#7f1d1d;font-weight:700;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>
