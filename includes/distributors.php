<section class="distributors" id="distributors" aria-labelledby="distributors-title">
    <div class="distributors__inner">
        <div class="distributors__heading">
            <h2 class="distributors__title" id="distributors-title">Authorised Distributor</h2>
        </div>
        <span class="distributors__divider" aria-hidden="true"></span>

        <ul class="distributors__list" aria-label="Authorised distribution partners">
            <li class="distributors__card">
                <img src="assets/images/distributors/spl-new-logo.webp" width="600" height="200" loading="lazy" decoding="async" alt="Supreme Petrochem Ltd">
            </li>
            <li class="distributors__card">
                <img src="assets/images/distributors/BCC-1024x267.webp" width="1024" height="267" loading="lazy" decoding="async" alt="Blend Conscious Chemistry">
            </li>
            <li class="distributors__card">
                <img src="assets/images/distributors/logo-2.webp" width="597" height="156" loading="lazy" decoding="async" alt="Ambica Corporation Limited ACL">
            </li>
        </ul>
    </div>
</section>

<section class="trader-section" aria-label="Trader of">
    <div class="trader-section__header">
        <span class="trader-section__badge">Trader of</span>
    </div>
    <div class="trader-slider">
        <div class="trader-slider__track">
            <?php
            $traderLogos = [
                ['src' => 'assets/images/tradeofflogos/Reliance-Industries-Limited-RIL-Logo-tumb.png', 'alt' => 'Reliance Industries Limited'],
                ['src' => 'assets/images/tradeofflogos/GAIL.svg', 'alt' => 'GAIL'],
                ['src' => 'assets/images/tradeofflogos/hmel-logo.png', 'alt' => 'HMEL'],
                ['src' => 'assets/images/tradeofflogos/HALDIA.png', 'alt' => 'Haldia Petrochemicals'],
                ['src' => 'assets/images/tradeofflogos/indianoil_logo.jpg', 'alt' => 'IndianOil (IOCL)'],
                ['src' => 'assets/images/tradeofflogos/Bharat_Petroleum_logo.svg.webp', 'alt' => 'Bharat Petroleum (BPCL)'],
            ];
            for ($loop = 0; $loop < 4; $loop++):
                foreach ($traderLogos as $logo):
            ?>
                <div class="trader-slider__item"<?php echo $loop > 0 ? ' aria-hidden="true"' : ''; ?>>
                    <img src="<?php echo htmlspecialchars($logo['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $loop === 0 ? htmlspecialchars($logo['alt'], ENT_QUOTES, 'UTF-8') : ''; ?>" loading="lazy">
                </div>
            <?php
                endforeach;
            endfor;
            ?>
        </div>
    </div>
</section>
