<?php
/**
 * Shared product page template with 2-column layout and enquiry sidebar.
 * Expects $product array to be defined by the calling page.
 */
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$productLinks = [
    ['label' => 'Polystyrene', 'href' => 'polystyrene.php'],
    ['label' => 'Expandable Polystyrene', 'href' => 'expandable-polystyrene.php'],
    ['label' => 'ABS & Compounds', 'href' => 'abs-compounds.php'],
    ['label' => 'Compounds & Masterbatches', 'href' => 'compounds-masterbatches.php'],
    ['label' => 'Polypropylene', 'href' => 'polypropylene.php'],
    ['label' => 'Polyethylene', 'href' => 'polyethylene.php'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#063d2c">
    <meta name="description" content="<?php echo htmlspecialchars($product['metaDescription'], ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<main class="product-page-main">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <a href="index.php#products">Our Products</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo htmlspecialchars($product['heroTitle'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </nav>
    <div class="section-container product-layout">
        <div class="product-layout__main">
            <h1 class="product-title-bar"><?php echo htmlspecialchars($product['heroTitle'], ENT_QUOTES, 'UTF-8'); ?></h1>

            <div class="product-article">
                <?php if (!empty($product['image'])): ?>
                    <div class="product-hero-image">
                        <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['imageAlt'] ?? $product['heroTitle'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                <?php endif; ?>

                <?php if (!empty($product['introHeading'])): ?>
                    <p><strong><?php echo htmlspecialchars($product['introHeading'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                <?php endif; ?>

                <?php foreach ($product['introParagraphs'] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>

                <?php if (!empty($product['highlights'])): ?>
                    <ul class="product-highlights">
                        <?php foreach ($product['highlights'] as $item): ?>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($product['whyItems'])): ?>
                    <h2><?php echo htmlspecialchars($product['whyTitle'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <?php if (!empty($product['whyLead'])): ?>
                        <p><?php echo htmlspecialchars($product['whyLead'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <ul class="product-check-list">
                        <?php foreach ($product['whyItems'] as $why): ?>
                            <li><strong><?php echo htmlspecialchars($why[0], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($why[1], ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($product['tabs'])): ?>
                    <h2>Masterbatch &amp; Compound Categories</h2>
                    <div class="product-tabs" data-product-tabs>
                        <div class="product-tabs__nav" role="tablist" aria-label="Masterbatch &amp; Compound Categories">
                            <?php foreach ($product['tabs'] as $index => $tab): ?>
                                <button
                                    type="button"
                                    class="product-tabs__btn <?php echo $index === 0 ? 'is-active' : ''; ?>"
                                    role="tab"
                                    aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                    data-tab-target="product-tab-<?php echo $index; ?>"
                                >
                                    <?php echo htmlspecialchars($tab['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <?php foreach ($product['tabs'] as $index => $tab): ?>
                            <article class="product-tab-panel" id="product-tab-<?php echo $index; ?>" role="tabpanel" <?php echo $index === 0 ? '' : 'hidden'; ?>>
                                <div class="product-tab-panel__header">
                                    <h3><?php echo htmlspecialchars($tab['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                </div>
                                <div class="product-tab-panel__body">
                                    <?php if (!empty($tab['image'])): ?>
                                        <div class="product-tab-panel__media">
                                            <img src="<?php echo htmlspecialchars($tab['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($tab['name'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                        </div>
                                    <?php endif; ?>
                                    <div class="product-tab-panel__content">
                                        <?php foreach ($tab['paragraphs'] as $p): ?>
                                            <p><?php echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8'); ?></p>
                                        <?php endforeach; ?>
                                        <?php if (!empty($tab['advantages'])): ?>
                                            <h4>Advantages</h4>
                                            <ul class="product-list">
                                                <?php foreach ($tab['advantages'] as $adv): ?>
                                                    <li><strong><?php echo htmlspecialchars($adv[0], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($adv[1], ENT_QUOTES, 'UTF-8'); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                        <?php if (!empty($tab['applications'])): ?>
                                            <h4>Application Areas</h4>
                                            <ul class="product-list">
                                                <?php foreach ($tab['applications'] as $app): ?>
                                                    <li><strong><?php echo htmlspecialchars($app[0], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($app[1], ENT_QUOTES, 'UTF-8'); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                        <?php if (!empty($tab['sections'])): ?>
                                            <?php foreach ($tab['sections'] as $tabSec): ?>
                                                <h4><?php echo htmlspecialchars($tabSec[0], ENT_QUOTES, 'UTF-8'); ?></h4>
                                                <p><?php echo htmlspecialchars($tabSec[1], ENT_QUOTES, 'UTF-8'); ?></p>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <?php if (!empty($tab['closing'])): ?>
                                            <p><?php echo htmlspecialchars($tab['closing'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($product['industries'])): ?>
                    <h2><?php echo htmlspecialchars($product['industriesTitle'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <?php if (!empty($product['industriesLead'])): ?>
                        <p><?php echo htmlspecialchars($product['industriesLead'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <ul class="product-check-list">
                        <?php foreach ($product['industries'] as $ind): ?>
                            <li><strong><?php echo htmlspecialchars($ind[0], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($ind[1], ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($product['extraSections'])): ?>
                    <?php foreach ($product['extraSections'] as $sec): ?>
                        <h2><?php echo htmlspecialchars($sec['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <?php if (!empty($sec['lead'])): ?>
                            <p><?php echo htmlspecialchars($sec['lead'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                        <ul class="product-check-list">
                            <?php foreach ($sec['items'] as $item): ?>
                                <li><strong><?php echo htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <aside class="product-sidebar" aria-label="Products and enquiry">
            <div class="product-sidebar__box">
                <button class="product-sidebar__toggle" type="button" aria-expanded="false" aria-controls="sidebar-products-nav" data-sidebar-toggle>
                    <span>Products</span>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </button>
                <h2 class="product-sidebar__heading">Products</h2>
                <nav class="product-sidebar__nav" id="sidebar-products-nav" aria-label="Product categories">
                    <?php foreach ($productLinks as $link): ?>
                        <a class="<?php echo $currentPage === $link['href'] ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <h2 class="product-sidebar__enquiry-title">Send Enquiry</h2>
                <form class="product-enquiry-form" action="send-enquiry.php" method="post" data-ajax-form>
                    <input type="hidden" name="form_type" value="enquiry">
                    <input type="hidden" name="Product" value="<?php echo htmlspecialchars($product['heroTitle'], ENT_QUOTES, 'UTF-8'); ?>">
                    <label for="enquiry-name">Name</label>
                    <input id="enquiry-name" name="Name" type="text" placeholder="Name" minlength="2" required>

                    <label for="enquiry-email">Email</label>
                    <input id="enquiry-email" name="Email" type="email" placeholder="Email" required>

                    <label for="enquiry-message">Message</label>
                    <textarea id="enquiry-message" name="Message" rows="4" placeholder="Message" minlength="5" required></textarea>

                    <p class="form-status" aria-live="polite" hidden></p>
                    <button type="submit">Send</button>
                </form>
            </div>
        </aside>
    </div>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
<script src="assets/js/main.js" defer></script>
</body>
</html>
