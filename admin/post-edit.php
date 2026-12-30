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

$editSlug = basename((string) ($_GET['slug'] ?? $_POST['original_slug'] ?? ''));
$existing = $editSlug !== '' ? vp_blog_find_post($editSlug) : null;

$post = $existing ?? [
    'title'           => '',
    'slug'            => '',
    'category'        => '',
    'tags'            => '',
    'author'          => 'Veera Polypack',
    'status'          => 'published',
    'published_at'    => date('Y-m-d\TH:i'),
    'image'           => '',
    'imageAlt'        => '',
    'excerpt'         => '',
    'bodyHtml'        => '',
    'metaTitle'       => '',
    'metaDescription' => '',
    'canonical'       => '',
    'robots'          => '',
    'og_title'        => '',
    'og_description'  => '',
    'og_image'        => '',
    'twitter_card'    => '',
];

$savedMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        http_response_code(403);
        $errorMessage = 'Invalid CSRF token.';
    } else {
        $title = trim((string) ($_POST['title'] ?? ''));
        $rawSlug = trim((string) ($_POST['slug'] ?? ''));
        if ($rawSlug === '') {
            $rawSlug = $title;
        }
        $cleanSlug = trim((string) preg_replace('/[^a-z0-9\-]+/', '-', strtolower($rawSlug)), '-');
        $imagePath = trim((string) ($_POST['image'] ?? ''));

        if ($title === '' || $cleanSlug === '') {
            $errorMessage = 'Please enter a valid post title and URL slug.';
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
                $targetDir = __DIR__ . '/../assets/images/blog';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $targetName)) {
                    $imagePath = 'assets/images/blog/' . $targetName;
                } else {
                    $errorMessage = 'Unable to save uploaded image.';
                }
            }
        }

        $ogImagePath = trim((string) ($_POST['og_image'] ?? ''));
        if ($errorMessage === '' && !empty($_FILES['og_image_file']['name']) && ($_FILES['og_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $ogFile = $_FILES['og_image_file'];
            $allowedExts = ['webp', 'jpg', 'jpeg', 'png'];
            $allowedMimes = ['image/webp', 'image/jpeg', 'image/png'];
            $ogExt = strtolower(pathinfo((string) $ogFile['name'], PATHINFO_EXTENSION));
            $ogFinfo = new finfo(FILEINFO_MIME_TYPE);
            $ogMime = $ogFile['tmp_name'] ? $ogFinfo->file($ogFile['tmp_name']) : '';

            if (($ogFile['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errorMessage = 'OG image upload failed.';
            } elseif (($ogFile['size'] ?? 0) > 5 * 1024 * 1024) {
                $errorMessage = 'OG image must be smaller than 5 MB.';
            } elseif (!in_array($ogExt, $allowedExts, true) || !in_array($ogMime, $allowedMimes, true) || @getimagesize($ogFile['tmp_name']) === false) {
                $errorMessage = 'Invalid OG image file. Only WebP, JPG, and PNG images are allowed.';
            } else {
                $ogBase = preg_replace('/[^a-z0-9\-]+/i', '-', pathinfo((string) $ogFile['name'], PATHINFO_FILENAME));
                $ogTargetName = trim((string) $ogBase, '-') . '-og-' . time() . '.' . $ogExt;
                $ogTargetDir = __DIR__ . '/../assets/images/og';
                if (!is_dir($ogTargetDir)) {
                    mkdir($ogTargetDir, 0755, true);
                }
                if (move_uploaded_file($ogFile['tmp_name'], $ogTargetDir . '/' . $ogTargetName)) {
                    $ogImagePath = 'assets/images/og/' . $ogTargetName;
                } else {
                    $errorMessage = 'Unable to save uploaded OG image.';
                }
            }
        }

        if ($errorMessage === '') {
            $categoryVal = trim((string) ($_POST['category'] ?? ''));
            if ($categoryVal !== '') {
                vp_blog_save_category($categoryVal);
            }
            $post = [
                'title'           => $title,
                'slug'            => $cleanSlug,
                'category'        => $categoryVal,
                'tags'            => trim((string) ($_POST['tags'] ?? '')),
                'author'          => trim((string) ($_POST['author'] ?? 'Veera Polypack')),
                'status'          => trim((string) ($_POST['status'] ?? 'published')),
                'published_at'    => !empty($existing['published_at']) ? (string) $existing['published_at'] : date('Y-m-d\TH:i'),
                'image'           => $imagePath,
                'imageAlt'        => trim((string) ($_POST['imageAlt'] ?? '')),
                'excerpt'         => trim((string) ($_POST['excerpt'] ?? '')),
                'bodyHtml'        => vp_cms_sanitize_html((string) ($_POST['bodyHtml'] ?? '')),
                'metaTitle'       => trim((string) ($_POST['metaTitle'] ?? '')),
                'metaDescription' => trim((string) ($_POST['metaDescription'] ?? '')),
                'canonical'       => trim((string) ($_POST['canonical'] ?? '')),
                'robots'          => trim((string) ($_POST['robots'] ?? '')),
                'og_title'        => trim((string) ($_POST['og_title'] ?? '')),
                'og_description'  => trim((string) ($_POST['og_description'] ?? '')),
                'og_image'        => $ogImagePath,
                'twitter_card'    => trim((string) ($_POST['twitter_card'] ?? '')),
                'updated_at'      => date('c'),
            ];

            if (vp_blog_save_post($cleanSlug, $post)) {
                $editSlug = $cleanSlug;
                $savedMessage = 'Blog post saved!';
            } else {
                $errorMessage = 'Failed to save blog post.';
            }
        }
    }
}

$categoriesList = vp_blog_all_categories();
$adminPageTitle = ($editSlug !== '' ? 'Edit Post' : 'New Post') . ' | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<div class="admin-shell">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <header class="admin-topbar">
            <span><?php echo $editSlug !== '' ? 'Editing Post: <strong>' . htmlspecialchars($editSlug, ENT_QUOTES, 'UTF-8') . '</strong>' : 'Create New Blog Post'; ?></span>
            <div style="display:flex;gap:10px;align-items:center;">
                <?php if ($editSlug !== ''): ?>
                    <a class="admin-btn-outline" href="../blog-post.php?slug=<?php echo urlencode($editSlug); ?>" target="_blank" rel="noopener">View Post &rarr;</a>
                <?php endif; ?>
                <a class="admin-topbar__logout" href="posts.php">&larr; All Posts</a>
            </div>
        </header>
        <main class="admin-main">
            <h1><?php echo $editSlug !== '' ? 'Edit Blog Post' : 'Create New Blog Post'; ?></h1>
            <?php if ($savedMessage !== ''): ?>
                <p style="padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;margin-bottom:16px;">
                    <?php echo htmlspecialchars($savedMessage, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>
            <?php if ($errorMessage !== ''): ?>
                <p class="login-error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form class="admin-card login-form" method="post" action="post-edit.php<?php echo $editSlug !== '' ? '?slug=' . urlencode($editSlug) : ''; ?>" enctype="multipart/form-data" style="width:100%;max-width:none;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="original_slug" value="<?php echo htmlspecialchars($editSlug, ENT_QUOTES, 'UTF-8'); ?>">

                <div>
                    <label for="title">Post Title</label>
                    <input id="title" name="title" type="text" value="<?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="slug">URL Slug (auto-generated if blank)</label>
                    <input id="slug" name="slug" type="text" value="<?php echo htmlspecialchars((string) ($post['slug'] ?: $editSlug), ENT_QUOTES, 'UTF-8'); ?>" placeholder="my-blog-post">
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;">
                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;">
                            <option value="published" <?php echo ($post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                            <option value="draft" <?php echo ($post['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                    <div>
                        <label for="category">Category (Select or Type + Enter)</label>
                        <select id="category" name="category" style="width:100%;">
                            <option value="">Select Category</option>
                            <?php foreach ($categoriesList as $catOpt): ?>
                                <option value="<?php echo htmlspecialchars($catOpt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo strcasecmp((string) ($post['category'] ?? ''), $catOpt) === 0 ? 'selected' : ''; ?>><?php echo htmlspecialchars($catOpt, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="author">Author</label>
                        <input id="author" name="author" type="text" value="<?php echo htmlspecialchars((string) $post['author'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <div>
                    <label for="tagInput">Tags (Type &amp; press Enter)</label>
                    <input type="hidden" id="tagsHidden" name="tags" value="<?php echo htmlspecialchars((string) $post['tags'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div id="tagChipsWrap" style="display:flex;flex-wrap:wrap;gap:6px;padding:8px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;align-items:center;">
                        <div id="tagChips" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
                        <input id="tagInput" type="text" placeholder="Add tag and press Enter..." style="border:0;outline:0;flex:1;min-width:140px;padding:4px;">
                    </div>
                </div>

                <div>
                    <label for="image_file">Featured Image (Browse / Upload)</label>
                    <input id="image_file" name="image_file" type="file" accept="image/webp,image/jpeg,image/png">
                    <input id="image" name="image" type="text" value="<?php echo htmlspecialchars((string) $post['image'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/images/blog/..." style="margin-top:8px;">
                    <div style="margin-top:10px;">
                        <img id="imagePreview" src="<?php echo !empty($post['image']) ? '../' . htmlspecialchars((string) $post['image'], ENT_QUOTES, 'UTF-8') : ''; ?>" alt="Preview" style="max-width:260px;max-height:180px;border-radius:8px;border:1px solid #d5e2dd;<?php echo empty($post['image']) ? 'display:none;' : 'display:block;'; ?>">
                    </div>
                </div>

                <div>
                    <label for="imageAlt">Featured Image ALT Text</label>
                    <input id="imageAlt" name="imageAlt" type="text" value="<?php echo htmlspecialchars((string) $post['imageAlt'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="excerpt">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" rows="3" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;"><?php echo htmlspecialchars((string) $post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div>
                    <label for="bodyHtml">Post Content (CKEditor)</label>
                    <textarea id="bodyHtml" name="bodyHtml" rows="14"><?php echo htmlspecialchars((string) $post['bodyHtml'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <hr style="border:0;border-top:1px solid #d5e2dd;margin:8px 0;">
                <h2 style="margin:0;color:#063d2c;font-family:'Outfit','Manrope',sans-serif;font-size:18px;">SEO Settings (Optional)</h2>

                <div>
                    <label for="metaTitle">SEO Meta Title</label>
                    <input id="metaTitle" name="metaTitle" type="text" value="<?php echo htmlspecialchars((string) $post['metaTitle'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="metaDescription">SEO Meta Description</label>
                    <input id="metaDescription" name="metaDescription" type="text" value="<?php echo htmlspecialchars((string) $post['metaDescription'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="canonical">Canonical URL</label>
                    <input id="canonical" name="canonical" type="text" value="<?php echo htmlspecialchars((string) $post['canonical'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="robots">Robots Meta Directive</label>
                    <select id="robots" name="robots" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;">
                        <option value="" <?php echo ($post['robots'] ?? '') === '' ? 'selected' : ''; ?>>Default (Not set)</option>
                        <option value="index, follow" <?php echo ($post['robots'] ?? '') === 'index, follow' ? 'selected' : ''; ?>>index, follow</option>
                        <option value="noindex, follow" <?php echo ($post['robots'] ?? '') === 'noindex, follow' ? 'selected' : ''; ?>>noindex, follow</option>
                        <option value="noindex, nofollow" <?php echo ($post['robots'] ?? '') === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow</option>
                    </select>
                </div>

                <div>
                    <label for="og_title">Open Graph Title (optional)</label>
                    <input id="og_title" name="og_title" type="text" value="<?php echo htmlspecialchars((string) $post['og_title'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="og_description">Open Graph Description (optional)</label>
                    <input id="og_description" name="og_description" type="text" value="<?php echo htmlspecialchars((string) $post['og_description'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="og_image_file">Open Graph Image (Browse / Upload or URL)</label>
                    <input id="og_image_file" name="og_image_file" type="file" accept="image/webp,image/jpeg,image/png">
                    <input id="og_image" name="og_image" type="text" value="<?php echo htmlspecialchars((string) $post['og_image'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/images/og/..." style="margin-top:8px;">
                    <div style="margin-top:10px;">
                        <img id="ogImagePreview" src="<?php echo !empty($post['og_image']) ? (preg_match('#^https?://#i', (string) $post['og_image']) ? htmlspecialchars((string) $post['og_image'], ENT_QUOTES, 'UTF-8') : '../' . htmlspecialchars((string) $post['og_image'], ENT_QUOTES, 'UTF-8')) : ''; ?>" alt="OG preview" style="max-width:220px;max-height:140px;border-radius:8px;border:1px solid #d5e2dd;<?php echo empty($post['og_image']) ? 'display:none;' : 'display:block;'; ?>">
                    </div>
                </div>
                <div>
                    <label for="twitter_card">Twitter/X Card Type</label>
                    <select id="twitter_card" name="twitter_card" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;">
                        <option value="" <?php echo ($post['twitter_card'] ?? '') === '' ? 'selected' : ''; ?>>Default (Not set)</option>
                        <option value="summary_large_image" <?php echo ($post['twitter_card'] ?? '') === 'summary_large_image' ? 'selected' : ''; ?>>summary_large_image</option>
                        <option value="summary" <?php echo ($post['twitter_card'] ?? '') === 'summary' ? 'selected' : ''; ?>>summary</option>
                    </select>
                </div>

                <button type="submit">Save Post</button>
            </form>
        </main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js">    const ogFileInput = document.getElementById('og_image_file');
    const ogPreviewImg = document.getElementById('ogImagePreview');
    if (ogFileInput && ogPreviewImg) {
        ogFileInput.addEventListener('change', () => {
            const file = ogFileInput.files && ogFileInput.files[0];
            if (file) {
                ogPreviewImg.src = URL.createObjectURL(file);
                ogPreviewImg.style.display = 'block';
            }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js">    const ogFileInput = document.getElementById('og_image_file');
    const ogPreviewImg = document.getElementById('ogImagePreview');
    if (ogFileInput && ogPreviewImg) {
        ogFileInput.addEventListener('change', () => {
            const file = ogFileInput.files && ogFileInput.files[0];
            if (file) {
                ogPreviewImg.src = URL.createObjectURL(file);
                ogPreviewImg.style.display = 'block';
            }
        });
    }
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js">    const ogFileInput = document.getElementById('og_image_file');
    const ogPreviewImg = document.getElementById('ogImagePreview');
    if (ogFileInput && ogPreviewImg) {
        ogFileInput.addEventListener('change', () => {
            const file = ogFileInput.files && ogFileInput.files[0];
            if (file) {
                ogPreviewImg.src = URL.createObjectURL(file);
                ogPreviewImg.style.display = 'block';
            }
        });
    }
</script>
<script>
    ClassicEditor.create(document.querySelector('#bodyHtml')).catch(console.error);

    $(function () {
        $('#category').select2({
            tags: true,
            placeholder: 'Select or type category',
            allowClear: true,
            width: '100%'
        }).on('select2:select', function (e) {
            const val = (e.params && e.params.data && e.params.data.text) ? e.params.data.text.trim() : '';
            if (!val) return;
            const fd = new FormData();
            fd.append('csrf_token', '<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>');
            fd.append('action', 'add');
            fd.append('ajax', '1');
            fd.append('category_name', val);
            fetch('categories.php', { method: 'POST', body: fd }).catch(console.error);
        });
    });

    const tagsHidden = document.getElementById('tagsHidden');
    const tagChips = document.getElementById('tagChips');
    const tagInput = document.getElementById('tagInput');
    let tagsList = (tagsHidden.value || '').split(',').map(s => s.trim()).filter(Boolean);

    const renderTags = () => {
        tagChips.innerHTML = '';
        tagsList.forEach((tag, idx) => {
            const chip = document.createElement('span');
            chip.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#e5ece8;color:#063d2c;font-size:12.5px;font-weight:700;';
            chip.textContent = tag;
            const rm = document.createElement('button');
            rm.type = 'button';
            rm.textContent = '×';
            rm.style.cssText = 'border:0;background:transparent;color:#7f1d1d;font-weight:800;cursor:pointer;padding:0;font-size:14px;line-height:1;';
            rm.addEventListener('click', () => {
                tagsList.splice(idx, 1);
                renderTags();
            });
            chip.appendChild(rm);
            tagChips.appendChild(chip);
        });
        tagsHidden.value = tagsList.join(', ');
    };

    if (tagInput) {
        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const val = tagInput.value.trim();
                if (val && !tagsList.includes(val)) {
                    tagsList.push(val);
                    renderTags();
                }
                tagInput.value = '';
            }
        });
        renderTags();
    }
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
    const ogFileInput = document.getElementById('og_image_file');
    const ogPreviewImg = document.getElementById('ogImagePreview');
    if (ogFileInput && ogPreviewImg) {
        ogFileInput.addEventListener('change', () => {
            const file = ogFileInput.files && ogFileInput.files[0];
            if (file) {
                ogPreviewImg.src = URL.createObjectURL(file);
                ogPreviewImg.style.display = 'block';
            }
        });
    }
</script>
</body>
</html>
