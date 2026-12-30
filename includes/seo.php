<?php
declare(strict_types=1);

/**
 * SEO Técnico de nível Big Tech: canonical, hreflang, Open Graph, Twitter Card,
 * Fontes (Inter + Fira Code + Montserrat) e JSON-LD @graph unificado.
 */

function renderSeoHead(array $siteConfig, array $langMeta, string $lang, array $t, array $projects): void
{
    $canonical = canonicalUrl($lang);
    $meta = $t['meta'];
    $ogImage = $siteConfig['og_image'];
    $gaId = SITE_GA_ID;

    $portfolioItems = [];
    foreach ($projects as $index => $project) {
        $item = [
            '@type' => $project['schema_type'] ?? 'WebSite',
            'name' => $project['name'],
            'url' => $project['url'],
            'image' => SITE_CANONICAL_ORIGIN . '/' . ltrim($project['thumb'], '/'),
            'description' => $project['summary'][$lang],
            'creator' => ['@id' => SITE_CANONICAL_ORIGIN . '/#person'],
        ];
        if (($project['schema_type'] ?? '') === 'SoftwareApplication' || ($project['schema_type'] ?? '') === 'WebApplication') {
            $item['applicationCategory'] = 'BusinessApplication';
            $item['operatingSystem'] = 'Web';
        }
        $portfolioItems[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => $item,
        ];
    }

    $breadcrumbElements = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => '2Rdev',
            'item' => SITE_CANONICAL_ORIGIN . '/',
        ],
    ];
    if ($lang !== 'pt') {
        $breadcrumbElements[] = [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $langMeta['label'],
            'item' => $canonical,
        ];
    }

    $schemaGraph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => SITE_CANONICAL_ORIGIN . '/#website',
                'url' => SITE_CANONICAL_ORIGIN . '/',
                'name' => '2Rdev - ' . $siteConfig['author_short'],
                'description' => $meta['description'],
                'inLanguage' => $langMeta['html_lang'],
                'publisher' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization'],
            ],
            [
                '@type' => 'Organization',
                '@id' => SITE_CANONICAL_ORIGIN . '/#organization',
                'name' => '2Rdev',
                'url' => SITE_CANONICAL_ORIGIN . '/',
                'email' => $siteConfig['email'],
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $ogImage,
                    'width' => $siteConfig['og_image_width'],
                    'height' => $siteConfig['og_image_height'],
                ],
                'founder' => ['@id' => SITE_CANONICAL_ORIGIN . '/#person'],
                'sameAs' => array_values($siteConfig['socials']),
                'areaServed' => ['BR', 'US', 'ES'],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => $siteConfig['whatsapp_schema'],
                    'email' => $siteConfig['email'],
                    'contactType' => 'customer service',
                    'availableLanguage' => ['Portuguese', 'English', 'Spanish'],
                ],
            ],
            [
                '@type' => 'ProfessionalService',
                '@id' => SITE_CANONICAL_ORIGIN . '/#service',
                'name' => '2Rdev - ' . $siteConfig['author_short'],
                'url' => $canonical,
                'image' => $ogImage,
                'telephone' => $siteConfig['whatsapp_schema'],
                'email' => $siteConfig['email'],
                'serviceType' => $meta['service_type'],
                'provider' => ['@id' => SITE_CANONICAL_ORIGIN . '/#person'],
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'Brazil'],
                    ['@type' => 'Country', 'name' => 'United States'],
                    ['@type' => 'Country', 'name' => 'Spain'],
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $siteConfig['location_city'],
                    'addressRegion' => $siteConfig['location_region'],
                    'addressCountry' => $siteConfig['location_country'],
                ],
            ],
            [
                '@type' => 'Person',
                '@id' => SITE_CANONICAL_ORIGIN . '/#person',
                'name' => $siteConfig['author_full'],
                'givenName' => 'Renan',
                'familyName' => 'Ramadan Youssef Torres',
                'alternateName' => ['Renan Ramadan', '2Rdev'],
                'jobTitle' => $meta['schema_job_title'],
                'url' => SITE_CANONICAL_ORIGIN . '/',
                'email' => 'mailto:' . $siteConfig['email'],
                'image' => SITE_CANONICAL_ORIGIN . '/img/renan-ramadan.webp',
                'telephone' => $siteConfig['whatsapp_schema'],
                'description' => $meta['schema_description'],
                'homeLocation' => [
                    '@type' => 'Place',
                    'name' => $siteConfig['location_city'] . ', ' . $siteConfig['location_region'] . ', Brasil',
                ],
                'alumniOf' => [
                    [
                        '@type' => 'CollegeOrUniversity',
                        'name' => 'Estácio - Análise e Desenvolvimento de Sistemas',
                    ],
                    [
                        '@type' => 'EducationalOrganization',
                        'name' => 'Faculdades Integradas Simonsen - Técnico em Informática',
                    ],
                ],
                'knowsLanguage' => ['pt-BR', 'en-US', 'es-ES'],
                'knowsAbout' => [
                    'PHP',
                    'MySQL',
                    'HTMX',
                    'Bootstrap',
                    'JavaScript',
                    'HTML5',
                    'CSS3',
                    'TypeScript',
                    'REST APIs',
                    'Technical SEO',
                    'Schema.org',
                    'Core Web Vitals',
                    'MES/ERP',
                    'PCP',
                    'LAMP',
                    'Promob',
                    'Generative AI',
                    'AI-Assisted Engineering',
                    'LLM Integration',
                    'Google Gemini',
                    'OpenAI GPT',
                    'Anthropic Claude',
                ],
                'worksFor' => ['@id' => SITE_CANONICAL_ORIGIN . '/#organization'],
                'sameAs' => array_values($siteConfig['socials']),
            ],
            [
                '@type' => 'ProfilePage',
                '@id' => $canonical . '#profilepage',
                'url' => $canonical,
                'name' => $meta['title'],
                'description' => $meta['description'],
                'inLanguage' => $langMeta['html_lang'],
                'dateCreated' => '2024-01-01T00:00:00-03:00',
                'dateModified' => SITE_LAST_MODIFIED,
                'isPartOf' => ['@id' => SITE_CANONICAL_ORIGIN . '/#website'],
                'mainEntity' => ['@id' => SITE_CANONICAL_ORIGIN . '/#person'],
                'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical . '#breadcrumb',
                'itemListElement' => $breadcrumbElements,
            ],
            [
                '@type' => 'ItemList',
                '@id' => $canonical . '#portfolio',
                'name' => $t['portfolio']['h2_white'] . ' ' . $t['portfolio']['h2_accent'] . ' - 2Rdev',
                'numberOfItems' => count($portfolioItems),
                'itemListElement' => $portfolioItems,
            ],
        ],
    ];

    $jsonLd = json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060d12">
    <meta name="color-scheme" content="dark">
    <meta name="format-detection" content="telephone=no">

    <title><?= e($meta['title']) ?></title>
    <meta name="description" content="<?= e($meta['description']) ?>">
    <meta name="keywords" content="<?= e($meta['keywords']) ?>">
    <meta name="author" content="<?= e($siteConfig['author_full']) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?= e(canonicalUrl('pt')) ?>">
    <link rel="alternate" hreflang="en-US" href="<?= e(canonicalUrl('en')) ?>">
    <link rel="alternate" hreflang="es-ES" href="<?= e(canonicalUrl('es')) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e(canonicalUrl('pt')) ?>">
    <link rel="alternate" type="text/plain" title="LLMs Context" href="<?= e(SITE_CANONICAL_ORIGIN . '/llms.txt') ?>">

    <!-- Open Graph / Meta -->
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="2Rdev - <?= e($siteConfig['author_short']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:title" content="<?= e($meta['og_title']) ?>">
    <meta property="og:description" content="<?= e($meta['og_description']) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="<?= (int) $siteConfig['og_image_width'] ?>">
    <meta property="og:image:height" content="<?= (int) $siteConfig['og_image_height'] ?>">
    <meta property="og:image:alt" content="<?= e($meta['og_image_alt']) ?>">
    <meta property="og:locale" content="<?= e($langMeta['og_locale']) ?>">
<?php foreach ($siteConfig['langs'] as $code => $info): if ($code === $lang) continue; ?>
    <meta property="og:locale:alternate" content="<?= e($info['og_locale']) ?>">
<?php endforeach; ?>
    <meta property="profile:first_name" content="Renan">
    <meta property="profile:last_name" content="Ramadan Youssef Torres">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= e($canonical) ?>">
    <meta name="twitter:title" content="<?= e($meta['og_title']) ?>">
    <meta name="twitter:description" content="<?= e($meta['og_description']) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:image:alt" content="<?= e($meta['og_image_alt']) ?>">

    <!-- Icons & Manifest -->
    <link rel="icon" href="<?= e(assetUrl('img/favicon.ico')) ?>" sizes="any">
    <link rel="icon" href="<?= e(assetUrl('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= e(assetUrl('img/og-image.jpg')) ?>">
    <link rel="manifest" href="<?= e(assetUrl('site.webmanifest')) ?>">

    <!-- LCP Image Preload -->
    <link rel="preload" as="image" href="<?= e(assetUrl('img/renan-ramadan.webp')) ?>" fetchpriority="high">

    <!-- Fonts: Inter + Fira Code + Montserrat (logo 2Rdev) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&family=Montserrat:ital,wght@0,800;1,600&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?= e(assetUrl('assets/css/style.css')) ?>">

    <!-- Google Analytics GA4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gaId) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= e($gaId) ?>');
    </script>

    <!-- Structured Data (JSON-LD @graph) -->
    <script type="application/ld+json"><?= $jsonLd ?></script>
<?php
}
