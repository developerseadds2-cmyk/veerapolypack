<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = vp_db();
$message = isset($_GET['saved']) ? 'FAQ saved successfully.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM faqs WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $message = 'FAQ deleted.';
        }
    }
}

$faqs = $pdo ? $pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC')->fetchAll() : [];

$adminPageTitle = 'FAQs | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
    <header class="admin-topbar">
        <span class="admin-topbar__title">FAQs</span>
        <div style="display:flex;gap:10px;align-items:center;">
            <a class="admin-topbar__logout" href="../faq.php" target="_blank" rel="noopener">View FAQ Page &rarr;</a>
            <a class="admin-topbar__logout" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="admin-main">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
            <div>
                <h1>FAQs</h1>
                <p>Manage Frequently Asked Questions displayed on the website.</p>
            </div>
            <a class="admin-topbar__logout" href="faq-edit.php">+ New FAQ</a>
        </div>

        <?php if ($message !== ''): ?>
            <p style="margin-bottom:14px;padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:60px;">Order</th>
                        <th>Question</th>
                        <th style="width:110px;">Status</th>
                        <th style="width:160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($faqs)): ?>
                        <tr><td colspan="4" style="text-align:center;color:#6b7280;">No FAQs yet. Click <strong>+ New FAQ</strong> to create one.</td></tr>
                    <?php else: ?>
                        <?php foreach ($faqs as $faq): ?>
                            <tr>
                                <td><?php echo (int) $faq['sort_order']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars((string) $faq['question'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <div style="font-size: 13px; color: #64748b; margin-top: 4px;">
                                        <?php echo htmlspecialchars(mb_strimwidth((string) $faq['answer'], 0, 120, '...'), ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                </td>
                                <td>
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:<?php echo $faq['status'] === 'published' ? '#dcfce7;color:#14532d;' : '#f1f5f9;color:#475569;'; ?>">
                                        <?php echo ucfirst((string) $faq['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="faq-edit.php?id=<?php echo (int) $faq['id']; ?>" style="color:#063d2c;font-weight:600;text-decoration:none;margin-right:10px;">Edit</a>
                                    <form method="post" action="faqs.php" style="display:inline;" onsubmit="return confirm('Delete this FAQ?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $faq['id']; ?>">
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
