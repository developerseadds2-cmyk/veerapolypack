<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'faq';
$seoMeta = [
    'title'       => 'Frequently Asked Questions | Veera Polypack',
    'description' => 'Find answers to common questions about Veera Polypack polymer granules, EPS, GPPS, HIPS, Supreme Petrochem & Blend Masterbatch distribution, and ordering.',
];

$pdo = vp_db();
$faqs = $pdo ? $pdo->query("SELECT * FROM faqs WHERE status = 'published' ORDER BY sort_order ASC, id ASC")->fetchAll() : [];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>
<main>
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="section-container">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">FAQs</span>
        </div>
    </nav>

    <section class="faq-section" style="padding: 48px 0 64px; background: #f8fafc;">
        <div class="section-container" style="max-width: 900px;">
            <h1 style="margin: 0 0 10px; text-align: center; color: #063d2c; font-size: clamp(1.7rem, 2.8vw, 2.3rem);">Frequently Asked Questions</h1>
            <p style="margin: 0 auto 28px; max-width: 640px; text-align: center; color: #475569;">
                Answers to common questions about our polymer raw materials, authorised distributorships, and supply process.
            </p>

            <?php if (empty($faqs)): ?>
                <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 32px; text-align: center; color: #475569;">
                    No FAQs available at the moment.
                </div>
            <?php else: ?>
                <div class="faq-list" style="display: flex; flex-direction: column; gap: 14px;">
                    <?php foreach ($faqs as $idx => $faq): ?>
                        <details class="faq-item" <?php echo $idx === 0 ? 'open' : ''; ?> style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 22px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
                            <summary style="cursor: pointer; font-weight: 700; font-size: 17px; color: #063d2c; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 16px;">
                                <span><?php echo htmlspecialchars((string) $faq['question'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <i class="fa-solid fa-chevron-down" aria-hidden="true" style="font-size: 14px; color: #84cc16; flex-shrink: 0;"></i>
                            </summary>
                            <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #f1f5f9; color: #334155; line-height: 1.7; font-size: 15px;">
                                <?php echo nl2br(htmlspecialchars((string) $faq['answer'], ENT_QUOTES, 'UTF-8')); ?>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
if (!empty($faqs)) {
    $schemaEntities = [];
    foreach ($faqs as $faq) {
        $schemaEntities[] = [
            '@type'          => 'Question',
            'name'           => (string) $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => (string) $faq['answer'],
            ],
        ];
    }
    echo '<script type="application/ld+json">' . json_encode([
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $schemaEntities,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
include __DIR__ . '/includes/footer.php';
?>
