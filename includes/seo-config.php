<?php
/**
 * Centralized dynamic SEO configuration for Veera Polypack.
 * Provides environment-aware base URLs, current-page detection,
 * site-wide defaults, and page-level metadata resolution.
 */

if (!function_exists('vp_seo_base_url')) {
    /**
     * Resolve the canonical base URL using an explicit host allowlist.
     * Unknown or spoofed Host headers never resolve to production.
     */
    function vp_seo_base_url(?string $host = null): string
    {
        $rawHost = $host ?? ($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? ''));
        $normalizedHost = strtolower(trim(explode(':', $rawHost)[0]));

        $approvedProductionHosts = [
            'veerapolypack.com',
            'www.veerapolypack.com',
        ];

        if (in_array($normalizedHost, $approvedProductionHosts, true)) {
            return 'https://veerapolypack.com';
        }

        return 'http://localhost/veerapolypack';
    }
}

if (!function_exists('vp_seo_build_url')) {
    /**
     * Combine base URL and relative path without duplicate or missing slashes.
     */
    function vp_seo_build_url(string $path = '', ?string $host = null): string
    {
        $base = rtrim(vp_seo_base_url($host), '/');
        $pathOnly = (string) strtok(trim($path), '?#');
        $cleanPath = trim($pathOnly, '/');

        if ($cleanPath === '' || $cleanPath === 'index.php') {
            return $base . '/';
        }

        return $base . '/' . $cleanPath;
    }
}

if (!function_exists('vp_seo_current_page')) {
    /**
     * Identify the current PHP page filename safely.
     */
    function vp_seo_current_page(?string $scriptName = null): string
    {
        $source = $scriptName ?? ($_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? 'index.php'));
        $basename = basename(str_replace('\\', '/', $source));

        return $basename !== '' ? $basename : 'index.php';
    }
}

if (!function_exists('vp_seo_defaults')) {
    /**
     * Return centralized site-wide SEO defaults.
     */
    function vp_seo_defaults(?string $host = null): array
    {
        $defaultOgRelative = 'assets/images/download.webp';
        $defaultOgPath = __DIR__ . '/../' . $defaultOgRelative;
        $isValidOgImage = is_file($defaultOgPath) && @getimagesize($defaultOgPath) !== false;
        $defaultOgImage = $isValidOgImage ? vp_seo_build_url($defaultOgRelative, $host) : '';

        return [
            'site_name'      => 'Veera Polypack',
            'title'          => 'Veera Polypack | Plastic Dana & Granules Supplier in Ludhiana, Punjab',
            'description'    => 'Veera Polypack supplies EPS, GPPS, HIPS, ABS, PP, PE plastic dana, granules, and masterbatches in Ludhiana, Punjab, India.',
            'robots'         => 'index, follow',
            'og_title'       => 'Veera Polypack | Plastic Dana & Granules Supplier in Ludhiana, Punjab',
            'og_description' => 'Veera Polypack supplies EPS, GPPS, HIPS, ABS, PP, PE plastic dana, granules, and masterbatches in Ludhiana, Punjab, India.',
            'og_image'       => $defaultOgImage,
            'og_type'        => 'website',
            'locale'         => 'en_IN',
            'twitter_card'   => 'summary_large_image',
        ];
    }
}

if (!function_exists('vp_seo_resolve')) {
    /**
     * Merge page-specific metadata with centralized defaults and resolve URLs.
     */
    function vp_seo_resolve(array $pageMeta = [], ?string $page = null, ?string $host = null): array
    {
        $defaults = vp_seo_defaults($host);
        $currentPage = $page ?? vp_seo_current_page();

        $pick = static function (string $key, string $fallback) use ($pageMeta): string {
            $val = isset($pageMeta[$key]) ? trim((string) $pageMeta[$key]) : '';
            return $val !== '' ? $val : $fallback;
        };

        $title = $pick('title', $defaults['title']);
        $description = $pick('description', $defaults['description']);
        $robots = $pick('robots', $defaults['robots']);

        $canonicalRaw = isset($pageMeta['canonical']) ? trim((string) $pageMeta['canonical']) : '';
        if ($canonicalRaw !== '' && preg_match('#^https?://#i', $canonicalRaw)) {
            $canonicalHost = strtolower((string) parse_url($canonicalRaw, PHP_URL_HOST));
            $canonicalScheme = strtolower((string) parse_url($canonicalRaw, PHP_URL_SCHEME));
            $canonicalPath = (string) parse_url($canonicalRaw, PHP_URL_PATH);
            $isProduction = (vp_seo_base_url($host) === 'https://veerapolypack.com');

            if (
                $isProduction &&
                $canonicalScheme === 'https' &&
                in_array($canonicalHost, ['veerapolypack.com', 'www.veerapolypack.com'], true)
            ) {
                $canonical = vp_seo_build_url($canonicalPath, $host);
            } elseif (
                !$isProduction &&
                $canonicalScheme === 'http' &&
                $canonicalHost === 'localhost' &&
                ($canonicalPath === '/veerapolypack' || str_starts_with($canonicalPath, '/veerapolypack/'))
            ) {
                $relativeLocal = substr($canonicalPath, strlen('/veerapolypack'));
                $canonical = vp_seo_build_url((string) $relativeLocal, $host);
            } else {
                $canonical = vp_seo_build_url($currentPage, $host);
            }
        } else {
            $canonical = vp_seo_build_url(
                $canonicalRaw !== '' ? $canonicalRaw : $currentPage,
                $host
            );
        }

        $ogImageRaw = isset($pageMeta['og_image']) ? trim((string) $pageMeta['og_image']) : '';
        if ($ogImageRaw === '') {
            $ogImage = $defaults['og_image'];
        } elseif (preg_match('#^https?://#i', $ogImageRaw)) {
            $ogHost = strtolower((string) parse_url($ogImageRaw, PHP_URL_HOST));
            $ogScheme = strtolower((string) parse_url($ogImageRaw, PHP_URL_SCHEME));
            $ogPath = (string) parse_url($ogImageRaw, PHP_URL_PATH);
            $isProduction = (vp_seo_base_url($host) === 'https://veerapolypack.com');

            if (
                $isProduction &&
                $ogScheme === 'https' &&
                in_array($ogHost, ['veerapolypack.com', 'www.veerapolypack.com'], true)
            ) {
                $ogImage = vp_seo_build_url($ogPath, $host);
            } elseif (
                !$isProduction &&
                $ogScheme === 'http' &&
                $ogHost === 'localhost' &&
                ($ogPath === '/veerapolypack' || str_starts_with($ogPath, '/veerapolypack/'))
            ) {
                $relativeOgLocal = substr($ogPath, strlen('/veerapolypack'));
                $ogImage = vp_seo_build_url((string) $relativeOgLocal, $host);
            } else {
                $ogImage = $defaults['og_image'];
            }
        } else {
            $ogImage = vp_seo_build_url($ogImageRaw, $host);
        }

        return [
            'site_name'      => $defaults['site_name'],
            'current_page'   => $currentPage,
            'title'          => $title,
            'description'    => $description,
            'canonical'      => $canonical,
            'robots'         => $robots,
            'og_title'       => $pick('og_title', $title),
            'og_description' => $pick('og_description', $description),
            'og_image'       => $ogImage,
            'og_type'        => $pick('og_type', $defaults['og_type']),
            'locale'         => $pick('locale', $defaults['locale']),
            'twitter_card'   => $pick('twitter_card', $defaults['twitter_card']),
        ];
    }
}
