<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = vp_db();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $question  = trim((string) ($_POST['question'] ?? ''));
    $answer    = trim((string) ($_POST['answer'] ?? ''));
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $status    = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

    if ($question === '' || $answer === '') {
        $error = 'Question and Answer are required.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE faqs SET question = :q, answer = :a, sort_order = :s, status = :st WHERE id = :id');
        $stmt->execute([
            ':q'  => $question,
            ':a'  => $answer,
            ':s'  => $sortOrder,
            ':st' => $status,
            ':id' => $id,
        ]);
        header('Location: faqs.php?saved=1');
        exit;
    } else {
        $stmt = $pdo->prepare('INSERT INTO faqs (question, answer, category, sort_order, status) VALUES (:q, :a, "General", :s, :st)');
        $stmt->execute([
            ':q'  => $question,
            ':a'  => $answer,
            ':s'  => $sortOrder,
            ':st' => $status,
        ]);
        header('Location: faqs.php?saved=1');
        exit;
    }
}

$faq = null;
if ($id > 0 && $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM faqs WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $faq = $stmt->fetch() ?: null;
}

$adminPageTitle = ($faq ? 'Edit FAQ' : 'Add New FAQ') . ' | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
    <header class="admin-topbar">
        <span class="admin-topbar__title"><?php echo $faq ? 'Edit FAQ' : 'Add New FAQ'; ?></span>
        <a class="admin-topbar__logout" href="faqs.php">&larr; All FAQs</a>
    </header>

    <main class="admin-main">
        <div style="margin-bottom:18px;">
            <h1><?php echo $faq ? 'Edit FAQ #' . (int) $faq['id'] : 'Add New FAQ'; ?></h1>
        </div>

        <?php if ($error !== ''): ?>
            <p style="margin-bottom:14px;padding:10px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;font-weight:700;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <div class="admin-card">
            <form method="post" action="faq-edit.php" style="display:grid;gap:16px;">
                <input type="hidden" name="id" value="<?php echo (int) ($faq['id'] ?? 0); ?>">

                <div style="display:grid;gap:6px;">
                    <label for="faq-question" style="font-weight:600;font-size:14px;">Question</label>
                    <input type="text" id="faq-question" name="question" required value="<?php echo htmlspecialchars((string) ($_POST['question'] ?? $faq['question'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter question..." style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">
                </div>

                <div style="display:grid;gap:6px;">
                    <label for="faq-answer" style="font-weight:600;font-size:14px;">Answer</label>
                    <textarea id="faq-answer" name="answer" rows="5" required placeholder="Enter detailed answer..." style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;font-family:inherit;"><?php echo htmlspecialchars((string) ($_POST['answer'] ?? $faq['answer'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
                    <div style="display:grid;gap:6px;">
                        <label for="faq-sort" style="font-weight:600;font-size:14px;">Sort Order</label>
                        <input type="number" id="faq-sort" name="sort_order" value="<?php echo (int) ($_POST['sort_order'] ?? $faq['sort_order'] ?? 0); ?>" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">
                    </div>
                    <div style="display:grid;gap:6px;">
                        <label for="faq-status" style="font-weight:600;font-size:14px;">Status</label>
                        <?php $curStatus = (string) ($_POST['status'] ?? $faq['status'] ?? 'published'); ?>
                        <select id="faq-status" name="status" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff;">
                            <option value="published" <?php echo $curStatus === 'published' ? 'selected' : ''; ?>>Published</option>
                            <option value="draft" <?php echo $curStatus === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit" style="padding:10px 20px;background:#063d2c;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;"><?php echo $faq ? 'Update FAQ' : 'Add FAQ'; ?></button>
                </div>
            </form>
        </div>
    </main>
</div>
</div>
</body>
</html>
