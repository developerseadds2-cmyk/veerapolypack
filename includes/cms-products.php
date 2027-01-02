<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (!function_exists('vp_cms_sanitize_html')) {
    function vp_cms_sanitize_html(string $html): string
    {
        $allowed = '<p><h2><h3><h4><ul><ol><li><strong><b><em><i><a><br><table><thead><tbody><tr><th><td><blockquote>';
        $clean = strip_tags($html, $allowed);
        $clean = (string) preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = (string) preg_replace('/href\s*=\s*(?:"javascript:[^"]*"|\'javascript:[^\']*\')/i', 'href="#"', $clean);
        return trim($clean);
    }
}

if (!function_exists('vp_cms_all_overrides')) {
    function vp_cms_all_overrides(): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        $rows = $pdo->query("SELECT * FROM product_pages ORDER BY sort_order ASC, slug ASC")->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[$row['slug']] = [
                'title'           => $row['title'],
                'metaDescription' => $row['meta_description'],
                'heroTitle'       => $row['hero_title'],
                'image'           => $row['image'],
                'imageAlt'        => $row['image_alt'],
                'canonical'       => $row['canonical'],
                'robots'          => $row['robots'],
                'og_title'        => $row['og_title'],
                'og_description'  => $row['og_description'],
                'og_image'        => $row['og_image'],
                'twitter_card'    => $row['twitter_card'],
                'bodyHtml'        => $row['body_html'],
                'home_title'      => $row['home_title'] ?? '',
                'home_description'=> $row['home_description'] ?? '',
                'home_image'      => $row['home_image'] ?? '',
                'show_on_home'    => (int) ($row['show_on_home'] ?? 1),
                'page_type'       => $row['page_type'] ?? 'product',
                'updated_at'      => $row['updated_at'],
            ];
        }
        return $out;
    }
}

if (!function_exists('vp_cms_save_override')) {
    function vp_cms_save_override(string $slug, array $data): bool
    {
        $pdo = vp_db();
        if (!$pdo) {
            return false;
        }
        $stmt = $pdo->prepare('
            INSERT INTO product_pages
                (slug, title, meta_description, hero_title, image, image_alt, canonical, robots, og_title, og_description, og_image, twitter_card, body_html)
            VALUES
                (:slug, :title, :meta_description, :hero_title, :image, :image_alt, :canonical, :robots, :og_title, :og_description, :og_image, :twitter_card, :body_html)
            ON DUPLICATE KEY UPDATE
                title = VALUES(title),
                meta_description = VALUES(meta_description),
                hero_title = VALUES(hero_title),
                image = VALUES(image),
                image_alt = VALUES(image_alt),
                canonical = VALUES(canonical),
                robots = VALUES(robots),
                og_title = VALUES(og_title),
                og_description = VALUES(og_description),
                og_image = VALUES(og_image),
                twitter_card = VALUES(twitter_card),
                body_html = VALUES(body_html)
        ');
        return $stmt->execute([
            ':slug'             => $slug,
            ':title'            => (string) ($data['title'] ?? ''),
            ':meta_description' => (string) ($data['metaDescription'] ?? ''),
            ':hero_title'       => (string) ($data['heroTitle'] ?? ''),
            ':image'            => (string) ($data['image'] ?? ''),
            ':image_alt'        => (string) ($data['imageAlt'] ?? ''),
            ':canonical'        => (string) ($data['canonical'] ?? ''),
            ':robots'           => (string) ($data['robots'] ?? ''),
            ':og_title'         => (string) ($data['og_title'] ?? ''),
            ':og_description'   => (string) ($data['og_description'] ?? ''),
            ':og_image'         => (string) ($data['og_image'] ?? ''),
            ':twitter_card'     => (string) ($data['twitter_card'] ?? ''),
            ':body_html'        => (string) ($data['bodyHtml'] ?? ''),
        ]);
    }
}

if (!function_exists('vp_load_product_override')) {
    function vp_load_product_override(string $slug, array $defaultProduct): array
    {
        $all = vp_cms_all_overrides();
        if (empty($all[$slug]) || !is_array($all[$slug])) {
            return $defaultProduct;
        }
        $ov = $all[$slug];
        foreach (['title', 'metaDescription', 'heroTitle', 'image', 'imageAlt', 'canonical', 'robots', 'og_title', 'og_description', 'og_image', 'twitter_card'] as $field) {
            if (isset($ov[$field]) && trim((string) $ov[$field]) !== '') {
                $defaultProduct[$field] = trim((string) $ov[$field]);
            }
        }
        if (isset($ov['bodyHtml']) && trim((string) $ov['bodyHtml']) !== '') {
            $defaultProduct['bodyHtml'] = vp_cms_sanitize_html((string) $ov['bodyHtml']);
        }
        return $defaultProduct;
    }
}

if (!function_exists('vp_cms_default_body_html')) {
    function vp_cms_default_body_html(array $product): string
    {
        $parts = [];
        if (!empty($product['introHeading'])) {
            $parts[] = '<p><strong>' . htmlspecialchars((string) $product['introHeading'], ENT_QUOTES, 'UTF-8') . '</strong></p>';
        }
        foreach ($product['introParagraphs'] ?? [] as $p) {
            $parts[] = '<p>' . htmlspecialchars((string) $p, ENT_QUOTES, 'UTF-8') . '</p>';
        }
        if (!empty($product['highlights'])) {
            $parts[] = '<ul>';
            foreach ($product['highlights'] as $h) {
                $parts[] = '<li>' . htmlspecialchars((string) $h, ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $parts[] = '</ul>';
        }
        if (!empty($product['whyItems'])) {
            $parts[] = '<h2>' . htmlspecialchars((string) ($product['whyTitle'] ?? 'Why Choose Us'), ENT_QUOTES, 'UTF-8') . '</h2>';
            if (!empty($product['whyLead'])) {
                $parts[] = '<p>' . htmlspecialchars((string) $product['whyLead'], ENT_QUOTES, 'UTF-8') . '</p>';
            }
            $parts[] = '<ul>';
            foreach ($product['whyItems'] as $item) {
                $parts[] = '<li><strong>' . htmlspecialchars((string) $item[0], ENT_QUOTES, 'UTF-8') . ':</strong> ' . htmlspecialchars((string) $item[1], ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $parts[] = '</ul>';
        }
        if (!empty($product['industries'])) {
            $parts[] = '<h2>' . htmlspecialchars((string) ($product['industriesTitle'] ?? 'Industries'), ENT_QUOTES, 'UTF-8') . '</h2>';
            if (!empty($product['industriesLead'])) {
                $parts[] = '<p>' . htmlspecialchars((string) $product['industriesLead'], ENT_QUOTES, 'UTF-8') . '</p>';
            }
            $parts[] = '<ul>';
            foreach ($product['industries'] as $ind) {
                $parts[] = '<li><strong>' . htmlspecialchars((string) $ind[0], ENT_QUOTES, 'UTF-8') . ':</strong> ' . htmlspecialchars((string) $ind[1], ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $parts[] = '</ul>';
        }
        foreach ($product['extraSections'] ?? [] as $sec) {
            $parts[] = '<h2>' . htmlspecialchars((string) $sec['title'], ENT_QUOTES, 'UTF-8') . '</h2>';
            if (!empty($sec['lead'])) {
                $parts[] = '<p>' . htmlspecialchars((string) $sec['lead'], ENT_QUOTES, 'UTF-8') . '</p>';
            }
            $parts[] = '<ul>';
            foreach ($sec['items'] ?? [] as $item) {
                $parts[] = '<li><strong>' . htmlspecialchars((string) $item[0], ENT_QUOTES, 'UTF-8') . ':</strong> ' . htmlspecialchars((string) $item[1], ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $parts[] = '</ul>';
        }
        return implode("\n", $parts);
    }
}

if (!function_exists('vp_cms_product_nav_links')) {
    function vp_cms_product_nav_links(): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        $rows = $pdo->query("SELECT slug, nav_label, hero_title, title FROM product_pages WHERE page_type = 'product' ORDER BY sort_order ASC, slug ASC")->fetchAll();
        $links = [];
        foreach ($rows as $row) {
            $slug = (string) ($row['slug'] ?? '');
            if ($slug === '' || !is_file(__DIR__ . '/../' . $slug)) {
                continue;
            }
            $label = trim((string) ($row['nav_label'] ?? ''));
            if ($label === '') {
                $label = trim((string) ($row['hero_title'] ?? ''));
            }
            if ($label === '') {
                $label = trim((string) ($row['title'] ?? $slug));
            }
            $links[] = [
                'label' => $label,
                'href'  => $slug,
            ];
        }
        return $links;
    }
}

if (!function_exists('vp_cms_delete_page')) {
    function vp_cms_delete_page(string $slug, string $deletedBy = 'admin'): bool
    {
        $slug = basename($slug);
        if (!preg_match('/^[a-z0-9\-]+\.php$/', $slug)) {
            return false;
        }
        $coreProtected = ['index.php', 'about.php', 'gallery.php', 'contact.php', 'blend-masterbatch.php'];
        if (in_array($slug, $coreProtected, true)) {
            return false;
        }

        $pdo = vp_db();
        $all = vp_cms_all_overrides();
        $filePath = __DIR__ . '/../' . $slug;
        $rawPhp = is_file($filePath) ? (string) file_get_contents($filePath) : '';

        if ($pdo) {
            $logStmt = $pdo->prepare('INSERT INTO deleted_logs (entity_type, slug, deleted_by, ip_address, payload_json) VALUES (:t, :s, :u, :ip, :p)');
            $logStmt->execute([
                ':t'  => 'page',
                ':s'  => $slug,
                ':u'  => $deletedBy,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ':p'  => json_encode(['cms_data' => $all[$slug] ?? null, 'php_source' => $rawPhp], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]);
            $delStmt = $pdo->prepare('DELETE FROM product_pages WHERE slug = :s');
            $delStmt->execute([':s' => $slug]);
        }

        if (is_file($filePath)) {
            return @unlink($filePath);
        }
        return true;
    }
}

if (!function_exists('vp_cms_distributor_nav_links')) {
    function vp_cms_distributor_nav_links(): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        $rows = $pdo->query("SELECT slug, nav_label, hero_title, title FROM product_pages WHERE page_type = 'distributor' ORDER BY sort_order ASC, slug ASC")->fetchAll();
        $links = [];
        foreach ($rows as $row) {
            $slug = (string) ($row['slug'] ?? '');
            if ($slug === '' || !is_file(__DIR__ . '/../' . $slug)) {
                continue;
            }
            $label = trim((string) ($row['nav_label'] ?? ''));
            if ($label === '') {
                $label = trim((string) ($row['hero_title'] ?? ''));
            }
            if ($label === '') {
                $label = trim((string) ($row['title'] ?? $slug));
            }
            $links[] = [
                'label' => $label,
                'href'  => $slug,
            ];
        }
        return $links;
    }
}
