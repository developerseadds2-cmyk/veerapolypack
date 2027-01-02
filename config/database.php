<?php
declare(strict_types=1);

if (!function_exists('vp_db')) {
    function vp_db(): ?PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $isLocal  = strpos($httpHost, 'localhost') !== false || strpos($httpHost, '127.0.0.1') !== false;

        if ($isLocal) {
            $host = '127.0.0.1';
            $db   = 'veerapolypack';
            $user = 'root';
            $pass = '';
        } else {
            $host = 'localhost';
            $db   = 'u580158892_veerapolypack';
            $user = 'u580158892_veerapolypack';
            $pass = '0&Pzs??xt';
        }

        try {
            $pdo = new PDO(
                "mysql:host={$host};dbname={$db};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS product_pages (
                    slug VARCHAR(150) PRIMARY KEY,
                    title VARCHAR(255) NOT NULL DEFAULT '',
                    meta_description TEXT,
                    hero_title VARCHAR(255) NOT NULL DEFAULT '',
                    image VARCHAR(255) NOT NULL DEFAULT '',
                    image_alt VARCHAR(255) NOT NULL DEFAULT '',
                    canonical VARCHAR(255) NOT NULL DEFAULT '',
                    robots VARCHAR(60) NOT NULL DEFAULT '',
                    og_title VARCHAR(255) NOT NULL DEFAULT '',
                    og_description TEXT,
                    og_image VARCHAR(255) NOT NULL DEFAULT '',
                    twitter_card VARCHAR(60) NOT NULL DEFAULT '',
                    body_html MEDIUMTEXT,
                    home_title VARCHAR(255) NOT NULL DEFAULT '',
                    home_description TEXT,
                    home_image VARCHAR(255) NOT NULL DEFAULT '',
                    show_on_home TINYINT(1) NOT NULL DEFAULT 1,
                    page_type VARCHAR(32) NOT NULL DEFAULT 'product',
                    sort_order INT NOT NULL DEFAULT 99,
                    nav_label VARCHAR(120) NOT NULL DEFAULT '',
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS blog_categories (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(120) NOT NULL UNIQUE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS blog_posts (
                    slug VARCHAR(180) PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    category VARCHAR(120) NOT NULL DEFAULT '',
                    tags TEXT,
                    author VARCHAR(120) NOT NULL DEFAULT 'Veera Polypack',
                    status VARCHAR(30) NOT NULL DEFAULT 'published',
                    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    image VARCHAR(255) NOT NULL DEFAULT '',
                    image_alt VARCHAR(255) NOT NULL DEFAULT '',
                    excerpt TEXT,
                    body_html MEDIUMTEXT,
                    meta_title VARCHAR(255) NOT NULL DEFAULT '',
                    meta_description TEXT,
                    canonical VARCHAR(255) NOT NULL DEFAULT '',
                    robots VARCHAR(60) NOT NULL DEFAULT '',
                    og_title VARCHAR(255) NOT NULL DEFAULT '',
                    og_description TEXT,
                    og_image VARCHAR(255) NOT NULL DEFAULT '',
                    twitter_card VARCHAR(60) NOT NULL DEFAULT '',
                    focus_keyword VARCHAR(150) NOT NULL DEFAULT '',
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS deleted_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    entity_type VARCHAR(40) NOT NULL,
                    slug VARCHAR(180) NOT NULL,
                    deleted_by VARCHAR(150) NOT NULL DEFAULT 'admin',
                    ip_address VARCHAR(64) NOT NULL DEFAULT '',
                    payload_json LONGTEXT,
                    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS faqs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    question VARCHAR(500) NOT NULL,
                    answer TEXT NOT NULL,
                    category VARCHAR(120) NOT NULL DEFAULT 'General',
                    sort_order INT NOT NULL DEFAULT 0,
                    status VARCHAR(20) NOT NULL DEFAULT 'published',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS seo_schemas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(180) NOT NULL,
                    schema_type VARCHAR(80) NOT NULL DEFAULT 'WebPage',
                    target_scope VARCHAR(20) NOT NULL DEFAULT 'page',
                    target_url VARCHAR(255) NOT NULL DEFAULT '',
                    json_ld LONGTEXT NOT NULL,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            $faqCount = (int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn();
            if ($faqCount === 0) {
                $seedFaqs = [
                    [
                        'question'   => 'What polymer raw materials does Veera Polypack supply?',
                        'answer'     => 'Veera Polypack supplies a comprehensive range of virgin and compounded polymer granules including General Purpose Polystyrene (GPPS), High Impact Polystyrene (HIPS), Expandable Polystyrene (EPS), ABS & Compounds, Polypropylene (PP), Polyethylene (PE), and colour/additive Masterbatches.',
                        'category'   => 'Products',
                        'sort_order' => 1,
                    ],
                    [
                        'question'   => 'Are you an authorised distributor of Supreme Petrochem Ltd?',
                        'answer'     => 'Yes, Veera Polypack is an Authorised Distributor of Supreme Petrochem Ltd (SPL) for GPPS, HIPS, EPS, and speciality compounds, as well as an Authorised Distributor of Blend Masterbatch and Ambica Corporation Limited (ACL).',
                        'category'   => 'Company',
                        'sort_order' => 2,
                    ],
                    [
                        'question'   => 'Where is Veera Polypack located and which regions do you serve?',
                        'answer'     => 'Our office and warehouse are located at 82, Industrial Area A, Near Suffian Chowk, Ludhiana-141003, Punjab, India. We supply industrial manufacturers across Ludhiana, Punjab, and neighbouring northern Indian states.',
                        'category'   => 'Delivery & Orders',
                        'sort_order' => 3,
                    ],
                    [
                        'question'   => 'How can I request a quote or place a bulk order?',
                        'answer'     => 'You can request a quote by calling us at +91 98030-31327, emailing info@Veerapolypack.com, messaging us on WhatsApp, or submitting an enquiry through our Contact page.',
                        'category'   => 'Delivery & Orders',
                        'sort_order' => 4,
                    ],
                ];
                $faqStmt = $pdo->prepare('INSERT INTO faqs (question, answer, category, sort_order, status) VALUES (:q, :a, :c, :s, "published")');
                foreach ($seedFaqs as $f) {
                    $faqStmt->execute([
                        ':q' => $f['question'],
                        ':a' => $f['answer'],
                        ':c' => $f['category'],
                        ':s' => $f['sort_order'],
                    ]);
                }
            }

            try { $pdo->exec("ALTER TABLE product_pages ADD COLUMN page_type VARCHAR(32) NOT NULL DEFAULT 'product'"); } catch (PDOException $e) {}
            try { $pdo->exec("ALTER TABLE product_pages ADD COLUMN sort_order INT NOT NULL DEFAULT 99"); } catch (PDOException $e) {}
            try { $pdo->exec("ALTER TABLE product_pages ADD COLUMN nav_label VARCHAR(120) NOT NULL DEFAULT ''"); } catch (PDOException $e) {}
            try { $pdo->exec("ALTER TABLE blog_posts ADD COLUMN focus_keyword VARCHAR(150) NOT NULL DEFAULT ''"); } catch (PDOException $e) {}
            $pdo->exec("UPDATE product_pages SET page_type = 'distributor' WHERE slug IN ('supreme-petrochem.php', 'blend-masterbatch.php', 'ambica-corporation.php')");
            $pdo->exec("UPDATE product_pages SET sort_order = CASE slug WHEN 'abs-compounds.php' THEN 1 WHEN 'polystyrene.php' THEN 2 WHEN 'polypropylene.php' THEN 3 WHEN 'blend-masterbatch.php' THEN 4 WHEN 'compounds-masterbatches.php' THEN 5 WHEN 'expandable-polystyrene.php' THEN 6 WHEN 'polyethylene.php' THEN 7 ELSE sort_order END WHERE sort_order = 99");
            $pdo->exec("UPDATE product_pages SET nav_label = CASE slug WHEN 'polystyrene.php' THEN 'Polystyrene' WHEN 'expandable-polystyrene.php' THEN 'Expandable Polystyrene' WHEN 'abs-compounds.php' THEN 'ABS & Compounds' WHEN 'compounds-masterbatches.php' THEN 'Compounds & Masterbatches' WHEN 'polypropylene.php' THEN 'Polypropylene' WHEN 'polyethylene.php' THEN 'Polyethylene' WHEN 'supreme-petrochem.php' THEN 'Supreme Petrochem' WHEN 'blend-masterbatch.php' THEN 'Blend Masterbatch' WHEN 'ambica-corporation.php' THEN 'Ambica Corporation Limited (ACL)' ELSE nav_label END WHERE nav_label = ''");

            // Ensure home_* columns exist on existing product_pages table
            $cols = $pdo->query("SHOW COLUMNS FROM product_pages LIKE 'home_title'")->fetchAll();
            if (empty($cols)) {
                $pdo->exec("ALTER TABLE product_pages ADD COLUMN home_title VARCHAR(255) NOT NULL DEFAULT '', ADD COLUMN home_description TEXT, ADD COLUMN home_image VARCHAR(255) NOT NULL DEFAULT '', ADD COLUMN show_on_home TINYINT(1) NOT NULL DEFAULT 1");
            }

            // Seed original homepage card copy & images for core products if home_title is empty
            $homeSeeds = [
                'abs-compounds.php' => ['ABS & Compound Granules', 'ABS plastic granules are a powerful material in manufacturing due to their strength, impact resistance, and versatility.', 'assets/images/products/home-abs.webp', 1],
                'polystyrene.php' => ['Polystyrene Granules', 'Polystyrene Granules are a versatile, cost-effective thermoplastic polymer known for its clarity, rigidity, and ease of processing.', 'assets/images/products/home-gpps.webp', 1],
                'polypropylene.php' => ['Polypropylene Granules', 'Polypropylene Granules (PP granules) is a thermoplastic polymer that is widely used in a variety of applications.', 'assets/images/products/home-polypropylene.webp', 1],
                'blend-masterbatch.php' => ['Blend Colours Masterbatches', 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered.', 'assets/images/products/home-blend-colours.jpeg', 1],
                'compounds-masterbatches.php' => ['Compounds & Masterbatches Granules', 'Compounds & Masterbatches is a type of thermoplastic polymer that is commonly used in a variety of applications due to its strength.', 'assets/images/products/home-compounds.webp', 1],
                'expandable-polystyrene.php' => ['Expandable Polystyrene Granules', 'Expandable Polystyrene Granules is made finest raw materials and modern techniques to render smooth performance and crack resistance application.', 'assets/images/products/home-eps.webp', 1],
                'supreme-petrochem.php' => ['', '', '', 0],
                'ambica-corporation.php' => ['', '', '', 0],
                'polyethylene.php' => ['', '', '', 0],
            ];
            $hStmt = $pdo->prepare("UPDATE product_pages SET home_title = :ht, home_description = :hd, home_image = :hi, show_on_home = :sh WHERE slug = :s AND home_title = ''");
            foreach ($homeSeeds as $hSlug => $hVal) {
                $hStmt->execute([':ht' => $hVal[0], ':hd' => $hVal[1], ':hi' => $hVal[2], ':sh' => $hVal[3], ':s' => $hSlug]);
            }
            $pdo->exec("UPDATE product_pages SET home_image = 'assets/images/products/home-gpps.webp' WHERE slug = 'polystyrene.php' AND home_image = 'assets/images/products/home-polystyrene.jpeg'");
            $pdo->exec("UPDATE product_pages SET show_on_home = 0 WHERE slug = 'polyethylene.php' AND home_title = ''");
            $pdo->exec("INSERT IGNORE INTO product_pages (slug, title, meta_description, hero_title, home_title, home_description, home_image, show_on_home) VALUES ('blend-masterbatch.php', 'Blend Masterbatch – Authorised Distributor | Veera Polypack', 'Veera Polypack is an Authorised Distributor of Blend Masterbatch.', 'Masterbatch Business', 'Blend Colours Masterbatches', 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered.', 'assets/images/products/home-blend-colours.jpeg', 1)");
            $pdo->exec("UPDATE product_pages SET home_image = 'assets/images/products/home-gpps.webp' WHERE slug = 'polystyrene.php' AND home_image = 'assets/images/products/home-polystyrene.jpeg'");
            $pdo->exec("UPDATE product_pages SET show_on_home = 0 WHERE slug = 'polyethylene.php' AND home_title = ''");
            $pdo->exec("INSERT IGNORE INTO product_pages (slug, title, meta_description, hero_title, home_title, home_description, home_image, show_on_home) VALUES ('blend-masterbatch.php', 'Blend Masterbatch – Authorised Distributor | Veera Polypack', 'Veera Polypack is an Authorised Distributor of Blend Masterbatch.', 'Masterbatch Business', 'Blend Colours Masterbatches', 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered.', 'assets/images/products/home-blend-colours.jpeg', 1)");

            // Seed default categories directly into MySQL if empty
            if ((int) $pdo->query('SELECT COUNT(*) FROM blog_categories')->fetchColumn() === 0) {
                $cStmt = $pdo->prepare('INSERT IGNORE INTO blog_categories (name) VALUES (:name)');
                foreach (['Polymers', 'Masterbatches', 'Packaging', 'Industry News'] as $c) {
                    $cStmt->execute([':name' => $c]);
                }
            }

            // Seed the 8 existing product/distributor PHP pages directly into MySQL if empty
            if ((int) $pdo->query('SELECT COUNT(*) FROM product_pages')->fetchColumn() === 0) {
                require_once __DIR__ . '/../includes/cms-products.php';
                $seedSlugs = [
                    'polystyrene.php',
                    'expandable-polystyrene.php',
                    'abs-compounds.php',
                    'compounds-masterbatches.php',
                    'polypropylene.php',
                    'polyethylene.php',
                    'supreme-petrochem.php',
                    'ambica-corporation.php',
                ];
                $pStmt = $pdo->prepare('INSERT IGNORE INTO product_pages (slug, title, meta_description, hero_title, image, image_alt, body_html) VALUES (:slug, :title, :meta_description, :hero_title, :image, :image_alt, :body_html)');
                foreach ($seedSlugs as $slug) {
                    $filePath = __DIR__ . '/../' . $slug;
                    if (!is_file($filePath)) {
                        continue;
                    }
                    $raw = (string) file_get_contents($filePath);
                    $stripped = preg_replace('/require\s+__DIR__\s*\.\s*[\'"]\/includes\/product-page\.php[\'"]\s*;/i', '', $raw);
                    $product = [];
                    try {
                        eval('?>' . $stripped);
                    } catch (Throwable $seedEx) {
                        error_log('Seed error for ' . $slug . ': ' . $seedEx->getMessage());
                    }
                    if (!empty($product)) {
                        $pStmt->execute([
                            ':slug'             => $slug,
                            ':title'            => (string) ($product['title'] ?? ''),
                            ':meta_description' => (string) ($product['metaDescription'] ?? ''),
                            ':hero_title'       => (string) ($product['heroTitle'] ?? ''),
                            ':image'            => (string) ($product['image'] ?? ''),
                            ':image_alt'        => (string) ($product['imageAlt'] ?? ''),
                            ':body_html'        => vp_cms_default_body_html($product),
                        ]);
                    }
                }
            }

            return $pdo;
        } catch (Throwable $e) {
            $GLOBALS['vp_db_error'] = $e->getMessage();
            error_log('Veera Polypack DB error: ' . $e->getMessage());
            return null;
        }
    }
}
