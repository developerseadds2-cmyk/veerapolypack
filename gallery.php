<?php
$seoMeta = [
    'title'       => 'Gallery | Veera Polypack – Plastic Granules Supplier in Ludhiana',
    'description' => 'Explore the Veera Polypack gallery showcasing our plastic granules, polymer raw materials, and facility in Ludhiana, Punjab.',
];
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>
<main class="product-page-main">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Gallery</span>
        </div>
    </nav>

    <section class="gallery-page">
        <div class="section-container">
            <div class="section-heading">
                <p class="about-eyebrow">Our Gallery</p>
                <h1>Veera Polypack Gallery</h1>
                <p>A closer look at our polymer granules, raw materials, and supply operations in Ludhiana, Punjab.</p>
            </div>

            <div class="gallery-page__grid">
                <figure class="gallery-page__item">
                    <img src="assets/images/galler/1-1.webp" alt="Veera Polypack polymer granules and operations" loading="lazy">
                </figure>
                <figure class="gallery-page__item">
                    <img src="assets/images/galler/2-1.webp" alt="Veera Polypack plastic raw materials and supply" loading="lazy">
                </figure>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/main.js" defer></script>
</body>
</html>
