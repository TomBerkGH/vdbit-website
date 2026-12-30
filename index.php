<?php

declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/recaptcha.php';

$pageTitle = 'VDB-IT | AI-specialist voor het MKB en de maakindustrie';
$pageDescription = 'Tom van den Berk bouwt software en AI voor het MKB, met de nadruk op productiebedrijven. '
    . 'Gekoppeld aan de systemen en machines die er al staan. Bijna 20 jaar ervaring.';
$isHome = true;

$content = require __DIR__ . '/includes/content.php';
$mcpUrl = SITE['url'] . '/mcp';

$contactStatus = $_GET['contact'] ?? null;

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>AI die werkt op de werkvloer.</h1>
            <p class="lede">
                Ik ben <?= e(SITE['owner']) ?>, softwareontwikkelaar uit <?= e(SITE['city']) ?> met bijna 20 jaar ervaring.
                Ik bouw software en AI voor het MKB, gekoppeld aan de systemen en machines die er al staan.
                Veel van mijn werk doe ik voor productiebedrijven, maar ook andere bedrijven kunnen bij me terecht.
            </p>
            <div class="hero-actions">
                <a class="btn" href="#contact">Plan een kennismaking</a>
                <span class="hero-phone">of bel <a href="tel:<?= e(SITE['phone_href']) ?>"><?= e(SITE['phone']) ?></a></span>
            </div>
        </div>
        <div class="hero-photo">
            <img src="<?= asset('assets/img/tom-van-den-berk.webp') ?>" alt="<?= e(SITE['owner']) ?>" width="800" height="800" fetchpriority="high">
            <svg class="hero-mark" viewBox="0 0 410 315" aria-hidden="true">
                <polygon points="0,33 245,110 12,145" fill="var(--c-red)"/>
                <polygon points="118,14 312,2 265,102" fill="var(--c-green)"/>
                <polygon points="346,0 408,73 285,102" fill="var(--c-orange)"/>
                <polygon points="32,182 245,128 140,312 148,208" fill="var(--c-blue)"/>
            </svg>
        </div>
    </div>
</section>

<section class="section section-alt" id="cases">
    <div class="container">
        <h2>Wat ik bouw</h2>
        <p class="section-intro">Drie voorbeelden uit de productie. Ook voor andere soorten bedrijven bouw ik software op maat.</p>

        <?php foreach ($content['cases'] as $case): ?>
            <article class="case">
                <div class="case-image">
                    <img src="<?= asset($case['image']['src']) ?>" alt="<?= e($case['image']['alt']) ?>" width="<?= $case['image']['width'] ?>" height="<?= $case['image']['height'] ?>" loading="lazy">
                </div>
                <div class="case-text">
                    <p class="case-meta"><?= e($case['context']) ?>, <?= e(lcfirst($case['status'])) ?></p>
                    <h3><?= e($case['title']) ?></h3>
                    <p><?= e($case['text']) ?></p>
                    <p class="case-tags"><?= e(implode(', ', $case['tags'])) ?></p>
                    <?php if ($case['link']): ?>
                        <a class="case-link" href="<?= e($case['link']['url']) ?>" target="_blank" rel="noopener"><?= e($case['link']['label']) ?></a>
                    <?php endif ?>
                </div>
            </article>
        <?php endforeach ?>

        <div class="mcp-demo" id="mcp">
            <div>
                <span class="on-air">Live</span>
                <h3>Deze website heeft zelf een MCP-server</h3>
                <p>
                    Koppel je AI-assistent aan deze site en vraag naar mijn ervaring en projecten, of laat hem een bericht
                    naar me sturen. Zo koppel ik AI ook aan de systemen van klanten.
                </p>
            </div>
            <div>
                <div class="code-block">
                    <span class="code-label">MCP-endpoint</span>
                    <code><?= e($mcpUrl) ?></code>
                </div>
                <p class="mcp-demo-hint">
                    <a href="/mcp-koppeling/">Zo koppel je je AI-assistent</a>
                    <a href="<?= e(SITE['github']) ?>" target="_blank" rel="noopener">Broncode op GitHub</a>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="diensten">
    <div class="container split">
        <div>
            <h2>Waarmee ik je help</h2>
            <p class="section-intro">Geen AI om de AI, maar oplossingen die passen bij jouw processen en mensen.</p>
        </div>
        <dl class="service-list">
            <?php foreach ($content['services'] as $service): ?>
                <div>
                    <dt><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><?= $service['icon'] ?></svg><?= e($service['title']) ?></dt>
                    <dd><?= e($service['text']) ?></dd>
                </div>
            <?php endforeach ?>
        </dl>
    </div>
</section>

<section class="section section-alt" id="werkwijze">
    <div class="container">
        <h2>Van eerste gesprek tot werkend systeem</h2>
        <p class="section-intro">Ik ben zzp'er en je enige aanspreekpunt, van het eerste gesprek tot het onderhoud.</p>
        <ol class="steps">
            <?php foreach ($content['steps'] as $i => $step): ?>
                <li class="step">
                    <span class="step-number"><?= $i + 1 ?></span>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['text']) ?></p>
                </li>
            <?php endforeach ?>
        </ol>
    </div>
</section>

<section class="section" id="over-mij">
    <div class="container about">
        <div class="about-text">
            <h2>Thuis in de code én op de werkvloer</h2>
            <?php foreach ($content['profile']['about'] as $paragraph): ?>
                <p><?= e($paragraph) ?></p>
            <?php endforeach ?>
        </div>
        <ul class="fact-panel">
            <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 4l-3 16"/></svg><span>Ervaring</span><strong>Bijna 20 jaar</strong></li>
            <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7h10v10H7zM10.5 10.5h3v3h-3zM9 3v4M15 3v4M9 17v4M15 17v4M3 9h4M3 15h4M17 9h4M17 15h4"/></svg><span>Specialisme</span><strong>AI &amp; MCP</strong></li>
            <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V10l6 4v-4l6 4V4h6v17zM8 17.5h2M14 17.5h2"/></svg><span>Sector</span><strong>MKB, vooral productie</strong></li>
            <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21l-7-9 2-7h10l2 7zM10 8.5h4v4h-4z"/></svg><span>Standplaats</span><strong><?= e(SITE['city']) ?></strong></li>
        </ul>
    </div>
</section>

<section class="section section-alt" id="contact">
    <div class="container contact">
        <div class="contact-text">
            <h2>Benieuwd wat AI voor jouw bedrijf kan doen?</h2>
            <div class="contact-person">
                <img src="<?= asset('assets/img/tom-van-den-berk.webp') ?>" alt="" width="800" height="800" loading="lazy">
                <p>Vertel kort waar je tegenaan loopt. Je krijgt antwoord van mij persoonlijk, binnen één werkdag.</p>
            </div>
            <ul class="contact-direct">
                <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 3h5l2 5-3 2c1 2.5 3.5 5 6 6l2-3 5 2v5h-2C10.5 20 4 13.5 4 5z"/></svg><span>Bel</span><a href="tel:<?= e(SITE['phone_href']) ?>"><?= e(SITE['phone']) ?></a></li>
                <li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3zM3 6l9 7 9-7"/></svg><span>Mail</span><a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a></li>
            </ul>
            <div class="contact-mcp card">
                <p><strong>Liever via AI?</strong> Je AI-assistent kan je bericht ook voor je sturen, via de MCP-server van deze site.</p>
                <a class="btn btn-small" href="/mcp-koppeling/">Naar de MCP-koppeling</a>
            </div>
        </div>

        <div class="contact-form-wrap">
            <form class="contact-form card" action="/contact/" method="post"<?php if (recaptcha_enabled()): ?> data-recaptcha="<?= e(SITE['recaptcha_site_key']) ?>"<?php endif ?>>
                <?php if ($contactStatus === 'ok'): ?>
                    <p id="formulier-melding" class="form-message form-success" role="status" tabindex="-1">Bedankt voor je bericht! Ik neem snel contact met je op.</p>
                <?php elseif ($contactStatus === 'limiet'): ?>
                    <p id="formulier-melding" class="form-message form-error" role="alert" tabindex="-1">
                        Er zijn net te veel berichten verstuurd. Probeer het later opnieuw of mail direct naar
                        <a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a>.
                    </p>
                <?php elseif ($contactStatus === 'fout'): ?>
                    <p id="formulier-melding" class="form-message form-error" role="alert" tabindex="-1">
                        Het versturen is helaas niet gelukt. Controleer je gegevens of mail direct naar
                        <a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a>.
                    </p>
                <?php endif ?>

                <div class="field-row">
                    <label>Naam<input type="text" name="naam" required maxlength="100" autocomplete="name"></label>
                    <label><span>Bedrijf <small>(optioneel)</small></span><input type="text" name="bedrijf" maxlength="100" autocomplete="organization"></label>
                </div>
                <div class="field-row">
                    <label>E-mail<input type="email" name="email" required maxlength="150" autocomplete="email"></label>
                    <label><span>Telefoon <small>(optioneel)</small></span><input type="tel" name="telefoon" maxlength="30" autocomplete="tel"></label>
                </div>
                <label>Bericht<textarea name="bericht" rows="5" required maxlength="5000"></textarea></label>

                <!-- Honeypot tegen spambots: echte bezoekers zien dit veld niet. -->
                <label class="hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>

                <p class="form-note">Je gegevens gebruik ik alleen om op je bericht te reageren. Zie de <a href="/privacy/">privacyverklaring</a>.</p>
                <?php if (recaptcha_enabled()): ?>
                    <input type="hidden" name="g-recaptcha-response" value="">
                    <!-- Google eist deze tekst als het reCAPTCHA-logo verborgen is (zie style.css). -->
                    <p class="form-note">
                        Beveiligd met reCAPTCHA. Het <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">privacybeleid</a>
                        en de <a href="https://policies.google.com/terms" target="_blank" rel="noopener">voorwaarden</a> van Google zijn van toepassing.
                    </p>
                <?php endif ?>
                <button class="btn" type="submit">Verstuur bericht</button>
            </form>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'ProfessionalService',
    'name'        => SITE['name'],
    'founder'     => ['@type' => 'Person', 'name' => SITE['owner'], 'jobTitle' => 'AI-specialist en software developer'],
    'url'         => SITE['url'],
    'logo'        => SITE['url'] . '/assets/img/logo-vdb-it.webp',
    'image'       => SITE['url'] . '/assets/img/og-image.png',
    'sameAs'      => [SITE['github']],
    'email'       => SITE['email'],
    'telephone'   => SITE['phone'],
    'description' => $pageDescription,
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => SITE['street'],
        'postalCode'      => SITE['postcode'],
        'addressLocality' => SITE['city'],
        'addressCountry'  => 'NL',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
