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

$errorMessage = '';
$slugInput = '';
$heroTitle = '';
$title = '';
$metaDescription = '';
$imagePath = '';
$imageAlt = '';
$bodyHtml = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        http_response_code(403);
        $errorMessage = 'Invalid CSRF token.';
    } else {
        $rawSlug = strtolower(trim((string) ($_POST['slug'] ?? '')));
        $rawSlug = preg_replace('/\.php$/i', '', $rawSlug);
        $cleanSlug = trim((string) preg_replace('/[^a-z0-9\-]+/', '-', $rawSlug), '-');
        $slugInput = $cleanSlug;
        $heroTitle = trim((string) ($_POST['heroTitle'] ?? ''));
        $title = trim((string) ($_POST['title'] ?? ''));
        $metaDescription = trim((string) ($_POST['metaDescription'] ?? ''));
        $imagePath = trim((string) ($_POST['image'] ?? ''));
        $imageAlt = trim((string) ($_POST['imageAlt'] ?? ''));
        $bodyHtml = vp_cms_sanitize_html((string) ($_POST['bodyHtml'] ?? ''));

        if ($cleanSlug === '') {
            $errorMessage = 'Please enter a valid URL slug (letters, numbers, hyphens).';
        } else {
            $filename = $cleanSlug . '.php';
            $targetFile = __DIR__ . '/../' . $filename;
            if (is_file($targetFile)) {
                $errorMessage = 'A page with this slug already exists.';
            }
        }

        if ($errorMessage === '' && !empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['image_file'];
            $allowedExts = ['webp', 'jpg', 'jpeg', 'png'];
            $allowedMimes = ['image/webp', 'image/jpeg', 'image/png'];
            $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $file['tmp_name'] ? $finfo->file($file['tmp_name']) : '';

            if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errorMessage = 'Image upload failed.';
            } elseif (($file['size'] ?? 0) > 5 * 1024 * 1024) {
                $errorMessage = 'Image must be smaller than 5 MB.';
            } elseif (!in_array($ext, $allowedExts, true) || !in_array($mime, $allowedMimes, true) || @getimagesize($file['tmp_name']) === false) {
                $errorMessage = 'Invalid image file. Only WebP, JPG, and PNG images are allowed.';
            } else {
                $safeBase = preg_replace('/[^a-z0-9\-]+/i', '-', pathinfo((string) $file['name'], PATHINFO_FILENAME));
                $targetName = trim((string) $safeBase, '-') . '-' . time() . '.' . $ext;
                $targetDir = __DIR__ . '/../assets/images/products';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $targetName)) {
                    $imagePath = 'assets/images/products/' . $targetName;
                } else {
                    $errorMessage = 'Unable to save uploaded image.';
                }
            }
        }

        if ($errorMessage === '') {
            $phpStub = "<?php\n\$product = [\n"
                . "    'title' => " . var_export($title, true) . ",\n"
                . "    'metaDescription' => " . var_export($metaDescription, true) . ",\n"
                . "    'eyebrow' => 'Our Products',\n"
                . "    'heroTitle' => " . var_export($heroTitle, true) . ",\n"
                . "    'image' => " . var_export($imagePath, true) . ",\n"
                . "    'imageAlt' => " . var_export($imageAlt !== '' ? $imageAlt : $heroTitle, true) . ",\n"
                . "    'introParagraphs' => [],\n"
                . "];\n\nrequire __DIR__ . '/includes/product-page.php';\n";

            if (file_put_contents($targetFile, $phpStub) !== false) {
                vp_cms_save_override($filename, [
                    'title'           => $title,
                    'metaDescription' => $metaDescription,
                    'heroTitle'       => $heroTitle,
                    'image'           => $imagePath,
                    'imageAlt'        => $imageAlt !== '' ? $imageAlt : $heroTitle,
                    'bodyHtml'        => $bodyHtml,
                    'updated_at'      => date('c'),
                ]);
                header('Location: page-edit.php?page=' . urlencode($filename));
                exit;
            } else {
                $errorMessage = 'Unable to create page file.';
            }
        }
    }
}

$adminPageTitle = 'Create New Page | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <header class="admin-topbar">
            <span>Create New Product Page</span>
            <a class="admin-topbar__logout" href="pages.php">&larr; Back to Pages</a>
        </header>
        <main class="admin-main">
            <h1>Create New Page</h1>
            <?php if ($errorMessage !== ''): ?>
                <p class="login-error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form class="admin-card login-form" method="post" action="page-create.php" enctype="multipart/form-data" style="width:100%;max-width:none;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <div>
                    <label for="slug">URL Slug (e.g. nylon-granules)</label>
                    <input id="slug" name="slug" type="text" value="<?php echo htmlspecialchars($slugInput, ENT_QUOTES, 'UTF-8'); ?>" placeholder="nylon-granules" required>
                </div>

                <div>
                    <label for="heroTitle">Page Heading (H1)</label>
                    <input id="heroTitle" name="heroTitle" type="text" value="<?php echo htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="title">SEO Meta Title</label>
                    <input id="title" name="title" type="text" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="metaDescription">SEO Meta Description</label>
                    <input id="metaDescription" name="metaDescription" type="text" value="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="image_file">Product Image (Browse / Upload)</label>
                    <input id="image_file" name="image_file" type="file" accept="image/webp,image/jpeg,image/png">
                    <input id="image" name="image" type="text" value="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/images/products/..." style="margin-top:8px;">
                    <div style="margin-top:10px;">
                        <img id="imagePreview" src="" alt="Image preview" style="max-width:260px;max-height:180px;border-radius:8px;border:1px solid #d5e2dd;display:none;">
                    </div>
                </div>

                <div>
                    <label for="imageAlt">Image ALT Text</label>
                    <input id="imageAlt" name="imageAlt" type="text" value="<?php echo htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="bodyHtml">Page Content (CKEditor)</label>
                    <textarea id="bodyHtml" name="bodyHtml" rows="14"><?php echo htmlspecialchars($bodyHtml, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <button type="submit">Create Page</button>
            </form>
        </main>
    </div>
</div>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create(document.querySelector('#bodyHtml')).catch(console.error);
    const fileInput = document.getElementById('image_file');
    const previewImg = document.getElementById('imagePreview');
    if (fileInput && previewImg) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files && fileInput.files[0];
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.style.display = 'block';
            }
        });
    }
</script>
</body>
</html>
