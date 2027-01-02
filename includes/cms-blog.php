<?php
declare(strict_types=1);

require_once __DIR__ . '/cms-products.php';

if (!function_exists('vp_blog_row_to_array')) {
    function vp_blog_row_to_array(array $row): array
    {
        return [
            'title'           => $row['title'],
            'slug'            => $row['slug'],
            'category'        => $row['category'],
            'tags'            => $row['tags'],
            'author'          => $row['author'],
            'status'          => $row['status'],
            'published_at'    => $row['published_at'],
            'image'           => $row['image'],
            'imageAlt'        => $row['image_alt'],
            'excerpt'         => $row['excerpt'],
            'bodyHtml'        => $row['body_html'],
            'metaTitle'       => $row['meta_title'],
            'metaDescription' => $row['meta_description'],
            'canonical'       => $row['canonical'],
            'robots'          => $row['robots'],
            'focus_keyword'   => $row['focus_keyword'] ?? '',
            'og_title'        => $row['og_title'],
            'og_description'  => $row['og_description'],
            'og_image'        => $row['og_image'],
            'twitter_card'    => $row['twitter_card'],
            'updated_at'      => $row['updated_at'],
        ];
    }
}

if (!function_exists('vp_blog_all_posts')) {
    function vp_blog_all_posts(): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        $rows = $pdo->query('SELECT * FROM blog_posts ORDER BY published_at DESC')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[$row['slug']] = vp_blog_row_to_array($row);
        }
        return $out;
    }
}

if (!function_exists('vp_blog_published_posts')) {
    function vp_blog_published_posts(?string $category = null): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        if ($category !== null && $category !== '') {
            $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE status = "published" AND LOWER(category) = LOWER(:cat) ORDER BY published_at DESC');
            $stmt->execute([':cat' => $category]);
        } else {
            $stmt = $pdo->query('SELECT * FROM blog_posts WHERE status = "published" ORDER BY published_at DESC');
        }
        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $out[$row['slug']] = vp_blog_row_to_array($row);
        }
        return $out;
    }
}

if (!function_exists('vp_blog_find_post')) {
    function vp_blog_find_post(string $slug): ?array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return null;
        }
        $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ? vp_blog_row_to_array($row) : null;
    }
}

if (!function_exists('vp_blog_save_post')) {
    function vp_blog_save_post(string $slug, array $post): bool
    {
        $pdo = vp_db();
        if (!$pdo) {
            return false;
        }
        $pubAt = str_replace('T', ' ', (string) ($post['published_at'] ?? date('Y-m-d H:i:s')));
        $stmt = $pdo->prepare('
            INSERT INTO blog_posts
                (slug, title, category, tags, author, status, published_at, image, image_alt, excerpt, body_html, meta_title, meta_description, canonical, robots, og_title, og_description, og_image, twitter_card, focus_keyword)
            VALUES
                (:slug, :title, :category, :tags, :author, :status, :published_at, :image, :image_alt, :excerpt, :body_html, :meta_title, :meta_description, :canonical, :robots, :og_title, :og_description, :og_image, :twitter_card, :focus_keyword)
            ON DUPLICATE KEY UPDATE
                title = VALUES(title),
                category = VALUES(category),
                tags = VALUES(tags),
                author = VALUES(author),
                status = VALUES(status),
                image = VALUES(image),
                image_alt = VALUES(image_alt),
                excerpt = VALUES(excerpt),
                body_html = VALUES(body_html),
                meta_title = VALUES(meta_title),
                meta_description = VALUES(meta_description),
                canonical = VALUES(canonical),
                robots = VALUES(robots),
                og_title = VALUES(og_title),
                og_description = VALUES(og_description),
                og_image = VALUES(og_image),
                twitter_card = VALUES(twitter_card),
                focus_keyword = VALUES(focus_keyword)
        ');
        return $stmt->execute([
            ':slug'             => $slug,
            ':title'            => (string) ($post['title'] ?? ''),
            ':category'         => (string) ($post['category'] ?? ''),
            ':tags'             => (string) ($post['tags'] ?? ''),
            ':author'           => (string) ($post['author'] ?? 'Veera Polypack'),
            ':status'           => (string) ($post['status'] ?? 'published'),
            ':published_at'     => $pubAt,
            ':image'            => (string) ($post['image'] ?? ''),
            ':image_alt'        => (string) ($post['imageAlt'] ?? ''),
            ':excerpt'          => (string) ($post['excerpt'] ?? ''),
            ':body_html'        => (string) ($post['bodyHtml'] ?? ''),
            ':meta_title'       => (string) ($post['metaTitle'] ?? ''),
            ':meta_description' => (string) ($post['metaDescription'] ?? ''),
            ':canonical'        => (string) ($post['canonical'] ?? ''),
            ':robots'           => (string) ($post['robots'] ?? ''),
            ':og_title'         => (string) ($post['og_title'] ?? ''),
            ':og_description'   => (string) ($post['og_description'] ?? ''),
            ':og_image'         => (string) ($post['og_image'] ?? ''),
            ':twitter_card'     => (string) ($post['twitter_card'] ?? ''),
            ':focus_keyword'    => (string) ($post['focus_keyword'] ?? ''),
        ]);
    }
}

if (!function_exists('vp_blog_delete_post')) {
    function vp_blog_delete_post(string $slug, string $deletedBy = 'admin'): bool
    {
        $pdo = vp_db();
        if (!$pdo) {
            return false;
        }
        $existing = vp_blog_find_post($slug);
        if (!$existing) {
            return false;
        }
        $logStmt = $pdo->prepare('INSERT INTO deleted_logs (entity_type, slug, deleted_by, ip_address, payload_json) VALUES (:t, :s, :u, :ip, :p)');
        $logStmt->execute([
            ':t'  => 'post',
            ':s'  => $slug,
            ':u'  => $deletedBy,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ':p'  => json_encode($existing, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
        $delStmt = $pdo->prepare('DELETE FROM blog_posts WHERE slug = :s');
        return $delStmt->execute([':s' => $slug]);
    }
}

if (!function_exists('vp_blog_all_categories')) {
    function vp_blog_all_categories(): array
    {
        $pdo = vp_db();
        if (!$pdo) {
            return [];
        }
        return $pdo->query('SELECT name FROM blog_categories ORDER BY name ASC')->fetchAll(PDO::FETCH_COLUMN);
    }
}

if (!function_exists('vp_blog_save_category')) {
    function vp_blog_save_category(string $name): void
    {
        $name = trim($name);
        $pdo = vp_db();
        if ($name === '' || !$pdo) {
            return;
        }
        $stmt = $pdo->prepare('INSERT IGNORE INTO blog_categories (name) VALUES (:name)');
        $stmt->execute([':name' => $name]);
    }
}

if (!function_exists('vp_blog_delete_category')) {
    function vp_blog_delete_category(string $name): void
    {
        $pdo = vp_db();
        if (!$pdo) {
            return;
        }
        $stmt = $pdo->prepare('DELETE FROM blog_categories WHERE LOWER(name) = LOWER(:name)');
        $stmt->execute([':name' => $name]);
    }
}

if (!function_exists('vp_blog_post_url')) {
    function vp_blog_post_url(array $post): string
    {
        $cat = trim((string) ($post['category'] ?? ''));
        $catSlug = trim((string) preg_replace('/[^a-z0-9\-]+/', '-', strtolower($cat)), '-');
        $postSlug = trim((string) ($post['slug'] ?? ''));
        if ($catSlug === '') {
            return 'blog/' . rawurlencode($postSlug);
        }
        return 'blog/' . rawurlencode($catSlug) . '/' . rawurlencode($postSlug);
    }
}
