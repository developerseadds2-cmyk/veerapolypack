<section class="home-highlights" aria-label="Our service and quality commitments">
    <ul class="home-highlights__list">
        <li><i class="fa-regular fa-calendar-check" aria-hidden="true"></i><span>Perfect timing</span></li>
        <li><i class="fa-solid fa-headset" aria-hidden="true"></i><span>24/7 Customer support</span></li>
        <li><i class="fa-solid fa-coins" aria-hidden="true"></i><span>Competitive Pricing</span></li>
        <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Superior Quality Materials</span></li>
        <li><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Customization Available</span></li>
    </ul>
</section>

<section class="products-section" id="products" aria-labelledby="products-title">
    <div class="products-carousel" data-products-carousel role="region" aria-label="Product range carousel" aria-roledescription="carousel">
        <div class="products-intro">
            <h2 id="products-title"><span>High-Performance</span> <span>Polymer Materials</span></h2>
            <p>A comprehensive range of plastic granules and masterbatches for diverse industrial applications.</p>
            <div class="products-intro__controls" role="group" aria-label="Product carousel controls">
                <button class="products-carousel__button" type="button" data-products-previous aria-controls="products-carousel-track" aria-label="Previous products">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button class="products-intro__next" type="button" data-products-next aria-controls="products-carousel-track" aria-label="Show next products">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
                <button class="products-carousel__button products-carousel__button--toggle" type="button" data-products-toggle aria-controls="products-carousel-track" aria-label="Pause automatic product rotation" aria-pressed="false">
                    <i class="fa-solid fa-pause" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="products-carousel__main">
            <div class="products-carousel__viewport">
                <div class="products-grid" id="products-carousel-track" data-products-track aria-live="off">
                    <?php
                    require_once __DIR__ . '/cms-products.php';
                    $allDbProducts = vp_cms_all_overrides();
                    $homeCards = [];
                    foreach ($allDbProducts as $pSlug => $pData) {
                        if ((int) ($pData['show_on_home'] ?? 1) === 1) {
                            $homeCards[$pSlug] = $pData;
                        }
                    }
                    $totalHomeCards = count($homeCards);
                    $slideIdx = 0;
                    foreach ($homeCards as $pSlug => $pData):
                        $slideIdx++;
                        $cardImg = !empty($pData['home_image']) ? $pData['home_image'] : (!empty($pData['image']) ? $pData['image'] : 'assets/images/products/p.webp');
                        $cardAlt = !empty($pData['imageAlt']) ? $pData['imageAlt'] : (!empty($pData['home_title']) ? $pData['home_title'] : ($pData['heroTitle'] ?? $pSlug));
                        $cardTitle = !empty($pData['home_title']) ? $pData['home_title'] : (!empty($pData['heroTitle']) ? $pData['heroTitle'] : $pSlug);
                        $cardDesc = !empty($pData['home_description']) ? $pData['home_description'] : (!empty($pData['metaDescription']) ? $pData['metaDescription'] : '');
                    ?>
                    <article class="product-card" role="group" aria-roledescription="slide" aria-label="Slide <?php echo $slideIdx; ?> of <?php echo $totalHomeCards; ?>">
                        <div class="product-card__surface">
                            <div class="product-card__media">
                                <img src="<?php echo htmlspecialchars((string) $cardImg, ENT_QUOTES, 'UTF-8'); ?>" width="600" height="400" loading="lazy" decoding="async" alt="<?php echo htmlspecialchars((string) $cardAlt, ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="product-card__body">
                                <h3><?php echo htmlspecialchars((string) $cardTitle, ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p><?php echo htmlspecialchars((string) $cardDesc, ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="<?php echo htmlspecialchars((string) $pSlug, ENT_QUOTES, 'UTF-8'); ?>">Read More <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-section" aria-labelledby="testimonials-title" data-testimonials-slider>
    <div class="testimonials-banner">
        <div class="testimonials-banner__content">
            <p class="testimonials-banner__eyebrow" id="testimonials-title">Testimonial</p>

            <div class="testimonials-banner__slides">
                <blockquote class="testimonials-banner__slide is-active" data-testimonial-slide>
                    <footer class="testimonials-banner__author">
                        <cite>Amit Khanna</cite>
                        <span>Packaging Industry</span>
                    </footer>
                    <div class="testimonials-banner__quote-row">
                        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                        <p>"Veera Polypack provides top-quality plastic granules that have significantly improved the durability of our packaging materials. Highly recommended for their consistency and excellent service!"</p>
                    </div>
                </blockquote>
                <blockquote class="testimonials-banner__slide" data-testimonial-slide hidden>
                    <footer class="testimonials-banner__author">
                        <cite>Pooja Mehta</cite>
                        <span>Automotive Sector</span>
                    </footer>
                    <div class="testimonials-banner__quote-row">
                        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                        <p>"We've been sourcing plastic granules from Veera Polypack for years, and their quality is unmatched. The products are durable, and their customer support is fantastic!"</p>
                    </div>
                </blockquote>
                <blockquote class="testimonials-banner__slide" data-testimonial-slide hidden>
                    <footer class="testimonials-banner__author">
                        <cite>Ravi Sharma</cite>
                        <span>Consumer Goods Manufacturer</span>
                    </footer>
                    <div class="testimonials-banner__quote-row">
                        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                        <p>"As a manufacturer of plastic household items, I rely on Veera Polypack for high-quality granules. Their eco-friendly approach is a big plus for us!"</p>
                    </div>
                </blockquote>
                <blockquote class="testimonials-banner__slide" data-testimonial-slide hidden>
                    <footer class="testimonials-banner__author">
                        <cite>Neha Aggarwal</cite>
                        <span>Textile Industry</span>
                    </footer>
                    <div class="testimonials-banner__quote-row">
                        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                        <p>"Their plastic granules have been a game-changer for our synthetic fabric production. The quality and pricing are unbeatable!"</p>
                    </div>
                </blockquote>
            </div>

            <div class="testimonials-banner__dots" role="group" aria-label="Choose a testimonial">
                <button class="testimonials-banner__dot is-active" type="button" data-testimonial-dot="0" aria-label="Show testimonial 1" aria-pressed="true"></button>
                <button class="testimonials-banner__dot" type="button" data-testimonial-dot="1" aria-label="Show testimonial 2" aria-pressed="false"></button>
                <button class="testimonials-banner__dot" type="button" data-testimonial-dot="2" aria-label="Show testimonial 3" aria-pressed="false"></button>
                <button class="testimonials-banner__dot" type="button" data-testimonial-dot="3" aria-label="Show testimonial 4" aria-pressed="false"></button>
            </div>
        </div>

        <div class="testimonials-banner__media" aria-hidden="true">
            <img src="assets/images/Translucent Polymer Granules with Green Leaves.png" width="900" height="500" loading="lazy" decoding="async" alt="">
        </div>
    </div>
</section>

<section class="industries-section" aria-labelledby="industries-title">
    <div class="section-container">
        <header class="industries-header">
            <h2 class="industries-header__eyebrow" id="industries-title">Industries We Serve</h2>
        </header>

        <div class="industries-grid">
            <article class="industry-card">
                <img class="industry-card__bg" src="assets/images/industries/Automotive Polymer Components Showcase.png" width="600" height="400" loading="lazy" decoding="async" alt="">
                <div class="industry-card__content">
                    <span class="industry-card__icon"><i class="fa-solid fa-car-side" aria-hidden="true"></i></span>
                    <h3>Automotive</h3>
                    <p>Bumpers, dashboards, door panels</p>
                </div>
            </article>
            <article class="industry-card">
                <img class="industry-card__bg" src="assets/images/industries/Electronics Components and Polymer Pellets.png" width="600" height="400" loading="lazy" decoding="async" alt="">
                <div class="industry-card__content">
                    <span class="industry-card__icon"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span>
                    <h3>Electronics</h3>
                    <p>TV casings, mobile parts, laptop bodies</p>
                </div>
            </article>
            <article class="industry-card">
                <img class="industry-card__bg" src="assets/images/industries/Home Appliance Components Showcase.png" width="600" height="400" loading="lazy" decoding="async" alt="">
                <div class="industry-card__content">
                    <span class="industry-card__icon"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
                    <h3>Home Appliances</h3>
                    <p>Refrigerator, washing machine components</p>
                </div>
            </article>
            <article class="industry-card">
                <img class="industry-card__bg" src="assets/images/industries/Construction Plastics Product Overview.png" width="600" height="400" loading="lazy" decoding="async" alt="">
                <div class="industry-card__content">
                    <span class="industry-card__icon"><i class="fa-solid fa-helmet-safety" aria-hidden="true"></i></span>
                    <h3>Construction</h3>
                    <p>Pipes, fittings, and paneling materials</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="gallery-section" id="gallery" aria-labelledby="gallery-title">
    <div class="section-container">
        <header class="section-heading">
            <p class="section-heading__eyebrow">A closer look</p>
            <h2 id="gallery-title">Product Gallery</h2>
            <p>Explore some of the polymer materials and products we supply.</p>
        </header>

        <div class="gallery-marquee" data-gallery-marquee>
            <div class="gallery-grid" data-gallery-track>
            <figure class="gallery-card">
                <img src="assets/images/products/abs-compound-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="ABS and compound granules">
                <figcaption>ABS &amp; Compound Granules</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/products/polystyrene-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="Polystyrene granules">
                <figcaption>Polystyrene Granules</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/gallery/pvc-transparent-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="Transparent PVC granules">
                <figcaption>PVC Transparent Granules</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/gallery/blue-pvc-compound-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="Blue PVC compound granules">
                <figcaption>Blue PVC Compound Granules</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/products/expandable-polystyrene-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="Expandable polystyrene granules">
                <figcaption>Expandable Polystyrene</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/gallery/natural-hm-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="Natural HM granules">
                <figcaption>Natural HM Granules</figcaption>
            </figure>
            <figure class="gallery-card">
                <img src="assets/images/gallery/hdpe-crystal-granules.webp" width="600" height="400" loading="lazy" decoding="async" alt="HDPE crystal granules">
                <figcaption>HDPE Crystal Granules</figcaption>
            </figure>
            </div>
        </div>
    </div>
</section>

<section class="home-contact-cta" aria-labelledby="home-contact-cta-title">
    <div class="home-contact-cta__inner">
        <div class="home-contact-cta__copy">
            <p class="section-heading__eyebrow">Let's work together</p>
            <h2 id="home-contact-cta-title">Bring your business to a new quality level!</h2>
            <p>Get in touch with our team for product enquiries and bulk orders.</p>
        </div>
        <div class="home-contact-cta__actions">
            <a class="home-contact-cta__phone" href="tel:+919803031327">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <span>+91 98030-31327</span>
            </a>
            <a class="home-contact-cta__button" href="#contact">
                <span>Request a Quote</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
