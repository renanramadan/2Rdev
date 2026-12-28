<?php
declare(strict_types=1);

/**
 * Configurações centrais do portfólio 2Rdev.
 */

const SITE_CANONICAL_ORIGIN = 'https://www.2rdev.com.br';
const SITE_GA_ID = 'G-3GWC4P004E';
const SITE_SUPPORTED_LANGS = ['pt', 'en', 'es'];
const SITE_START_YEAR = 2005;
const SITE_LAST_MODIFIED = '2026-12-28T00:25:00-03:00';

$siteConfig = [
    'brand' => '2Rdev',
    'author_full' => 'Renan Ramadan Youssef Torres',
    'author_short' => 'Renan Ramadan',
    'email' => 'renanramadan@gmail.com',
    'whatsapp_digits' => '5521964380356',
    'whatsapp_display_pt' => '(21) 96438-0356',
    'whatsapp_display_intl' => '+55 (21) 96438-0356',
    'whatsapp_schema' => '+55-21-96438-0356',
    'location_city' => 'Rio de Janeiro',
    'location_region' => 'RJ',
    'location_country' => 'BR',
    'og_image' => SITE_CANONICAL_ORIGIN . '/img/og-image-1200x630.jpg',
    'og_image_width' => 1200,
    'og_image_height' => 630,
    'socials' => [
        'linkedin' => 'https://www.linkedin.com/in/renanramadan/',
        'github' => 'https://github.com/renanramadan',
        'instagram' => 'https://www.instagram.com/2r.dev',
    ],
    'langs' => [
        'pt' => [
            'code' => 'pt',
            'hreflang' => 'pt-BR',
            'html_lang' => 'pt-BR',
            'og_locale' => 'pt_BR',
            'flag' => 'br',
            'short' => 'PT',
            'label' => 'Português (Brasil)',
            'country' => 'Brasil',
        ],
        'en' => [
            'code' => 'en',
            'hreflang' => 'en-US',
            'html_lang' => 'en-US',
            'og_locale' => 'en_US',
            'flag' => 'us',
            'short' => 'EN',
            'label' => 'English (US)',
            'country' => 'United States',
        ],
        'es' => [
            'code' => 'es',
            'hreflang' => 'es-ES',
            'html_lang' => 'es-ES',
            'og_locale' => 'es_ES',
            'flag' => 'es',
            'short' => 'ES',
            'label' => 'Español (España)',
            'country' => 'España',
        ],
    ],
];

$yearsExperience = max(21, (int) date('Y') - SITE_START_YEAR);
$currentYear = (int) date('Y');

$requestedLang = isset($_GET['lang']) && is_string($_GET['lang'])
    ? strtolower(trim($_GET['lang']))
    : 'pt';
$lang = in_array($requestedLang, SITE_SUPPORTED_LANGS, true) ? $requestedLang : 'pt';
$langMeta = $siteConfig['langs'][$lang];

$httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
$isLocal = str_contains($httpHost, 'localhost')
    || str_contains($httpHost, '127.0.0.1')
    || str_ends_with($httpHost, '.local');

$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$detectedDir = rtrim(dirname($scriptName), '/');
$basePath = ($detectedDir === '' || $detectedDir === '.') ? '' : $detectedDir;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function assetUrl(string $path): string
{
    global $basePath;
    $clean = ltrim($path, '/');
    $abs = dirname(__DIR__) . '/' . $clean;
    $version = is_file($abs) ? (string) filemtime($abs) : '1';
    return ($basePath !== '' ? $basePath : '') . '/' . $clean . '?v=' . $version;
}

function canonicalUrl(string $targetLang): string
{
    if ($targetLang === 'en') {
        return SITE_CANONICAL_ORIGIN . '/en/';
    }
    if ($targetLang === 'es') {
        return SITE_CANONICAL_ORIGIN . '/es/';
    }
    return SITE_CANONICAL_ORIGIN . '/';
}

function langUrl(string $targetLang): string
{
    global $isLocal, $basePath;
    $prefix = $basePath !== '' ? $basePath : '';

    if ($isLocal) {
        return $targetLang === 'pt' ? ($prefix . '/') : ($prefix . '/?lang=' . $targetLang);
    }

    if ($targetLang === 'en') {
        return $prefix . '/en/';
    }
    if ($targetLang === 'es') {
        return $prefix . '/es/';
    }
    return $prefix === '' ? '/' : $prefix . '/';
}

function whatsappUrl(string $message = ''): string
{
    global $siteConfig;
    $base = 'https://wa.me/' . $siteConfig['whatsapp_digits'];
    if ($message === '') {
        return $base;
    }
    return $base . '?text=' . rawurlencode($message);
}
