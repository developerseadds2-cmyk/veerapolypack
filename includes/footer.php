<footer class="site-footer" id="contact">
    <div class="footer__main">
        <div class="footer__brand">
            <a class="footer__logo-wrap" href="#home" aria-label="Veera Polypack home">
                <img class="footer__logo" src="assets/images/logo-header.png" width="288" height="120" alt="Veera Polypack logo">
            </a>
            <p class="footer__description">EPS, GPPS, HIPS, plastic dana and granules supplier in Ludhiana, Punjab, India.</p>
        </div>

        <nav class="footer__column" aria-label="Footer navigation">
            <h2 class="footer__heading">Quick Links</h2>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#gallery">Gallery</a>
            <a href="#contact">Contact</a>
        </nav>

        <nav class="footer__column" aria-label="Product links">
            <h2 class="footer__heading">Our Products</h2>
            <a href="#products">Polystyrene</a>
            <a href="#products">Expandable Polystyrene</a>
            <a href="#products">ABS &amp; Compounds</a>
            <a href="#products">Compounds &amp; Masterbatches</a>
            <a href="#products">Polypropylene</a>
            <a href="#products">Polyethylene</a>
        </nav>

        <div class="footer__column footer__contact">
            <h2 class="footer__heading">Contact Us</h2>
            <a href="tel:+919803031327">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <span>+91 98030-31327</span>
            </a>
            <a href="mailto:info@Veerapolypack.com">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <span>info@Veerapolypack.com</span>
            </a>
            <p>
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span>82, Industrial Area A, Near Suffian Chowk, Ludhiana-141003, Punjab, India</span>
            </p>
            <a class="footer__whatsapp" href="https://wa.me/919803031327?text=Hello%20Veera%20Polypack" target="_blank" rel="noopener noreferrer">
                <img src="assets/images/whatsapp-logo.svg" width="20" height="20" alt="">
                <span>Chat with us on WhatsApp</span>
            </a>
        </div>
    </div>

    <div class="footer__bottom">
        <p>&copy; <?= date('Y') ?> Veera Polypack. All rights reserved. | Designed and developed by <a href="https://punjabit.co/" target="_blank" rel="noopener">PunjabiT</a></p>
        <a href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">Back to top <i class="fa-solid fa-arrow-up" aria-hidden="true"></i></a>
    </div>
</footer>

<div class="vp-chatbot" data-vp-chatbot>
    <button class="vp-chatbot__launcher" type="button" aria-label="Open chat assistant" aria-expanded="false" data-chatbot-open>
        <i class="fa-solid fa-comments" aria-hidden="true"></i>
    </button>

    <section class="vp-chatbot__popup" aria-label="Veera Poly Pack Assistant" data-chatbot-popup hidden>
        <header class="vp-chatbot__header">
            <div class="vp-chatbot__brand">
                <span class="vp-chatbot__avatar" aria-hidden="true"><i class="fa-solid fa-robot"></i></span>
                <div>
                    <strong>Veera Poly Pack</strong>
                    <span>Online • Here to help</span>
                </div>
            </div>
            <div class="vp-chatbot__controls">
                <button class="vp-chatbot__icon-btn" type="button" aria-label="Mute notification sound" title="Mute / Unmute" data-chatbot-mute>
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
                <button class="vp-chatbot__icon-btn" type="button" aria-label="Close chat" title="Close" data-chatbot-close>
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <div class="vp-chatbot__body" data-chatbot-messages>
            <div class="vp-chatbot__typing" data-chatbot-typing>
                <span></span><span></span><span></span>
            </div>

            <div class="vp-chatbot__panel" data-chatbot-products hidden>
                <p class="vp-chatbot__panel-title">Our Products</p>
                <div class="vp-chatbot__product-list">
                    <button type="button" data-chatbot-select-product="Polystyrene">Polystyrene</button>
                    <button type="button" data-chatbot-select-product="Expandable Polystyrene">Expandable Polystyrene</button>
                    <button type="button" data-chatbot-select-product="ABS &amp; Compounds">ABS &amp; Compounds</button>
                    <button type="button" data-chatbot-select-product="Compounds &amp; Masterbatches">Compounds &amp; Masterbatches</button>
                    <button type="button" data-chatbot-select-product="Polypropylene">Polypropylene</button>
                    <button type="button" data-chatbot-select-product="Polyethylene">Polyethylene</button>
                </div>
            </div>

            <div class="vp-chatbot__panel" data-chatbot-enquiry hidden>
                <p class="vp-chatbot__panel-title" data-chatbot-enquiry-title>Send Enquiry</p>
                <form class="vp-chatbot__form" action="send-enquiry.php" method="post" data-ajax-form>
                    <input type="hidden" name="form_type" value="contact">
                    <input type="hidden" name="Product" value="" data-chatbot-product-input>
                    <input name="Name" type="text" placeholder="Your Name *" minlength="2" required>
                    <input name="Phone" type="tel" placeholder="Phone Number *" minlength="7" pattern="[0-9+\-\s()]{7,20}" required>
                    <textarea name="Message" rows="3" placeholder="Message"></textarea>
                    <p class="form-status" aria-live="polite" hidden></p>
                    <button type="submit">Send Enquiry</button>
                </form>
            </div>
        </div>

        <footer class="vp-chatbot__actions" data-chatbot-actions hidden>
            <button class="vp-chatbot__cta" type="button" data-chatbot-live-chat>
                <i class="fa-solid fa-comments" aria-hidden="true"></i> Live Chat
            </button>
        </footer>
    </section>
</div>
