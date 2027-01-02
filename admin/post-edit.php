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
    'focus_keyword'   => '',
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
            if ($categoryVal === '__none__') {
                $categoryVal = '';
            }
            if ($categoryVal !== '') {
                vp_blog_save_category($categoryVal);
            }
            $submitAction = trim((string) ($_POST['submit_action'] ?? ''));
            $postStatus = trim((string) ($_POST['status'] ?? 'published'));
            if ($submitAction === 'draft') {
                $postStatus = 'draft';
            } elseif ($submitAction === 'publish') {
                $postStatus = 'published';
            }
            $pubAt = trim((string) ($_POST['published_at'] ?? ''));
            if ($postStatus !== 'scheduled' || $pubAt === '') {
                $pubAt = !empty($existing['published_at']) ? (string) $existing['published_at'] : date('Y-m-d\TH:i');
            }
            $post = [
                'title'           => $title,
                'slug'            => $cleanSlug,
                'category'        => $categoryVal,
                'tags'            => trim((string) ($_POST['tags'] ?? '')),
                'author'          => trim((string) ($_POST['author'] ?? 'Veera Polypack')),
                'status'          => $postStatus,
                'published_at'    => $pubAt,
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
                'focus_keyword'   => trim((string) ($_POST['focus_keyword'] ?? '')),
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
                            <option value="__none__">-- No Category --</option>
                            <?php foreach ($categoriesList as $catOpt): if (in_array($catOpt, ['-- No Category --', '__none__'], true)) continue; ?>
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
                <h2 style="margin:0;color:#063d2c;font-family:'Outfit','Manrope',sans-serif;font-size:18px;">SEO &amp; Live Optimization</h2>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start;">
                    <div>
                        <label for="focus_keyword">Focus Keyword</label>
                        <input id="focus_keyword" name="focus_keyword" type="text" placeholder="e.g. polystyrene granules ludhiana" value="<?php echo htmlspecialchars((string) ($post['focus_keyword'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div id="seo-score-box" style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-weight:700;color:#063d2c;">
                            <span>Live SEO Score</span>
                            <span id="seo-score-badge" style="padding:2px 10px;border-radius:999px;background:#dcfce7;color:#14532d;font-size:13px;">0%</span>
                        </div>
                        <ul id="seo-checklist" style="margin:8px 0 0;padding-left:18px;font-size:12px;color:#475569;line-height:1.5;"></ul>
                    </div>
                </div>

                <div style="padding:14px 16px;border-radius:10px;background:#ffffff;border:1px solid #e2e8f0;">
                    <div style="font-size:12px;font-weight:700;color:#64748b;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.04em;">Google Search Preview</div>
                    <div id="g-preview-title" style="font-size:18px;color:#1a0dab;font-weight:500;line-height:1.3;">Post Title | Veera Polypack</div>
                    <div id="g-preview-url" style="font-size:13px;color:#006621;margin:2px 0 4px;">https://veerapolypack.com/blog/category/post-slug</div>
                    <div id="g-preview-desc" style="font-size:13px;color:#4d5156;line-height:1.45;">Add a meta description to see how this post appears in Google search results.</div>
                </div>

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

                <div id="content-stats-bar" style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;padding:10px 14px;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;font-size:13px;color:#334155;">
                    <span><strong>Words:</strong> <span id="stat-words">0</span></span>
                    <span><strong>Reading Time:</strong> <span id="stat-read">0 min</span></span>
                    <span><strong>Internal Links:</strong> <span id="stat-internal">0</span></span>
                    <span><strong>External Links:</strong> <span id="stat-external">0</span></span>
                    <span style="margin-left:auto;color:#64748b;" id="autosave-status">Auto-save ready</span>
                </div>

                <div style="position:sticky;bottom:0;z-index:20;display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:flex-end;padding:14px 18px;background:#ffffff;border-top:2px solid #84cc16;box-shadow:0 -4px 16px rgba(15,23,42,0.08);border-radius:0 0 10px 10px;">
                    <button type="submit" name="submit_action" value="draft" style="background:#f1f5f9;color:#0f172a;border:1px solid #cbd5e1;">Save Draft</button>
                    <?php if (!empty($post['slug'])): ?>
                        <a href="../blog-post.php?slug=<?php echo urlencode((string) $post['slug']); ?>" target="_blank" rel="noopener" style="padding:10px 16px;border-radius:8px;background:#ffffff;color:#063d2c;border:1px solid #063d2c;font-weight:600;text-decoration:none;">Preview &rarr;</a>
                    <?php endif; ?>
                    <button type="submit" name="submit_action" value="publish">Publish Post</button>
                </div>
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
    ClassicEditor.create(document.querySelector('#bodyHtml')).then(function (editor) {
        window.vpBlogEditor = editor;
        editor.model.document.on('change:data', function () {
            if (typeof window.vpUpdateSeoAndStats === 'function') {
                window.vpUpdateSeoAndStats();
            }
        });
        if (typeof window.vpUpdateSeoAndStats === 'function') {
            window.vpUpdateSeoAndStats();
        }
    }).catch(console.error);

    $(function () {
        $('label[for="category"]').on('click', function (e) {
            e.preventDefault();
            $('#category').select2('open');
        });
        $('#category').select2({
            tags: true,
            placeholder: 'Select or type category',
            allowClear: true,
            width: '100%'
        }).on('change select2:clear', function () {
            if (typeof window.vpUpdateSeoAndStats === 'function') {
                window.vpUpdateSeoAndStats();
            }
        }).on('select2:select', function (e) {
            if (typeof window.vpUpdateSeoAndStats === 'function') {
                window.vpUpdateSeoAndStats();
            }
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

    const addTagsFromString = (str) => {
        String(str || '').split(',').map(s => s.trim()).filter(Boolean).forEach(val => {
            if (!tagsList.includes(val)) {
                tagsList.push(val);
            }
        });
        renderTags();
        if (typeof window.vpUpdateSeoAndStats === 'function') {
            window.vpUpdateSeoAndStats();
        }
    };

    if (tagInput) {
        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTagsFromString(tagInput.value);
                tagInput.value = '';
            }
        });
        tagInput.addEventListener('paste', () => {
            setTimeout(() => {
                if (tagInput.value.includes(',')) {
                    addTagsFromString(tagInput.value);
                    tagInput.value = '';
                }
            }, 0);
        });
        tagInput.addEventListener('blur', () => {
            if (tagInput.value.trim() !== '') {
                addTagsFromString(tagInput.value);
                tagInput.value = '';
            }
        });
        renderTags();
    }
    window.vpRestoreTags = (str) => {
        if (!str) return;
        tagsList = String(str).split(',').map(s => s.trim()).filter(Boolean);
        renderTags();
    };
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
<script>
(function () {
    const form = document.querySelector('form.login-form');
    if (!form) return;

    const titleEl = document.getElementById('title');
    const slugEl = document.getElementById('slug');
    const metaTitleEl = document.getElementById('metaTitle');
    const metaDescEl = document.getElementById('metaDescription');
    const focusEl = document.getElementById('focus_keyword');
    const altEl = document.getElementById('imageAlt');
    const catEl = document.getElementById('category');
    const bodyEl = document.getElementById('bodyHtml');

    const gTitle = document.getElementById('g-preview-title');
    const gUrl = document.getElementById('g-preview-url');
    const gDesc = document.getElementById('g-preview-desc');
    const scoreBadge = document.getElementById('seo-score-badge');
    const checklistEl = document.getElementById('seo-checklist');

    const statWords = document.getElementById('stat-words');
    const statRead = document.getElementById('stat-read');
    const statInternal = document.getElementById('stat-internal');
    const statExternal = document.getElementById('stat-external');
    const autosaveEl = document.getElementById('autosave-status');

    function addCounter(input, maxRec) {
        if (!input) return null;
        const span = document.createElement('small');
        span.style.cssText = 'display:block;margin-top:4px;font-size:12px;color:#64748b;';
        input.parentNode.appendChild(span);
        const update = () => {
            const len = input.value.length;
            span.textContent = len + ' / ' + maxRec + ' characters';
            span.style.color = len > maxRec ? '#dc2626' : (len > 0 ? '#15803d' : '#64748b');
        };
        input.addEventListener('input', update);
        update();
        return update;
    }
    addCounter(metaTitleEl, 60);
    addCounter(metaDescEl, 160);

    function getBodyHtml() {
        if (window.vpBlogEditor && typeof window.vpBlogEditor.getData === 'function') {
            return window.vpBlogEditor.getData();
        }
        return bodyEl ? bodyEl.value : '';
    }

    function updateSeoAndStats() {
        const title = (titleEl ? titleEl.value.trim() : '');
        const slug = (slugEl ? slugEl.value.trim() : '') || title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        const mTitle = (metaTitleEl && metaTitleEl.value.trim()) ? metaTitleEl.value.trim() : (title || 'Post Title | Veera Polypack');
        const mDesc = (metaDescEl && metaDescEl.value.trim()) ? metaDescEl.value.trim() : 'Add a meta description to see how this post appears in Google search results.';
        const rawCat = catEl ? catEl.value.trim() : '';
        const cat = (rawCat && rawCat !== '__none__') ? rawCat.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') : '';

        if (gTitle) gTitle.textContent = mTitle;
        if (gUrl) gUrl.textContent = cat ? ('https://veerapolypack.com/blog/' + cat + '/' + (slug || 'post-slug')) : ('https://veerapolypack.com/blog/' + (slug || 'post-slug'));
        if (gDesc) gDesc.textContent = mDesc;

        const html = getBodyHtml();
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        const text = (tmp.textContent || tmp.innerText || '').trim();
        const words = text ? text.split(/\s+/).length : 0;
        const readMin = Math.max(1, Math.ceil(words / 200));

        let internal = 0, external = 0;
        tmp.querySelectorAll('a[href]').forEach(a => {
            const href = a.getAttribute('href') || '';
            if (href.startsWith('http') && !href.includes('veerapolypack.com') && !href.includes('localhost')) {
                external++;
            } else if (href !== '' && !href.startsWith('#')) {
                internal++;
            }
        });

        if (statWords) statWords.textContent = String(words);
        if (statRead) statRead.textContent = words === 0 ? '0 min' : readMin + ' min';
        if (statInternal) statInternal.textContent = String(internal);
        if (statExternal) statExternal.textContent = String(external);

        const kw = (focusEl ? focusEl.value.trim().toLowerCase() : '');
        const checks = [
            { ok: title.length >= 10, text: 'Post title is at least 10 characters' },
            { ok: words >= 300, text: 'Content has 300+ words (' + words + ' words)' },
            { ok: metaDescEl && metaDescEl.value.trim().length >= 120, text: 'Meta description is 120+ characters' },
            { ok: altEl && altEl.value.trim().length > 0, text: 'Featured image ALT text is set' },
            { ok: internal > 0, text: 'Contains at least 1 internal link' }
        ];
        if (kw) {
            checks.push({ ok: title.toLowerCase().includes(kw) || mTitle.toLowerCase().includes(kw), text: 'Focus keyword appears in Title' });
            checks.push({ ok: text.toLowerCase().includes(kw), text: 'Focus keyword appears in Content' });
        }

        const passed = checks.filter(c => c.ok).length;
        const pct = Math.round((passed / checks.length) * 100);
        if (scoreBadge) {
            scoreBadge.textContent = pct + '%';
            scoreBadge.style.background = pct >= 80 ? '#dcfce7' : (pct >= 50 ? '#fef9c3' : '#fee2e2');
            scoreBadge.style.color = pct >= 80 ? '#14532d' : (pct >= 50 ? '#854d0e' : '#991b1b');
        }
        if (checklistEl) {
            checklistEl.innerHTML = checks.map(c =>
                '<li style="color:' + (c.ok ? '#15803d' : '#b45309') + ';">' + (c.ok ? '✓ ' : '• ') + c.text + '</li>'
            ).join('');
        }
    }

    ['input', 'change'].forEach(evt => {
        form.addEventListener(evt, () => {
            dirty = true;
            updateSeoAndStats();
            saveDraftToLocal();
        });
    });

    let dirty = false;
    window.addEventListener('beforeunload', (e) => {
        if (dirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    form.addEventListener('submit', () => {
        dirty = false;
        try { localStorage.removeItem(draftKey); } catch (err) {}
    });

    const draftKey = 'vp_blog_autosave_' + (slugEl && slugEl.value ? slugEl.value : 'new');

    function saveDraftToLocal() {
        try {
            const data = {
                title: titleEl ? titleEl.value : '',
                slug: slugEl ? slugEl.value : '',
                status: document.getElementById('status') ? document.getElementById('status').value : '',
                category: catEl ? catEl.value : '',
                tags: document.getElementById('tagsHidden') ? document.getElementById('tagsHidden').value : '',
                author: document.getElementById('author') ? document.getElementById('author').value : '',
                image: document.getElementById('image') ? document.getElementById('image').value : '',
                imageAlt: altEl ? altEl.value : '',
                excerpt: document.getElementById('excerpt') ? document.getElementById('excerpt').value : '',
                focus_keyword: focusEl ? focusEl.value : '',
                metaTitle: metaTitleEl ? metaTitleEl.value : '',
                metaDescription: metaDescEl ? metaDescEl.value : '',
                canonical: document.getElementById('canonical') ? document.getElementById('canonical').value : '',
                robots: document.getElementById('robots') ? document.getElementById('robots').value : '',
                og_title: document.getElementById('og_title') ? document.getElementById('og_title').value : '',
                og_description: document.getElementById('og_description') ? document.getElementById('og_description').value : '',
                og_image: document.getElementById('og_image') ? document.getElementById('og_image').value : '',
                twitter_card: document.getElementById('twitter_card') ? document.getElementById('twitter_card').value : '',
                bodyHtml: getBodyHtml(),
                savedAt: new Date().toLocaleTimeString()
            };
            localStorage.setItem(draftKey, JSON.stringify(data));
            if (autosaveEl) autosaveEl.textContent = 'Auto-saved at ' + data.savedAt;
        } catch (err) {}
    }

    try {
        const rawDraft = localStorage.getItem(draftKey);
        if (rawDraft) {
            const d = JSON.parse(rawDraft);
            const setIfEmpty = (el, val) => { if (el && !el.value && val) el.value = val; };
            setIfEmpty(titleEl, d.title);
            setIfEmpty(slugEl, d.slug);
            if (document.getElementById('status') && d.status) document.getElementById('status').value = d.status;
            if (d.tags && typeof window.vpRestoreTags === 'function') window.vpRestoreTags(d.tags);
            if (catEl && !catEl.value && d.category) {
                catEl.value = d.category;
                setTimeout(() => {
                    if (window.jQuery && jQuery('#category').length) {
                        jQuery('#category').val(d.category).trigger('change');
                    }
                }, 150);
            }
            setIfEmpty(document.getElementById('author'), d.author);
            setIfEmpty(document.getElementById('image'), d.image);
            if (d.image && document.getElementById('imagePreview')) {
                const pImg = document.getElementById('imagePreview');
                pImg.src = '../' + d.image.replace(/^\/+/, '');
                pImg.style.display = 'block';
            }
            setIfEmpty(altEl, d.imageAlt);
            setIfEmpty(document.getElementById('excerpt'), d.excerpt);
            setIfEmpty(focusEl, d.focus_keyword);
            setIfEmpty(metaTitleEl, d.metaTitle);
            setIfEmpty(metaDescEl, d.metaDescription);
            setIfEmpty(document.getElementById('canonical'), d.canonical);
            if (document.getElementById('robots') && d.robots) document.getElementById('robots').value = d.robots;
            setIfEmpty(document.getElementById('og_title'), d.og_title);
            setIfEmpty(document.getElementById('og_description'), d.og_description);
            setIfEmpty(document.getElementById('og_image'), d.og_image);
            if (document.getElementById('twitter_card') && d.twitter_card) document.getElementById('twitter_card').value = d.twitter_card;
            if (d.bodyHtml && bodyEl && !bodyEl.value) {
                bodyEl.value = d.bodyHtml;
                const waitEditor = setInterval(() => {
                    if (window.vpBlogEditor && typeof window.vpBlogEditor.setData === 'function') {
                        if (!window.vpBlogEditor.getData()) {
                            window.vpBlogEditor.setData(d.bodyHtml);
                        }
                        clearInterval(waitEditor);
                    }
                }, 150);
            }
            if (autosaveEl && d.savedAt) autosaveEl.textContent = 'Restored draft (' + d.savedAt + ')';
        }
    } catch (err) {}

    setInterval(() => {
        if (dirty) saveDraftToLocal();
    }, 5000);

    window.vpUpdateSeoAndStats = function () {
        updateSeoAndStats();
        dirty = true;
        saveDraftToLocal();
    };
    setTimeout(updateSeoAndStats, 400);
})();
</script>
</body>
</html>
