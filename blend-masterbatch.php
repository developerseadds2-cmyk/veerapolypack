<?php
require_once __DIR__ . '/includes/cms-products.php';
$blendData = vp_load_product_override('blend-masterbatch.php', [
    'title'           => 'Blend Masterbatch – Authorised Distributor | Veera Polypack',
    'metaDescription' => 'Veera Polypack is an Authorised Distributor of Blend Masterbatch, delivering tailored masterbatches, Valta engineered solutions, and Arcoiris dope-dyed fibre solutions.',
    'heroTitle'       => 'Masterbatch Business',
]);
$seoMeta = [
    'title'          => $blendData['title'] ?? '',
    'description'    => $blendData['metaDescription'] ?? '',
    'canonical'      => $blendData['canonical'] ?? '',
    'robots'         => $blendData['robots'] ?? '',
    'og_title'       => $blendData['og_title'] ?? '',
    'og_description' => $blendData['og_description'] ?? '',
    'og_image'       => $blendData['og_image'] ?? '',
    'twitter_card'   => $blendData['twitter_card'] ?? '',
];
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>
<main class="product-page-main">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <a href="index.php#distributors">Authorised Distributor</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Blend Masterbatch</span>
        </div>
    </nav>

    <section class="blend-intro">
        <div class="section-container">
            <h1><?php echo htmlspecialchars((string) ($blendData['heroTitle'] ?? 'Masterbatch Business'), ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?php echo htmlspecialchars((string) ($blendData['introText'] ?? 'At Blend, we deliver high-performance masterbatches and compounds designed for a wide array of applications including plastic, wires & cables, Engineering Plastics, Fibre & Textiles and Bioplastics. Whether you’re working with everyday plastics or specialised engineering materials, our solutions combine durability, process-optimisation and aesthetic excellence.'), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </section>

    <?php
    $blendRows = [];
    if (!empty($blendData['bodyHtml'])) {
        $decodedRows = json_decode((string) $blendData['bodyHtml'], true);
        if (is_array($decodedRows)) {
            $blendRows = $decodedRows;
        }
    }
    if (empty($blendRows)) {
        $blendRows = [
            [
                'image' => 'assets/images/distributer/Frame-2147225124.webp',
                'alt'   => 'Blend Colours',
                'title' => 'Tailored Masterbatches',
                'text'  => 'Our Tailored Masterbatches bring together precision, consistency, and brilliance. From the deepest blacks to the brightest whites and vibrant custom colours, every formulation is engineered to enhance performance, durability, and design.',
            ],
            [
                'image' => 'assets/images/distributer/va.webp',
                'alt'   => 'Valta',
                'title' => 'Engineered solution',
                'text'  => 'Valta is Blend’s dedicated Business Unit for engineering plastics, automotive, and wire & cable applications. We deliver high-performance colour and functional masterbatches engineered for demanding environments where precision, durability, and consistency matter most.',
            ],
            [
                'image' => 'assets/images/distributer/acr.webp',
                'alt'   => 'Arcoiris',
                'title' => 'Dope dyed fibre solution masterbatches',
                'text'  => 'Arcoiris is Blend’s fibre-focused business unit, providing advanced colour and additive masterbatches for yarns, fibres, and technical textiles. Our dope-dyed solutions deliver brilliant, uniform colouration, superior dispersion, and exceptional fastness across fibre types and production processes.',
            ],
        ];
    }
    ?>
    <section class="blend-rows" aria-label="Blend Masterbatch Business Units">
        <?php foreach ($blendRows as $row): ?>
            <article class="blend-row">
                <div class="section-container blend-row__inner">
                    <div class="blend-logo-card">
                        <img src="<?php echo htmlspecialchars((string) ($row['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($row['alt'] ?? $row['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                    </div>
                    <div class="blend-row__content">
                        <h2><?php echo htmlspecialchars((string) ($row['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p><?php echo htmlspecialchars((string) ($row['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/main.js" defer></script>
</body>
</html>
