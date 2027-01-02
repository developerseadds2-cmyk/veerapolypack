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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim((string) ($_POST['name'] ?? ''));
    $schemaType  = trim((string) ($_POST['schema_type'] ?? 'WebPage'));
    $targetScope = ($_POST['target_scope'] ?? 'page') === 'global' ? 'global' : 'page';
    $targetUrl   = trim((string) ($_POST['target_url'] ?? ''));
    $jsonLd      = trim((string) ($_POST['json_ld'] ?? ''));
    $isActive    = isset($_POST['is_active']) ? 1 : 0;

    $jsonLd = preg_replace('#^\s*<script[^>]*>|</script>\s*$#i', '', $jsonLd);
    $jsonLd = trim((string) $jsonLd);

    $decoded = json_decode($jsonLd, true);
    if (!$pdo) {
        $error = 'Database connection failed: ' . ($GLOBALS['vp_db_error'] ?? 'unknown');
    } elseif ($name === '' || $jsonLd === '') {
        $error = 'Name and JSON-LD are required.';
    } elseif (!is_array($decoded)) {
        $error = 'Invalid JSON-LD syntax. Please enter valid JSON.';
    } elseif ($targetScope === 'page' && $targetUrl === '') {
        $error = 'Target URL is required when Scope is Page.';
    } elseif ($id > 0) {
        try {
            $stmt = $pdo->prepare('UPDATE seo_schemas SET name = :n, schema_type = :st, target_scope = :sc, target_url = :tu, json_ld = :jl, is_active = :ia WHERE id = :id');
            $stmt->execute([
                ':n'  => $name,
                ':st' => $schemaType,
                ':sc' => $targetScope,
                ':tu' => $targetUrl,
                ':jl' => $jsonLd,
                ':ia' => $isActive,
                ':id' => $id,
            ]);
            header('Location: schemas.php?saved=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO seo_schemas (name, schema_type, target_scope, target_url, json_ld, is_active) VALUES (:n, :st, :sc, :tu, :jl, :ia)');
            $stmt->execute([
                ':n'  => $name,
                ':st' => $schemaType,
                ':sc' => $targetScope,
                ':tu' => $targetUrl,
                ':jl' => $jsonLd,
                ':ia' => $isActive,
            ]);
            header('Location: schemas.php?saved=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$schema = null;
if ($id > 0 && $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM seo_schemas WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $schema = $stmt->fetch() ?: null;
}

$adminPageTitle = ($schema ? 'Edit Schema' : 'Add New Schema') . ' | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="admin-content">
    <header class="admin-topbar">
        <span class="admin-topbar__title"><?php echo $schema ? 'Edit Schema' : 'Add New Schema'; ?></span>
        <a class="admin-topbar__logout" href="schemas.php">&larr; All Schemas</a>
    </header>

    <main class="admin-main">
        <div style="margin-bottom:18px;">
            <h1><?php echo $schema ? 'Edit Schema #' . (int) $schema['id'] : 'Add New Schema'; ?></h1>
        </div>

        <?php if ($error !== ''): ?>
            <p style="margin-bottom:14px;padding:10px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;font-weight:700;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <div class="admin-card">
            <form method="post" action="schema-edit.php" style="display:grid;gap:16px;">
                <input type="hidden" name="id" value="<?php echo (int) ($schema['id'] ?? 0); ?>">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="display:grid;gap:6px;">
                        <label for="schema-name" style="font-weight:600;font-size:14px;">Schema Name</label>
                        <input type="text" id="schema-name" name="name" value="<?php echo htmlspecialchars((string) ($_POST['name'] ?? $schema['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. LocalBusiness Homepage" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">
                    </div>
                    <div style="display:grid;gap:6px;">
                        <label for="schema-type" style="font-weight:600;font-size:14px;">Schema Type</label>
                        <?php $curType = (string) ($_POST['schema_type'] ?? $schema['schema_type'] ?? 'WebPage'); ?>
                        <select id="schema-type" name="schema_type" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff;">
                            <?php foreach (['Organization', 'LocalBusiness', 'WebSite', 'WebPage', 'Product', 'BlogPosting', 'FAQPage', 'BreadcrumbList', 'Custom'] as $t): ?>
                                <option value="<?php echo $t; ?>" <?php echo $curType === $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="display:grid;gap:6px;">
                        <label for="target-scope" style="font-weight:600;font-size:14px;">Target Scope</label>
                        <?php $curScope = (string) ($_POST['target_scope'] ?? $schema['target_scope'] ?? 'page'); ?>
                        <select id="target-scope" name="target_scope" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff;">
                            <option value="page" <?php echo $curScope === 'page' ? 'selected' : ''; ?>>Specific Page / URL</option>
                            <option value="global" <?php echo $curScope === 'global' ? 'selected' : ''; ?>>Global (All Pages)</option>
                        </select>
                    </div>
                    <div style="display:grid;gap:6px;">
                        <label for="target-url" style="font-weight:600;font-size:14px;">Target URL / Slug (for Page scope)</label>
                        <input type="text" id="target-url" name="target_url" value="<?php echo htmlspecialchars((string) ($_POST['target_url'] ?? $schema['target_url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. index.php, about.php, polystyrene.php, blog/my-post" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">
                    </div>
                </div>

                <div style="display:grid;gap:6px;">
                    <label for="json-ld" style="font-weight:600;font-size:14px;">JSON-LD Code</label>
                    <textarea id="json-ld" name="json_ld" rows="12" placeholder='{"@context":"https://schema.org","@type":"LocalBusiness","name":"Veera Polypack"}' style="width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;font-family:monospace;"><?php echo htmlspecialchars((string) ($_POST['json_ld'] ?? $schema['json_ld'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div>
                    <label style="display:inline-flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" <?php echo ((int) ($_POST['is_active'] ?? $schema['is_active'] ?? 1)) === 1 ? 'checked' : ''; ?>>
                        Active (output on frontend)
                    </label>
                </div>

                <div>
                    <button type="submit" style="padding:10px 20px;background:#063d2c;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;"><?php echo $schema ? 'Update Schema' : 'Save Schema'; ?></button>
                </div>
            </form>
        </div>
    </main>
</div>
</div>
</body>
</html>
