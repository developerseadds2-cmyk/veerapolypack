<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = vp_db();
$message = isset($_GET['saved']) ? 'Schema saved successfully.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM seo_schemas WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $message = 'Schema deleted.';
    } elseif ($action === 'toggle' && $id > 0) {
        $stmt = $pdo->prepare('UPDATE seo_schemas SET is_active = 1 - is_active WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $message = 'Schema status updated.';
    }
}

$schemas = $pdo ? $pdo->query('SELECT * FROM seo_schemas ORDER BY id DESC')->fetchAll() : [];

$adminPageTitle = 'Schemas | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
    <header class="admin-topbar">
        <span class="admin-topbar__title">Schema Management</span>
        <a class="admin-topbar__logout" href="logout.php">Logout</a>
    </header>

    <main class="admin-main">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
            <div>
                <h1>Schemas (JSON-LD)</h1>
                <p>Manage global and page-specific Schema.org JSON-LD. Default Organization, WebSite, WebPage, Product, and BlogPosting schemas are auto-generated when no override is active.</p>
            </div>
            <a class="admin-topbar__logout" href="schema-edit.php">+ New Schema</a>
        </div>

        <?php if ($message !== ''): ?>
            <p style="margin-bottom:14px;padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Scope</th>
                        <th>Target URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schemas)): ?>
                        <tr><td colspan="6" style="text-align:center;color:#6b7280;">No custom schemas yet. Automatic default schemas are active site-wide. Click <strong>+ New Schema</strong> to add or override one.</td></tr>
                    <?php else: ?>
                        <?php foreach ($schemas as $s): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars((string) $s['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars((string) $s['schema_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo ucfirst((string) $s['target_scope']); ?></td>
                                <td><?php echo $s['target_scope'] === 'global' ? '<em>All Pages</em>' : htmlspecialchars((string) $s['target_url'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:<?php echo (int) $s['is_active'] === 1 ? '#dcfce7;color:#14532d;' : '#f1f5f9;color:#475569;'; ?>">
                                        <?php echo (int) $s['is_active'] === 1 ? 'Active' : 'Disabled'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="schema-edit.php?id=<?php echo (int) $s['id']; ?>" style="color:#063d2c;font-weight:600;text-decoration:none;margin-right:10px;">Edit</a>
                                    <form method="post" action="schemas.php" style="display:inline;margin-right:10px;">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?php echo (int) $s['id']; ?>">
                                        <button type="submit" style="background:none;border:none;color:#0284c7;font-weight:600;cursor:pointer;padding:0;"><?php echo (int) $s['is_active'] === 1 ? 'Disable' : 'Enable'; ?></button>
                                    </form>
                                    <form method="post" action="schemas.php" style="display:inline;" onsubmit="return confirm('Delete this schema?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $s['id']; ?>">
                                        <button type="submit" style="background:none;border:none;color:#dc2626;font-weight:600;cursor:pointer;padding:0;">Delete</button>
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
