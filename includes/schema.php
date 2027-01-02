<?php
declare(strict_types=1);

if (!function_exists('vp_render_schemas')) {
    function vp_render_schemas(array $seo, array $seoMeta = []): void
    {
        require_once __DIR__ . '/../config/database.php';

        $baseUrl = 'https://veerapolypack.com';
        $scriptName = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
        $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $requestPath = trim((string) parse_url($requestUri, PHP_URL_PATH), '/');
        $requestPath = preg_replace('#^veerapolypack/?#i', '', $requestPath);
        if ($requestPath === '') {
            $requestPath = 'index.php';
        }

        $pageUrl = !empty($seoMeta['canonical']) && preg_match('#^https?://#i', (string) $seoMeta['canonical'])
            ? (string) $seoMeta['canonical']
            : ($baseUrl . '/' . ($requestPath === 'index.php' ? '' : $requestPath));

        $dbSchemas = [];
        $customTypes = [];

        $pdo = vp_db();
        if ($pdo) {
            try {
                $rows = $pdo->query("SELECT schema_type, target_scope, target_url, json_ld FROM seo_schemas WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
                foreach ($rows as $row) {
                    $scope = (string) ($row['target_scope'] ?? 'page');
                    $target = trim((string) ($row['target_url'] ?? ''), '/');
                    $matched = ($scope === 'global')
                        || ($target !== '' && (strcasecmp($target, $requestPath) === 0 || strcasecmp($target, $scriptName) === 0));

                    if ($matched) {
                        $decoded = json_decode((string) $row['json_ld'], true);
                        if (is_array($decoded)) {
                            $dbSchemas[] = $decoded;
                            if (!empty($decoded['@graph']) && is_array($decoded['@graph'])) {
                                foreach ($decoded['@graph'] as $gItem) {
                                    if (!empty($gItem['@type'])) {
                                        $customTypes[strtolower((string) $gItem['@type'])] = true;
                                    }
                                }
                            } else {
                                $type = (string) ($decoded['@type'] ?? $row['schema_type'] ?? '');
                                if ($type !== '') {
                                    $customTypes[strtolower($type)] = true;
                                }
                            }
                        }
                    }
                }
            } catch (Throwable $e) {
                // Ignore schema query errors on frontend
            }
        }

        $output = [];

        // 1. Global Organization (unless overridden in DB)
        if (!isset($customTypes['organization'])) {
            $output[] = [
                '@context'     => 'https://schema.org',
                '@type'        => 'Organization',
                '@id'          => $baseUrl . '/#organization',
                'name'         => 'Veera Polypack',
                'url'          => $baseUrl . '/',
                'logo'         => $baseUrl . '/assets/images/logo-header.png',
                'telephone'    => '+91-98030-31327',
                'email'        => 'info@Veerapolypack.com',
                'address'      => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => '82, Industrial Area A, Near Suffian Chowk',
                    'addressLocality' => 'Ludhiana',
                    'addressRegion'   => 'Punjab',
                    'postalCode'      => '141003',
                    'addressCountry'  => 'IN',
                ],
            ];
        }

        // 2. Global WebSite (unless overridden in DB)
        if (!isset($customTypes['website'])) {
            $output[] = [
                '@context'  => 'https://schema.org',
                '@type'     => 'WebSite',
                '@id'       => $baseUrl . '/#website',
                'url'       => $baseUrl . '/',
                'name'      => 'Veera Polypack',
                'publisher' => ['@id' => $baseUrl . '/#organization'],
            ];
        }

        // 3. Page-level WebPage fallback (unless overridden in DB)
        if (!isset($customTypes['webpage'])) {
            $output[] = [
                '@context'    => 'https://schema.org',
                '@type'       => 'WebPage',
                '@id'         => $pageUrl . '#webpage',
                'url'         => $pageUrl,
                'name'        => (string) ($seo['title'] ?? 'Veera Polypack'),
                'description' => (string) ($seo['description'] ?? ''),
                'isPartOf'    => ['@id' => $baseUrl . '/#website'],
            ];
        }

        // 4. Product fallback on product pages
        if ($scriptName !== 'index.php' && isset($GLOBALS['product']) && is_array($GLOBALS['product']) && !isset($customTypes['product'])) {
            $prod = $GLOBALS['product'];
            $prodSchema = [
                '@context'    => 'https://schema.org',
                '@type'       => 'Product',
                'name'        => (string) ($prod['heroTitle'] ?? $seo['title'] ?? ''),
                'description' => (string) ($prod['metaDescription'] ?? $seo['description'] ?? ''),
                'brand'       => [
                    '@type' => 'Brand',
                    'name'  => 'Veera Polypack',
                ],
            ];
            if (!empty($prod['image'])) {
                $prodSchema['image'] = $baseUrl . '/' . ltrim((string) $prod['image'], '/');
            }
            $output[] = $prodSchema;
        }

        // 5. BlogPosting fallback on blog-post.php
        if ($scriptName === 'blog-post.php' && isset($GLOBALS['post']) && is_array($GLOBALS['post']) && !isset($customTypes['blogposting'])) {
            $bPost = $GLOBALS['post'];
            $blogSchema = [
                '@context'      => 'https://schema.org',
                '@type'         => 'BlogPosting',
                'headline'      => (string) ($bPost['title'] ?? ''),
                'description'   => (string) (($bPost['metaDescription'] ?? '') !== '' ? $bPost['metaDescription'] : ($bPost['excerpt'] ?? '')),
                'datePublished' => date('c', strtotime((string) ($bPost['published_at'] ?? 'now'))),
                'dateModified'  => date('c', strtotime((string) ($bPost['published_at'] ?? 'now'))),
                'author'        => [
                    '@type' => 'Person',
                    'name'  => (string) (($bPost['author'] ?? '') !== '' ? $bPost['author'] : 'Veera Polypack'),
                ],
                'publisher'     => ['@id' => $baseUrl . '/#organization'],
            ];
            if (!empty($bPost['image'])) {
                $blogSchema['image'] = $baseUrl . '/' . ltrim((string) $bPost['image'], '/');
            }
            $output[] = $blogSchema;
        }

        foreach ($dbSchemas as $custom) {
            $output[] = $custom;
        }

        foreach ($output as $item) {
            echo '<script type="application/ld+json">' . json_encode($item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
        }
    }
}
