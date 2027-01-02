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

require_once __DIR__ . '/../includes/cms-products.php';

$deleteMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    $delSlug = basename((string) ($_POST['slug'] ?? ''));
    if (hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        if (vp_cms_delete_page($delSlug, (string) ($_SESSION['admin_email'] ?? 'admin'))) {
            $deleteMessage = 'Page "' . $delSlug . '" deleted and logged to data/deleted-pages-log.json.';
        }
    }
}

$managedPages = [
    'polystyrene.php'             => 'Polystyrene Granules',
    'expandable-polystyrene.php'  => 'Expandable Polystyrene (EPS)',
    'abs-compounds.php'           => 'ABS & Compound Granules',
    'compounds-masterbatches.php' => 'Compounds & Masterbatches',
    'polypropylene.php'           => 'Polypropylene Granules',
    'polyethylene.php'            => 'Polyethylene Granules',
    'supreme-petrochem.php'       => 'Supreme Petrochem Ltd',
    'blend-masterbatch.php'       => 'Blend Masterbatch',
    'ambica-corporation.php'      => 'Ambica Corporation Limited (ACL)',
];

$activeTab = ($_GET['tab'] ?? 'products') === 'distributors' ? 'distributors' : 'products';
$targetType = $activeTab === 'distributors' ? 'distributor' : 'product';

$overrides = vp_cms_all_overrides();
$filteredPages = [];
foreach ($overrides as $ovSlug => $ovData) {
    $pType = $ovData['page_type'] ?? 'product';
    if ($pType === $targetType && is_file(__DIR__ . '/../' . $ovSlug)) {
        $filteredPages[$ovSlug] = $managedPages[$ovSlug] ?? ($ovData['heroTitle'] ?? $ovSlug);
    }
}
$managedPages = $filteredPages;
$adminPageTitle = 'Pages & SEO | Veera Polypack Admin';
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
                    <h1>Pages &amp; SEO</h1>
                    <p>Select any product or distributor page below to edit its content and SEO metadata with CKEditor.</p>
                </div>
                <a class="admin-topbar__logout" href="page-create.php">+ Create New Page</a>
            </div>
            <?php if ($deleteMessage !== ''): ?>
                <p style="margin-top:14px;padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;"><?php echo htmlspecialchars($deleteMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <div style="display:flex;gap:10px;margin-bottom:16px;">
                <a href="pages.php?tab=products" style="padding:8px 18px;border-radius:8px;font-weight:700;text-decoration:none;<?php echo $activeTab === 'products' ? 'background:#063d2c;color:#fff;' : 'background:#fff;color:#063d2c;border:1px solid #cbd5e1;'; ?>">Products</a>
                <a href="pages.php?tab=distributors" style="padding:8px 18px;border-radius:8px;font-weight:700;text-decoration:none;<?php echo $activeTab === 'distributors' ? 'background:#063d2c;color:#fff;' : 'background:#fff;color:#063d2c;border:1px solid #cbd5e1;'; ?>">Distributors</a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Page Name</th>
                            <th>URL / Slug</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($managedPages as $slug => $label): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><code><?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?></code></td>
                                <td>
                                    <?php if (!empty($overrides[$slug])): ?>
                                        <span class="admin-status admin-status--edited">CMS Edited</span>
                                    <?php else: ?>
                                        <span class="admin-status">Default</span>
                                    <?php endif; ?>
                                </td>
                                <td class="admin-table__actions">
                                    <a class="admin-topbar__logout" href="page-edit.php?page=<?php echo urlencode($slug); ?>">Edit</a>
                                    <a class="admin-btn-outline" href="../<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View</a>
                                    <form method="post" action="pages.php" style="display:inline;" onsubmit="return confirm('Delete <?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>? A full backup will be saved in deleted-pages-log.json.');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">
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
