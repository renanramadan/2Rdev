<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
$t = require __DIR__ . '/lang/' . $lang . '.php';
$projects = require __DIR__ . '/data/projects.php';
$skills = require __DIR__ . '/data/skills.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/seo.php';

header('Content-Language: ' . $langMeta['html_lang']);
header('Vary: Accept-Encoding');

$whatsappMsg = $t['contact']['whatsapp_msg'];
$careerItems = $t['career']['items'];
$careerVisibleCount = 3;
$careerHiddenCount = max(0, count($careerItems) - $careerVisibleCount);

// Dados JSON para o modal de detalhes (zero requests extras)
$modalMap = [];
foreach ($projects as $p) {
    $modalMap[$p['id']] = [
        'index' => $p['index_num'],
        'name' => $p['name'],
        'domain' => $p['domain'],
        'url' => $p['url'],
        'thumbUrl' => assetUrl($p['thumb']),
        'badge' => $p['badge'][$lang],
        'year' => $p['year'],
        'role' => $p['role'][$lang],
        'summary' => $p['summary'][$lang],
        'highlights' => $p['highlights'][$lang],
        'tech' => $p['tech'],
    ];
}

$portfolioJsonPayload = json_encode([
    'whatsapp' => $siteConfig['whatsapp_digits'],
    'labels' => [
        'quoteMsg' => $t['portfolio']['modal_quote_msg'],
    ],
    'projects' => $modalMap,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

$typewriterJson = json_encode($t['hero']['typewriter'], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="<?= e($langMeta['html_lang']) ?>">
<head>
    <script>document.documentElement.classList.add('js-enabled');</script>
    <?php renderSeoHead($siteConfig, $langMeta, $lang, $t, $projects); ?>
</head>
<body id="top">
    <a class="skip-link" href="#main-content"><?= e($t['nav']['skip']) ?></a>

    <!-- Camada de atmosfera sutil + constelação -->
    <canvas id="particles-canvas" aria-hidden="true"></canvas>
    <div class="ambient-orb orb-a" aria-hidden="true"></div>
    <div class="ambient-orb orb-b" aria-hidden="true"></div>

    <!-- Header Fixo com breadcrumb de terminal -->
    <header class="site-header" id="site-header">
        <div class="container header-inner">
            <div class="brand-group">
                <a href="#perfil" class="logo logo-sm" aria-label="2Rdev — <?= e($siteConfig['author_short']) ?>">
                    <span class="logo-2r">2R</span><span class="logo-dev">dev</span>
                </a>
                <span class="terminal-path" id="terminal-path" aria-hidden="true">~</span>
            </div>

            <nav class="header-nav" aria-label="<?= e($t['nav']['main_aria']) ?>">
                <a class="nav-link is-active" href="#perfil" data-path="<?= e($t['nav']['paths']['perfil']) ?>"><?= e($t['nav']['profile']) ?></a>
                <a class="nav-link" href="#sobre" data-path="<?= e($t['nav']['paths']['sobre']) ?>"><?= e($t['nav']['about']) ?></a>
                <a class="nav-link" href="#habilidades" data-path="<?= e($t['nav']['paths']['habilidades']) ?>"><?= e($t['nav']['stack']) ?></a>
                <a class="nav-link" href="#carreira" data-path="<?= e($t['nav']['paths']['carreira']) ?>"><?= e($t['nav']['career']) ?></a>
                <a class="nav-link" href="#portfolio" data-path="<?= e($t['nav']['paths']['portfolio']) ?>"><?= e($t['nav']['portfolio']) ?></a>
                <a class="nav-link" href="#contato" data-path="<?= e($t['nav']['paths']['contato']) ?>"><?= e($t['nav']['contact']) ?></a>
            </nav>

            <div class="header-right">
                <nav class="lang-switcher" aria-label="<?= e($t['nav']['lang_label']) ?>">
                    <?php foreach ($siteConfig['langs'] as $code => $info): ?>
                        <a
                            href="<?= e(langUrl($code)) ?>"
                            hreflang="<?= e($info['hreflang']) ?>"
                            lang="<?= e($info['html_lang']) ?>"
                            class="lang-btn<?= $code === $lang ? ' active' : '' ?>"
                            title="<?= e($info['label']) ?>"
                            <?= $code === $lang ? 'aria-current="page"' : '' ?>
                        >
                            <?= flagIcon($info['flag']) ?>
                            <span><?= e($info['short']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <button
                    type="button"
                    class="menu-toggle"
                    id="menu-toggle"
                    aria-label="<?= e($t['nav']['menu_open']) ?>"
                    data-label-open="<?= e($t['nav']['menu_open']) ?>"
                    data-label-close="<?= e($t['nav']['menu_close']) ?>"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                >
                    <?= uiIcon('menu', 22, 'icon-menu') ?>
                    <?= uiIcon('close', 22, 'icon-close') ?>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer -->
    <div class="mobile-drawer" id="mobile-drawer" aria-label="<?= e($t['nav']['mobile_aria']) ?>">
        <nav class="mobile-nav">
            <a href="#perfil"><?= e($t['nav']['profile']) ?></a>
            <a href="#sobre"><?= e($t['nav']['about']) ?></a>
            <a href="#habilidades"><?= e($t['nav']['stack']) ?></a>
            <a href="#carreira"><?= e($t['nav']['career']) ?></a>
            <a href="#portfolio"><?= e($t['nav']['portfolio']) ?></a>
            <a href="#contato"><?= e($t['nav']['contact']) ?></a>
        </nav>

        <nav class="lang-switcher" aria-label="<?= e($t['nav']['lang_label']) ?>">
            <?php foreach ($siteConfig['langs'] as $code => $info): ?>
                <a
                    href="<?= e(langUrl($code)) ?>"
                    hreflang="<?= e($info['hreflang']) ?>"
                    lang="<?= e($info['html_lang']) ?>"
                    class="lang-btn<?= $code === $lang ? ' active' : '' ?>"
                    <?= $code === $lang ? 'aria-current="page"' : '' ?>
                >
                    <?= flagIcon($info['flag']) ?>
                    <span><?= e($info['short']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <a
            class="btn btn-primary"
            href="<?= e(whatsappUrl($whatsappMsg)) ?>"
            target="_blank"
            rel="noopener noreferrer"
        >
            <?= uiIcon('whatsapp', 18) ?>
            <span><?= e($t['contact']['whatsapp_cta']) ?></span>
        </a>
    </div>

    <main id="main-content">
        <!-- ================= HERO ================= -->
        <section class="hero" id="perfil">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <div class="hero-eyebrow">
                        <span class="hero-eyebrow-dot" aria-hidden="true"></span>
                        <span><?= e($t['hero']['terminal']) ?></span>
                        <span class="cursor-blink" aria-hidden="true"></span>
                    </div>

                    <h1 class="hero-name">
                        <span class="line-top"><?= e($t['hero']['first_name']) ?></span>
                        <span class="line-bottom"><?= e($t['hero']['last_name']) ?></span>
                    </h1>

                    <p class="hero-role">
                        <span id="hero-typewriter" data-phrases="<?= e($typewriterJson) ?>"><?= e($t['hero']['typewriter'][0]) ?></span><span class="cursor-blink" aria-hidden="true"></span>
                    </p>

                    <p class="hero-tagline"><?= e($t['hero']['tagline']) ?></p>

                    <div class="status-pill">
                        <span class="status-dot" aria-hidden="true"></span>
                        <span><?= e($t['hero']['status']) ?></span>
                    </div>

                    <div class="hero-ctas">
                        <a href="#portfolio" class="btn btn-primary">
                            <span><?= e($t['hero']['cta_primary']) ?></span>
                            <?= uiIcon('arrow-right', 16) ?>
                        </a>
                        <a
                            href="<?= e(whatsappUrl($whatsappMsg)) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline"
                        >
                            <?= uiIcon('whatsapp', 16) ?>
                            <span><?= e($t['hero']['cta_secondary']) ?></span>
                        </a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="orbit-wrap" id="hero-orbit">
                        <div class="orbit-ring orbit-ring-1" aria-hidden="true"></div>
                        <div class="orbit-ring orbit-ring-2" aria-hidden="true"></div>
                        <div class="emblem-core">
                            <div class="avatar-frame">
                                <img
                                    src="<?= e(assetUrl('img/renan-ramadan.webp')) ?>"
                                    alt="<?= e($siteConfig['author_short']) ?> — 2Rdev"
                                    class="avatar-photo"
                                    width="268"
                                    height="268"
                                    fetchpriority="high"
                                    decoding="async"
                                >
                            </div>
                        </div>
                        <div class="online-badge">
                            <span class="status-dot" aria-hidden="true"></span>
                            <span><?= e($t['hero']['online']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <a href="#sobre" class="scroll-hint" aria-label="<?= e($t['nav']['about']) ?>">
                <span><?= e($t['hero']['scroll']) ?></span>
                <span class="scroll-line" aria-hidden="true"></span>
            </a>
        </section>

        <!-- ================= [ 01 ] SOBRE ================= -->
        <section class="section" id="sobre">
            <div class="container">
                <span class="section-tag" data-reveal><?= e($t['about']['tag']) ?></span>
                <h2 class="section-headline" data-reveal>
                    <?= e($t['about']['h2_white']) ?> <span class="grad-accent"><?= e($t['about']['h2_accent']) ?></span>
                </h2>

                <div class="about-grid">
                    <div class="about-copy" data-reveal>
                        <p class="about-lead"><?= $t['about']['lead'] ?></p>
                        <p><?= $t['about']['p1'] ?></p>
                        <p><?= $t['about']['p2'] ?></p>
                    </div>

                    <div class="about-bento" data-reveal>
                        <div class="stat-featured" data-spotlight>
                            <strong><?= e($t['about']['stat_big_num']) ?></strong>
                            <span><?= e($t['about']['stat_big_text']) ?></span>
                        </div>

                        <div class="mini-card" data-spotlight>
                            <span class="mini-label"><?= e($t['about']['card_mode_label']) ?></span>
                            <div class="mini-val"><?= e($t['about']['card_mode_val']) ?></div>
                        </div>

                        <div class="mini-card" data-spotlight>
                            <span class="mini-label"><?= e($t['about']['card_base_label']) ?></span>
                            <div class="mini-val"><?= e($t['about']['card_base_val']) ?></div>
                        </div>

                        <div class="mini-card span-2" data-spotlight>
                            <span class="mini-label"><?= e($t['about']['card_focus_label']) ?></span>
                            <div class="mini-val"><?= e($t['about']['card_focus_val']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= [ 02 ] STACK ================= -->
        <section class="section" id="habilidades">
            <div class="container">
                <span class="section-tag" data-reveal><?= e($t['stack']['tag']) ?></span>
                <h2 class="section-headline" data-reveal>
                    <?= e($t['stack']['h2_white']) ?> <span class="grad-accent"><?= e($t['stack']['h2_accent']) ?></span>
                </h2>
            </div>

            <!-- Faixa Marquee Contínua -->
            <div class="marquee-wrap" aria-hidden="true">
                <div class="marquee-track">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                        <?php foreach ($skills as $skill): ?>
                            <div class="marquee-item">
                                <?= skillIcon($skill['icon'], 20) ?>
                                <span><?= e($skill['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="container">
                <div class="skills-grid" data-reveal>
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-tile" data-spotlight>
                            <?= skillIcon($skill['icon'], 34) ?>
                            <span><?= e($skill['name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ================= [ 03 ] CARREIRA ================= -->
        <section class="section" id="carreira">
            <div class="container">
                <span class="section-tag" data-reveal><?= e($t['career']['tag']) ?></span>
                <h2 class="section-headline" data-reveal>
                    <?= e($t['career']['h2_white']) ?> <span class="grad-accent"><?= e($t['career']['h2_accent']) ?></span>
                </h2>

                <div class="timeline" data-reveal>
                    <?php foreach ($careerItems as $idx => $job):
                        $isExtra = $idx >= $careerVisibleCount;
                    ?>
                        <article
                            class="career-card<?= $isExtra ? ' is-hidden' : '' ?>"
                            <?= $isExtra ? 'data-extra="1"' : '' ?>
                            data-spotlight
                        >
                            <div class="career-icon">
                                <?= uiIcon($job['icon'], 24) ?>
                            </div>
                            <div>
                                <span class="career-period"><?= e($job['period']) ?></span>
                                <h3 class="career-role"><?= e($job['role']) ?></h3>
                                <span class="career-company"><?= e($job['company']) ?></span>
                                <ul class="career-bullets">
                                    <?php foreach ($job['bullets'] as $bullet): ?>
                                        <li><?= e($bullet) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($careerHiddenCount > 0): ?>
                    <div class="timeline-toggle-wrap">
                        <button
                            type="button"
                            class="terminal-btn"
                            id="career-toggle"
                            aria-expanded="false"
                            data-more="<?= e($t['career']['show_more']) ?>"
                            data-less="<?= e($t['career']['show_less']) ?>"
                        >
                            <span>&gt;</span>
                            <span class="toggle-label"><?= e($t['career']['show_more']) ?></span>
                            <span class="toggle-meta">
                                <span class="sep">|</span>
                                <span class="count"><?= $careerHiddenCount ?> <?= e($t['career']['hidden_suffix']) ?></span>
                            </span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- ================= [ 04 ] PORTFÓLIO (THUMBNAILS REAIS) ================= -->
        <section class="section" id="portfolio">
            <div class="container">
                <span class="section-tag" data-reveal><?= e($t['portfolio']['tag']) ?></span>
                <h2 class="section-headline" data-reveal>
                    <?= e($t['portfolio']['h2_white']) ?> <span class="grad-accent"><?= e($t['portfolio']['h2_accent']) ?></span>
                </h2>
                <p class="section-lead" data-reveal><?= e($t['portfolio']['subtitle']) ?></p>

                <div class="filter-bar" role="group" aria-label="<?= e($t['portfolio']['tag']) ?>" data-reveal>
                    <?php foreach ($t['portfolio']['filters'] as $key => $label): ?>
                        <button
                            type="button"
                            class="filter-btn<?= $key === 'all' ? ' active' : '' ?>"
                            data-filter="<?= e($key) ?>"
                            aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"
                        >
                            <?= e($label) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="portfolio-grid" id="portfolio-grid">
                    <?php foreach ($projects as $project): ?>
                        <article
                            class="project-card"
                            data-category="<?= e($project['category']) ?>"
                            data-spotlight
                            data-reveal
                        >
                            <a
                                href="<?= e($project['url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="project-thumb-wrap"
                                aria-label="<?= e($t['portfolio']['visit'] . ': ' . $project['name']) ?>"
                            >
                                <img
                                    src="<?= e(assetUrl($project['thumb'])) ?>"
                                    alt="<?= e($project['name'] . ' — ' . $project['badge'][$lang]) ?>"
                                    class="project-thumb"
                                    width="800"
                                    height="500"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <span class="thumb-overlay" aria-hidden="true"></span>
                                <span class="thumb-domain"><?= e($project['domain']) ?></span>
                            </a>

                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-index"><?= e($project['index_num']) ?></span>
                                    <span class="project-cat"><?= e($project['badge'][$lang]) ?></span>
                                </div>

                                <h3 class="project-title"><?= e($project['name']) ?></h3>
                                <p class="project-desc"><?= e($project['summary'][$lang]) ?></p>

                                <div class="tag-row">
                                    <?php foreach ($project['tech'] as $tech): ?>
                                        <span class="tag"><?= e($tech) ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <div class="project-links">
                                    <a
                                        href="<?= e($project['url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="link-action"
                                    >
                                        <span><?= e($t['portfolio']['visit']) ?></span>
                                        <?= uiIcon('arrow-up-right', 14) ?>
                                    </a>
                                    <button
                                        type="button"
                                        class="link-action link-action-muted"
                                        data-open-project="<?= e($project['id']) ?>"
                                    >
                                        <?= uiIcon('eye', 14) ?>
                                        <span><?= e($t['portfolio']['details']) ?></span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <p class="portfolio-more" data-reveal><?= e($t['portfolio']['more_note']) ?></p>
            </div>
        </section>

        <!-- ================= [ 05 ] CONTATO ================= -->
        <section class="section contact-section" id="contato">
            <div class="container">
                <span class="section-tag" data-reveal><?= e($t['contact']['tag']) ?></span>
                <h2 class="contact-headline" data-reveal>
                    <?= e($t['contact']['h2_white']) ?> <span class="grad-accent"><?= e($t['contact']['h2_accent']) ?></span>
                </h2>
                <p class="contact-sub" data-reveal><?= e($t['contact']['subtitle']) ?></p>

                <div class="contact-primary-actions" data-reveal>
                    <button
                        type="button"
                        class="email-copy-pill"
                        id="copy-email-btn"
                        data-email="<?= e($siteConfig['email']) ?>"
                        data-copied="<?= e($t['contact']['copied']) ?>"
                        aria-label="<?= e($t['contact']['copy_aria']) ?>"
                    >
                        <span class="email-text"><?= e($siteConfig['email']) ?></span>
                        <?= uiIcon('copy', 17) ?>
                    </button>

                    <a
                        href="<?= e(whatsappUrl($whatsappMsg)) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-gold"
                    >
                        <?= uiIcon('whatsapp', 18) ?>
                        <span><?= e($t['contact']['whatsapp_cta']) ?></span>
                    </a>
                </div>

                <div class="social-squares" data-reveal>
                    <a
                        href="<?= e(whatsappUrl($whatsappMsg)) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="social-square"
                        data-spotlight
                    >
                        <?= uiIcon('whatsapp', 26) ?>
                        <span><?= e($t['contact']['socials']['whatsapp']) ?></span>
                    </a>
                    <a
                        href="<?= e($siteConfig['socials']['linkedin']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="social-square"
                        data-spotlight
                    >
                        <?= uiIcon('linkedin', 26) ?>
                        <span><?= e($t['contact']['socials']['linkedin']) ?></span>
                    </a>
                    <a
                        href="<?= e($siteConfig['socials']['github']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="social-square"
                        data-spotlight
                    >
                        <?= uiIcon('github', 26) ?>
                        <span><?= e($t['contact']['socials']['github']) ?></span>
                    </a>
                    <a
                        href="<?= e($siteConfig['socials']['instagram']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="social-square"
                        data-spotlight
                    >
                        <?= uiIcon('instagram', 26) ?>
                        <span><?= e($t['contact']['socials']['instagram']) ?></span>
                    </a>
                    <a
                        href="mailto:<?= e($siteConfig['email']) ?>"
                        class="social-square"
                        data-spotlight
                    >
                        <?= uiIcon('mail', 26) ?>
                        <span><?= e($t['contact']['socials']['email']) ?></span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Minimalista -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <span class="footer-copy">
                &copy; 2005–<?= $currentYear ?> <a href="<?= e(SITE_CANONICAL_ORIGIN) ?>">2rdev.com.br</a> — <?= e($siteConfig['author_short']) ?>. <?= e($t['footer']['rights']) ?>
            </span>

            <div class="footer-right">
                <nav class="lang-switcher" aria-label="<?= e($t['nav']['lang_label']) ?>">
                    <?php foreach ($siteConfig['langs'] as $code => $info): ?>
                        <a
                            href="<?= e(langUrl($code)) ?>"
                            hreflang="<?= e($info['hreflang']) ?>"
                            lang="<?= e($info['html_lang']) ?>"
                            class="lang-btn<?= $code === $lang ? ' active' : '' ?>"
                            title="<?= e($info['label']) ?>"
                            <?= $code === $lang ? 'aria-current="page"' : '' ?>
                        >
                            <?= flagIcon($info['flag']) ?>
                            <span><?= e($info['short']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <a href="#perfil" class="logo logo-sm" aria-label="2Rdev">
                    <span class="logo-2r">2R</span><span class="logo-dev">dev</span>
                </a>
            </div>
        </div>
    </footer>

    <!-- Modal de Detalhes com Thumbnail Real Grande -->
    <div
        class="modal-backdrop"
        id="project-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="modal-title"
    >
        <div class="modal-dialog">
            <button type="button" class="modal-close" id="modal-close" aria-label="<?= e($t['portfolio']['modal_close']) ?>">
                <?= uiIcon('close', 20) ?>
            </button>

            <div class="modal-thumb-wrap" id="modal-thumb-wrap"></div>

            <div class="modal-body">
                <span class="section-tag" id="modal-tag"></span>
                <h3 class="modal-title" id="modal-title"></h3>
                <a href="#" target="_blank" rel="noopener noreferrer" class="modal-domain" id="modal-domain"></a>
                <p class="modal-summary" id="modal-summary"></p>

                <div class="modal-meta-grid">
                    <div class="modal-meta-box">
                        <small><?= e($t['portfolio']['modal_role']) ?></small>
                        <strong id="modal-role"></strong>
                    </div>
                    <div class="modal-meta-box">
                        <small><?= e($t['portfolio']['modal_year']) ?></small>
                        <strong id="modal-year"></strong>
                    </div>
                </div>

                <h4 class="modal-subtitle"><?= e($t['portfolio']['modal_highlights']) ?></h4>
                <ul class="modal-highlights" id="modal-highlights"></ul>

                <h4 class="modal-subtitle"><?= e($t['portfolio']['modal_stack']) ?></h4>
                <div class="tag-row" id="modal-tech"></div>

                <div class="modal-actions">
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary" id="modal-visit">
                        <span><?= e($t['portfolio']['modal_visit']) ?></span>
                        <?= uiIcon('external', 16) ?>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-gold" id="modal-quote">
                        <?= uiIcon('whatsapp', 16) ?>
                        <span><?= e($t['portfolio']['modal_quote']) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script id="portfolio-data" type="application/json"><?= $portfolioJsonPayload ?></script>
    <script src="<?= e(assetUrl('assets/js/main.js')) ?>" defer></script>
</body>
</html>
