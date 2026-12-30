<header class="site-header">
    <div class="topbar">
        <div class="topbar__inner">
            <div class="topbar__contacts">
                <a class="topbar__item" href="tel:+919803031327">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span>+91 98030-31327</span>
                </a>
                <a class="topbar__item" href="mailto:info@Veerapolypack.com">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <span>info@Veerapolypack.com</span>
                </a>
                <span class="topbar__item topbar__address">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span>82, Industrial Area A, Near Suffian Chowk, Ludhiana-141003, Punjab, India</span>
                </span>
            </div>
            <div class="topbar__socials" aria-label="Social media">
                <a href="https://www.facebook.com/p/Veera-Polypack-100065429925168/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                <span aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></span>
                <a href="https://www.instagram.com/veera_polypack/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>

    <div class="announcement" aria-label="Distributor announcements">
        <div class="announcement__track">
            <div class="announcement__group">
                <span>We are the Authorised Distributor of Supreme Petrochem Ltd</span>
                <span class="announcement__separator" aria-hidden="true"></span>
                <span>We are the Authorised Distributor of Blend Masterbatch</span>
                <span class="announcement__separator" aria-hidden="true"></span>
            </div>
            <div class="announcement__group" aria-hidden="true">
                <span>We are the Authorised Distributor of Supreme Petrochem Ltd</span>
                <span class="announcement__separator"></span>
                <span>We are the Authorised Distributor of Blend Masterbatch</span>
                <span class="announcement__separator"></span>
            </div>
        </div>
    </div>

    <div class="navigation">
        <div class="navigation__inner">
            <a class="brand" href="index.php" aria-label="Veera Polypack home">
                <img class="brand__logo" src="assets/images/download.webp" width="178" height="114" alt="Veera Polypack logo">
            </a>

            <?php
            require_once __DIR__ . '/cms-products.php';
            $dynamicProductLinks = vp_cms_product_nav_links();
            $currentNavPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
            $productPages = array_column($dynamicProductLinks, 'href');
            $distributorPages = ['supreme-petrochem.php', 'blend-masterbatch.php', 'ambica-corporation.php'];
            ?>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="desktop-nav__link <?php echo $currentNavPage === 'index.php' ? 'is-active' : ''; ?>" href="index.php">Home</a>
                <a class="desktop-nav__link <?php echo $currentNavPage === 'about.php' ? 'is-active' : ''; ?>" href="about.php">About</a>
                <div class="desktop-nav__dropdown">
                    <button class="desktop-nav__link desktop-nav__trigger <?php echo in_array($currentNavPage, $productPages, true) ? 'is-active' : ''; ?>" type="button" aria-expanded="false" aria-controls="products-menu">
                        Our Products <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="desktop-nav__menu" id="products-menu">
                        <?php foreach ($dynamicProductLinks as $navLink): ?>
                            <a class="<?php echo $currentNavPage === $navLink['href'] ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars($navLink['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($navLink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="desktop-nav__dropdown">
                    <button class="desktop-nav__link desktop-nav__trigger <?php echo in_array($currentNavPage, $distributorPages, true) ? 'is-active' : ''; ?>" type="button" aria-expanded="false" aria-controls="distributors-menu">
                        Authorised Distributor <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="desktop-nav__menu desktop-nav__menu--distributors" id="distributors-menu">
                        <?php foreach (vp_cms_distributor_nav_links() as $distLink): ?>
                            <a class="<?php echo $currentNavPage === $distLink['href'] ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars($distLink['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($distLink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a class="desktop-nav__link <?php echo in_array($currentNavPage, ['blog.php', 'blog-post.php'], true) ? 'is-active' : ''; ?>" href="blog.php">Blog</a>
                <a class="desktop-nav__link <?php echo $currentNavPage === 'gallery.php' ? 'is-active' : ''; ?>" href="gallery.php">Gallery</a>
                <a class="desktop-nav__link <?php echo $currentNavPage === 'contact.php' ? 'is-active' : ''; ?>" href="contact.php">Contact</a>
            </nav>

            <a class="header-contact" href="https://wa.me/919803031327?text=Hello%20Veera%20Polypack" target="_blank" rel="noopener noreferrer">
                <img class="header-contact__icon" src="assets/images/whatsapp-logo.svg" width="22" height="22" alt="">
                <span>Get In Touch</span>
            </a>

            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <button class="drawer-overlay" type="button" aria-label="Close navigation menu" tabindex="-1"></button>
    <aside class="mobile-drawer" id="mobile-drawer" aria-label="Mobile navigation" aria-hidden="true">
        <div class="mobile-drawer__heading">
            <span>Menu</span>
            <button class="mobile-drawer__close" type="button" aria-label="Close navigation menu"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <nav class="mobile-drawer__nav" aria-label="Mobile main navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <details class="mobile-drawer__group">
                <summary>Our Products <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
                <div class="mobile-drawer__submenu">
                    <?php foreach ($dynamicProductLinks as $navLink): ?>
                        <a class="<?php echo $currentNavPage === $navLink['href'] ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars($navLink['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($navLink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </div>
            </details>
            <details class="mobile-drawer__group">
                <summary>Authorised Distributor <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
                <div class="mobile-drawer__submenu">
                    <?php foreach (vp_cms_distributor_nav_links() as $distLink): ?>
                        <a class="<?php echo $currentNavPage === $distLink['href'] ? 'is-active' : ''; ?>" href="<?php echo htmlspecialchars($distLink['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($distLink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </div>
            </details>
            <a href="blog.php">Blog</a>
            <a href="gallery.php">Gallery</a>
            <a href="contact.php">Contact</a>
        </nav>
        <a class="mobile-drawer__contact" href="https://wa.me/919803031327?text=Hello%20Veera%20Polypack" target="_blank" rel="noopener noreferrer">
            <img src="assets/images/whatsapp-logo.svg" width="20" height="20" alt="">
            Chat with us on WhatsApp
        </a>
    </aside>
</header>
