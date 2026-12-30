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

$allowedPages = [
    'polystyrene.php',
    'expandable-polystyrene.php',
    'abs-compounds.php',
    'compounds-masterbatches.php',
    'polypropylene.php',
    'polyethylene.php',
    'supreme-petrochem.php',
    'blend-masterbatch.php',
    'ambica-corporation.php',
];

$slug = basename((string) ($_GET['page'] ?? $_POST['page'] ?? 'polystyrene.php'));
$overrides = vp_cms_all_overrides();
$isAllowed = in_array($slug, $allowedPages, true)
    || (preg_match('/^[a-z0-9\-]+\.php$/', $slug) && isset($overrides[$slug]) && is_file(__DIR__ . '/../' . $slug));

if (!$isAllowed) {
    http_response_code(404);
    exit('Page not found.');
}

// Load default $product array from the target PHP file without executing its template output
$product = [];
if ($slug === 'blend-masterbatch.php') {
    $product = [
        'title'           => 'Blend Masterbatch – Authorised Distributor | Veera Polypack',
        'metaDescription' => 'Veera Polypack is an Authorised Distributor of Blend Masterbatch, delivering tailored masterbatches, Valta engineered solutions, and Arcoiris dope-dyed fibre solutions.',
        'heroTitle'       => 'Masterbatch Business',
        'introParagraphs' => [
            'At Blend, we deliver high-performance masterbatches and compounds designed for a wide array of applications including plastic, wires & cables, Engineering Plastics, Fibre & Textiles and Bioplastics. Whether you’re working with everyday plastics or specialised engineering materials, our solutions combine durability, process-optimisation and aesthetic excellence.',
        ],
        'extraSections'   => [
            [
                'title' => 'Business Units',
                'items' => [
                    ['Tailored Masterbatches', 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered to enhance performance, durability, and design.'],
                    ['Engineered solution (Válta)', 'Valta is Blend’s dedicated Business Unit for engineering plastics, automotive, and wire & cable applications. We deliver high-performance colour and functional masterbatches engineered for demanding environments where precision, durability, and consistency matter most.'],
                    ['Dope dyed fibre solution masterbatches (Arcoiris)', 'Arcoiris is Blend’s fibre-focused business unit, providing advanced colour and additive masterbatches for yarns, fibres, and technical textiles. Our dope-dyed solutions deliver brilliant, uniform colouration, superior dispersion, and exceptional fastness across fibre types and production processes.'],
                ],
            ],
        ],
    ];
} else {
    $rawFile = file_get_contents(__DIR__ . '/../' . $slug);
    if ($rawFile !== false) {
        $stripped = preg_replace('/require\s+__DIR__\s*\.\s*[\'"]\/includes\/product-page\.php[\'"]\s*;/', '', $rawFile);
        $stripped = preg_replace('/^\s*<\?php/', '', (string) $stripped);
        eval($stripped);
    }
}

$current = vp_load_product_override($slug, $product);
$bodyHtml = $current['bodyHtml'] ?? vp_cms_default_body_html($current);
$savedMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        http_response_code(403);
        $errorMessage = 'Invalid CSRF token.';
    } else {
        $imagePath = trim((string) ($_POST['image'] ?? ''));

        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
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
            if ($slug === 'blend-masterbatch.php') {
                $rowTitles = $_POST['blend_title'] ?? [];
                $rowTexts = $_POST['blend_text'] ?? [];
                $rowImages = $_POST['blend_image'] ?? [];
                $rowAlts = $_POST['blend_alt'] ?? [];
                $savedRows = [];
                for ($i = 0; $i < count($rowTitles); $i++) {
                    $rImg = trim((string) ($rowImages[$i] ?? ''));
                    if (!empty($_FILES['blend_image_file']['name'][$i]) && ($_FILES['blend_image_file']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                        $rExt = strtolower(pathinfo((string) $_FILES['blend_image_file']['name'][$i], PATHINFO_EXTENSION));
                        if (in_array($rExt, ['webp', 'jpg', 'jpeg', 'png'], true) && @getimagesize($_FILES['blend_image_file']['tmp_name'][$i]) !== false) {
                            $rTarget = 'assets/images/distributer/blend-' . $i . '-' . time() . '.' . $rExt;
                            if (move_uploaded_file($_FILES['blend_image_file']['tmp_name'][$i], __DIR__ . '/../' . $rTarget)) {
                                $rImg = $rTarget;
                            }
                        }
                    }
                    $savedRows[] = [
                        'image' => $rImg,
                        'alt'   => trim((string) ($rowAlts[$i] ?? '')),
                        'title' => trim((string) ($rowTitles[$i] ?? '')),
                        'text'  => trim((string) ($rowTexts[$i] ?? '')),
                    ];
                }
                $bodyValue = json_encode($savedRows, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            } else {
                $bodyValue = vp_cms_sanitize_html((string) ($_POST['bodyHtml'] ?? ''));
            }

            $payload = [
                'title'           => trim((string) ($_POST['title'] ?? '')),
                'metaDescription' => trim((string) ($_POST['metaDescription'] ?? '')),
                'heroTitle'       => trim((string) ($_POST['heroTitle'] ?? '')),
                'image'           => $imagePath,
                'imageAlt'        => trim((string) ($_POST['imageAlt'] ?? '')),
                'canonical'       => trim((string) ($_POST['canonical'] ?? '')),
                'robots'          => trim((string) ($_POST['robots'] ?? 'index, follow')),
                'og_title'        => trim((string) ($_POST['og_title'] ?? '')),
                'og_description'  => trim((string) ($_POST['og_description'] ?? '')),
                'og_image'        => $ogImagePath,
                'twitter_card'    => trim((string) ($_POST['twitter_card'] ?? 'summary_large_image')),
                'bodyHtml'        => $bodyValue,
                'updated_at'      => date('c'),
            ];

            if (vp_cms_save_override($slug, $payload)) {
                $savedMessage = 'Page updated successfully!';
                $current = vp_load_product_override($slug, $product);
                $bodyHtml = $current['bodyHtml'] ?? $bodyHtml;
            } else {
                $errorMessage = 'Failed to save changes. Check directory permissions for data/.';
            }
        }
    }
}

$adminPageTitle = 'Edit ' . $slug . ' | Veera Polypack Admin';
require __DIR__ . '/includes/head.php';
?>
<div class="admin-shell">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <header class="admin-topbar">
            <span>Editing: <strong><?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?></strong></span>
            <div style="display:flex;gap:10px;align-items:center;">
                <a class="admin-btn-outline" href="../<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View Page &rarr;</a>
                <a class="admin-topbar__logout" href="pages.php">&larr; Back to Pages</a>
            </div>
        </header>
        <main class="admin-main">
            <h1>Edit Product Page</h1>
            <?php if ($savedMessage !== ''): ?>
                <p style="padding:10px 14px;border-radius:8px;background:#dcfce7;color:#14532d;font-weight:700;margin-bottom:16px;">
                    <?php echo htmlspecialchars($savedMessage, ENT_QUOTES, 'UTF-8'); ?>
                    <a href="../<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" style="margin-left:10px;color:#063d2c;">View Live Page &rarr;</a>
                </p>
            <?php endif; ?>
            <?php if ($errorMessage !== ''): ?>
                <p class="login-error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form class="admin-card login-form" method="post" action="page-edit.php?page=<?php echo urlencode($slug); ?>" enctype="multipart/form-data" style="width:100%;max-width:none;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="page" value="<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">

                <div>
                    <label for="heroTitle">Page Heading (H1)</label>
                    <input id="heroTitle" name="heroTitle" type="text" value="<?php echo htmlspecialchars((string) ($current['heroTitle'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="title">SEO Meta Title</label>
                    <input id="title" name="title" type="text" value="<?php echo htmlspecialchars((string) ($current['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="metaDescription">SEO Meta Description</label>
                    <input id="metaDescription" name="metaDescription" type="text" value="<?php echo htmlspecialchars((string) ($current['metaDescription'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div>
                    <label for="image_file">Product Image (Browse / Upload)</label>
                    <input id="image_file" name="image_file" type="file" accept="image/webp,image/jpeg,image/png">
                    <input id="image" name="image" type="text" value="<?php echo htmlspecialchars((string) ($current['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/images/products/..." style="margin-top:8px;">
                    <div style="margin-top:10px;">
                        <img id="imagePreview" src="<?php echo !empty($current['image']) ? '../' . htmlspecialchars((string) $current['image'], ENT_QUOTES, 'UTF-8') : ''; ?>" alt="Image preview" style="max-width:260px;max-height:180px;border-radius:8px;border:1px solid #d5e2dd;<?php echo empty($current['image']) ? 'display:none;' : 'display:block;'; ?>">
                    </div>
                </div>

                <div>
                    <label for="imageAlt">Image ALT Text</label>
                    <input id="imageAlt" name="imageAlt" type="text" value="<?php echo htmlspecialchars((string) ($current['imageAlt'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="canonical">Canonical URL (optional)</label>
                    <input id="canonical" name="canonical" type="text" value="<?php echo htmlspecialchars((string) ($current['canonical'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://veerapolypack.com/<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="robots">Robots Meta Directive</label>
                    <?php $currentRobots = (string) ($current['robots'] ?? 'index, follow'); ?>
                    <select id="robots" name="robots" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;">
                        <option value="index, follow" <?php echo $currentRobots === 'index, follow' ? 'selected' : ''; ?>>index, follow</option>
                        <option value="noindex, follow" <?php echo $currentRobots === 'noindex, follow' ? 'selected' : ''; ?>>noindex, follow</option>
                        <option value="index, nofollow" <?php echo $currentRobots === 'index, nofollow' ? 'selected' : ''; ?>>index, nofollow</option>
                        <option value="noindex, nofollow" <?php echo $currentRobots === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow</option>
                    </select>
                </div>

                <div>
                    <label for="og_title">Open Graph Title (optional)</label>
                    <input id="og_title" name="og_title" type="text" value="<?php echo htmlspecialchars((string) ($current['og_title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="og_description">Open Graph Description (optional)</label>
                    <input id="og_description" name="og_description" type="text" value="<?php echo htmlspecialchars((string) ($current['og_description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label for="og_image_file">Open Graph Image (Browse / Upload or URL)</label>
                    <input id="og_image_file" name="og_image_file" type="file" accept="image/webp,image/jpeg,image/png">
                    <input id="og_image" name="og_image" type="text" value="<?php echo htmlspecialchars((string) ($current['og_image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="assets/images/og/..." style="margin-top:8px;">
                    <div style="margin-top:10px;">
                        <img id="ogImagePreview" src="<?php echo !empty($current['og_image']) ? (preg_match('#^https?://#i', (string) $current['og_image']) ? htmlspecialchars((string) $current['og_image'], ENT_QUOTES, 'UTF-8') : '../' . htmlspecialchars((string) $current['og_image'], ENT_QUOTES, 'UTF-8')) : ''; ?>" alt="OG preview" style="max-width:220px;max-height:140px;border-radius:8px;border:1px solid #d5e2dd;<?php echo empty($current['og_image']) ? 'display:none;' : 'display:block;'; ?>">
                    </div>
                </div>

                <div>
                    <label for="twitter_card">Twitter/X Card Type</label>
                    <?php $currentTwitter = (string) ($current['twitter_card'] ?? 'summary_large_image'); ?>
                    <select id="twitter_card" name="twitter_card" style="width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:14.5px;">
                        <option value="summary_large_image" <?php echo $currentTwitter === 'summary_large_image' ? 'selected' : ''; ?>>summary_large_image</option>
                        <option value="summary" <?php echo $currentTwitter === 'summary' ? 'selected' : ''; ?>>summary</option>
                    </select>
                </div>

                <?php if ($slug === 'blend-masterbatch.php'): ?>
                    <?php
                    $blendRows = json_decode((string) ($current['bodyHtml'] ?? ''), true);
                    if (!is_array($blendRows) || empty($blendRows)) {
                        $blendRows = [
                            ['image' => 'assets/images/distributer/Frame-2147225124.webp', 'alt' => 'Blend Colours', 'title' => 'Tailored Masterbatches', 'text' => 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered to enhance performance, durability, and design.'],
                            ['image' => 'assets/images/distributer/va.webp', 'alt' => 'Valta', 'title' => 'Engineered solution', 'text' => 'Valta is Blend’s dedicated Business Unit for engineering plastics, automotive, and wire & cable applications. We deliver high-performance colour and functional masterbatches engineered for demanding environments where precision, durability, and consistency matter most.'],
                            ['image' => 'assets/images/distributer/acr.webp', 'alt' => 'Arcoiris', 'title' => 'Dope dyed fibre solution masterbatches', 'text' => 'Arcoiris is Blend’s fibre-focused business unit, providing advanced colour and additive masterbatches for yarns, fibres, and technical textiles. Our dope-dyed solutions deliver brilliant, uniform colouration, superior dispersion, and exceptional fastness across fibre types and production processes.'],
                        ];
                    }
                    ?>
                    <div id="blendUnitsContainer" style="display:grid;gap:14px;">
                    <?php foreach ($blendRows as $idx => $bRow): ?>
                        <div class="blend-unit-item" style="padding:16px;border:1px solid #d5e2dd;border-radius:10px;background:#f7faf8;display:grid;gap:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <strong>Business Unit #<?php echo $idx + 1; ?></strong>
                                <button type="button" onclick="this.closest('.blend-unit-item').remove()" style="padding:4px 10px;border:1px solid #b91c1c;border-radius:6px;background:#fee2e2;color:#7f1d1d;font-weight:700;cursor:pointer;">Remove</button>
                            </div>
                            <div>
                                <label>Logo Image (Browse / Upload or Path)</label>
                                <input type="file" name="blend_image_file[]" accept="image/webp,image/jpeg,image/png">
                                <input type="text" name="blend_image[]" value="<?php echo htmlspecialchars((string) ($bRow['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" style="margin-top:6px;">
                                <?php if (!empty($bRow['image'])): ?>
                                    <img src="../<?php echo htmlspecialchars((string) $bRow['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-height:70px;margin-top:8px;display:block;border-radius:6px;">
                                <?php endif; ?>
                            </div>
                            <div>
                                <label>Logo ALT Text</label>
                                <input type="text" name="blend_alt[]" value="<?php echo htmlspecialchars((string) ($bRow['alt'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div>
                                <label>Heading</label>
                                <input type="text" name="blend_title[]" value="<?php echo htmlspecialchars((string) ($bRow['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div>
                                <label>Description</label>
                                <textarea name="blend_text[]" rows="3" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;"><?php echo htmlspecialchars((string) ($bRow['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <div>
                        <button type="button" id="addBlendUnitBtn" class="admin-btn-outline" style="cursor:pointer;background:#fff;">+ Add Business Unit</button>
                    </div>
                <?php else: ?>
                    <div>
                        <label for="bodyHtml">Page Content (CKEditor)</label>
                        <textarea id="bodyHtml" name="bodyHtml" rows="14"><?php echo htmlspecialchars((string) $bodyHtml, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                <?php endif; ?>

                <button type="submit">Save Changes</button>
            </form>
        </main>
    </div>
</div>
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
    const addBlendBtn = document.getElementById('addBlendUnitBtn');
    const blendContainer = document.getElementById('blendUnitsContainer');
    if (addBlendBtn && blendContainer) {
        addBlendBtn.addEventListener('click', () => {
            const count = blendContainer.querySelectorAll('.blend-unit-item').length + 1;
            const item = document.createElement('div');
            item.className = 'blend-unit-item';
            item.style.cssText = 'padding:16px;border:1px solid #d5e2dd;border-radius:10px;background:#f7faf8;display:grid;gap:10px;';
            item.innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <strong>Business Unit #${count}</strong>
                    <button type="button" onclick="this.closest('.blend-unit-item').remove()" style="padding:4px 10px;border:1px solid #b91c1c;border-radius:6px;background:#fee2e2;color:#7f1d1d;font-weight:700;cursor:pointer;">Remove</button>
                </div>
                <div>
                    <label>Logo Image (Browse / Upload or Path)</label>
                    <input type="file" name="blend_image_file[]" accept="image/webp,image/jpeg,image/png">
                    <input type="text" name="blend_image[]" value="" placeholder="assets/images/distributer/..." style="margin-top:6px;">
                </div>
                <div>
                    <label>Logo ALT Text</label>
                    <input type="text" name="blend_alt[]" value="">
                </div>
                <div>
                    <label>Heading</label>
                    <input type="text" name="blend_title[]" value="" required>
                </div>
                <div>
                    <label>Description</label>
                    <textarea name="blend_text[]" rows="3" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;"></textarea>
                </div>
            `;
            blendContainer.appendChild(item);
        });
    }
</script>
<script>
    ClassicEditor.create(document.querySelector('#bodyHtml')).catch(console.error);

    const fileInput = document.getElementById('image_file');
    const pathInput = document.getElementById('image');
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
    if (pathInput && previewImg) {
        pathInput.addEventListener('input', () => {
            const val = pathInput.value.trim();
            if (val) {
                previewImg.src = '../' + val.replace(/^\/+/, '');
                previewImg.style.display = 'block';
            } else {
                previewImg.style.display = 'none';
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
    const addBlendBtn = document.getElementById('addBlendUnitBtn');
    const blendContainer = document.getElementById('blendUnitsContainer');
    if (addBlendBtn && blendContainer) {
        addBlendBtn.addEventListener('click', () => {
            const count = blendContainer.querySelectorAll('.blend-unit-item').length + 1;
            const item = document.createElement('div');
            item.className = 'blend-unit-item';
            item.style.cssText = 'padding:16px;border:1px solid #d5e2dd;border-radius:10px;background:#f7faf8;display:grid;gap:10px;';
            item.innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <strong>Business Unit #${count}</strong>
                    <button type="button" onclick="this.closest('.blend-unit-item').remove()" style="padding:4px 10px;border:1px solid #b91c1c;border-radius:6px;background:#fee2e2;color:#7f1d1d;font-weight:700;cursor:pointer;">Remove</button>
                </div>
                <div>
                    <label>Logo Image (Browse / Upload or Path)</label>
                    <input type="file" name="blend_image_file[]" accept="image/webp,image/jpeg,image/png">
                    <input type="text" name="blend_image[]" value="" placeholder="assets/images/distributer/..." style="margin-top:6px;">
                </div>
                <div>
                    <label>Logo ALT Text</label>
                    <input type="text" name="blend_alt[]" value="">
                </div>
                <div>
                    <label>Heading</label>
                    <input type="text" name="blend_title[]" value="" required>
                </div>
                <div>
                    <label>Description</label>
                    <textarea name="blend_text[]" rows="3" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;"></textarea>
                </div>
            `;
            blendContainer.appendChild(item);
        });
    }
</script>
</body>
</html>
