<?php
declare(strict_types=1);

/**
 * Bandeiras vetoriais (BR, US, ES), ícones de UI e ícones monocromáticos da stack real do Renan.
 */

function flagIcon(string $code, int $width = 20, int $height = 14): string
{
    static $flagCounter = 0;
    $flagCounter++;
    $uid = 'flag-' . preg_replace('/[^a-z]/', '', $code) . '-' . $flagCounter;

    switch ($code) {
        case 'br':
            return <<<SVG
<svg class="flag-icon" width="{$width}" height="{$height}" viewBox="0 0 24 16" fill="none" aria-hidden="true" focusable="false">
  <clipPath id="{$uid}-clip"><rect width="24" height="16" rx="2"/></clipPath>
  <g clip-path="url(#{$uid}-clip)">
    <rect width="24" height="16" fill="#009B3A"/>
    <polygon points="12,2.2 21.2,8 12,13.8 2.8,8" fill="#FEDF00"/>
    <circle cx="12" cy="8" r="3.6" fill="#002776"/>
    <path d="M8.55 7.45C10.5 6.85 13.5 7.15 15.5 8.55" stroke="#FFFFFF" stroke-width="0.95" stroke-linecap="round"/>
  </g>
  <rect x="0.35" y="0.35" width="23.3" height="15.3" rx="1.8" stroke="rgba(255,255,255,0.22)" stroke-width="0.7"/>
</svg>
SVG;

        case 'us':
            return <<<SVG
<svg class="flag-icon" width="{$width}" height="{$height}" viewBox="0 0 24 16" fill="none" aria-hidden="true" focusable="false">
  <clipPath id="{$uid}-clip"><rect width="24" height="16" rx="2"/></clipPath>
  <g clip-path="url(#{$uid}-clip)">
    <rect width="24" height="16" fill="#FFFFFF"/>
    <rect y="0" width="24" height="1.23" fill="#B22234"/>
    <rect y="2.46" width="24" height="1.23" fill="#B22234"/>
    <rect y="4.92" width="24" height="1.23" fill="#B22234"/>
    <rect y="7.38" width="24" height="1.23" fill="#B22234"/>
    <rect y="9.84" width="24" height="1.23" fill="#B22234"/>
    <rect y="12.3" width="24" height="1.23" fill="#B22234"/>
    <rect y="14.77" width="24" height="1.23" fill="#B22234"/>
    <rect width="10.4" height="8.62" fill="#3C3B6E"/>
    <circle cx="2" cy="1.8" r="0.52" fill="#FFFFFF"/>
    <circle cx="4.1" cy="1.8" r="0.52" fill="#FFFFFF"/>
    <circle cx="6.2" cy="1.8" r="0.52" fill="#FFFFFF"/>
    <circle cx="8.3" cy="1.8" r="0.52" fill="#FFFFFF"/>
    <circle cx="3.05" cy="3.5" r="0.52" fill="#FFFFFF"/>
    <circle cx="5.15" cy="3.5" r="0.52" fill="#FFFFFF"/>
    <circle cx="7.25" cy="3.5" r="0.52" fill="#FFFFFF"/>
    <circle cx="2" cy="5.2" r="0.52" fill="#FFFFFF"/>
    <circle cx="4.1" cy="5.2" r="0.52" fill="#FFFFFF"/>
    <circle cx="6.2" cy="5.2" r="0.52" fill="#FFFFFF"/>
    <circle cx="8.3" cy="5.2" r="0.52" fill="#FFFFFF"/>
    <circle cx="3.05" cy="6.9" r="0.52" fill="#FFFFFF"/>
    <circle cx="5.15" cy="6.9" r="0.52" fill="#FFFFFF"/>
    <circle cx="7.25" cy="6.9" r="0.52" fill="#FFFFFF"/>
  </g>
  <rect x="0.35" y="0.35" width="23.3" height="15.3" rx="1.8" stroke="rgba(255,255,255,0.22)" stroke-width="0.7"/>
</svg>
SVG;

        case 'es':
            return <<<SVG
<svg class="flag-icon" width="{$width}" height="{$height}" viewBox="0 0 24 16" fill="none" aria-hidden="true" focusable="false">
  <clipPath id="{$uid}-clip"><rect width="24" height="16" rx="2"/></clipPath>
  <g clip-path="url(#{$uid}-clip)">
    <rect width="24" height="16" fill="#AA151B"/>
    <rect y="4" width="24" height="8" fill="#F1BF00"/>
    <rect x="5.4" y="5.8" width="2.9" height="4.1" rx="0.8" fill="#C60B1E" stroke="#8C0E16" stroke-width="0.4"/>
    <rect x="5.8" y="6.2" width="1.05" height="1.5" fill="#F4EFE6"/>
    <rect x="6.85" y="6.2" width="1.05" height="1.5" fill="#AD1519"/>
    <rect x="5.8" y="7.7" width="1.05" height="1.6" fill="#F1BF00"/>
    <circle cx="6.85" cy="7.9" r="0.45" fill="#0055A4"/>
    <path d="M5.7 5.6C6.1 5.0 7.6 5.0 8.0 5.6" stroke="#AA151B" stroke-width="0.6" stroke-linecap="round"/>
    <rect x="4.5" y="5.8" width="0.5" height="4.2" fill="#B8860B"/>
    <rect x="8.7" y="5.8" width="0.5" height="4.2" fill="#B8860B"/>
  </g>
  <rect x="0.35" y="0.35" width="23.3" height="15.3" rx="1.8" stroke="rgba(255,255,255,0.22)" stroke-width="0.7"/>
</svg>
SVG;

        default:
            return '';
    }
}

function uiIcon(string $name, int $size = 20, string $class = ''): string
{
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $paths = [
        'whatsapp' => '<path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.89 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41Z"/>',
        'linkedin' => '<path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/>',
        'github' => '<path fill="currentColor" d="M12 .5a12 12 0 0 0-3.79 23.39c.6.11.82-.26.82-.58v-2.04c-3.34.73-4.04-1.61-4.04-1.61-.55-1.39-1.34-1.76-1.34-1.76-1.09-.75.08-.73.08-.73 1.21.08 1.84 1.24 1.84 1.24 1.07 1.84 2.81 1.31 3.5 1 .11-.78.42-1.31.76-1.61-2.67-.3-5.47-1.33-5.47-5.93 0-1.31.47-2.38 1.24-3.22-.12-.3-.54-1.52.12-3.17 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.3-1.23 3.3-1.23.66 1.65.24 2.87.12 3.17.77.84 1.24 1.91 1.24 3.22 0 4.61-2.81 5.62-5.48 5.92.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A12 12 0 0 0 12 .5Z"/>',
        'instagram' => '<path fill="currentColor" d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.43.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23a3.7 3.7 0 0 1-.9 1.38c-.42.42-.82.68-1.38.9-.43.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.43-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.43-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63a5.87 5.87 0 0 0-2.13 1.38A5.87 5.87 0 0 0 .63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91a5.87 5.87 0 0 0 1.38 2.13 5.87 5.87 0 0 0 2.13 1.38c.76.3 1.64.5 2.91.56 1.28.06 1.69.07 4.95.07s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.87 5.87 0 0 0 2.13-1.38 5.87 5.87 0 0 0 1.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.87 5.87 0 0 0-1.38-2.13A5.87 5.87 0 0 0 19.86.63c-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0Zm0 5.84a6.16 6.16 0 1 0 0 12.32 6.16 6.16 0 0 0 0-12.32ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.41-10.41a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88Z"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'copy' => '<rect x="9" y="9" width="12" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'check' => '<path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="m5 12 4.5 4.5L19 7"/>',
        'arrow-right' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>',
        'arrow-up-right' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>',
        'external' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6M10 14 20 4M20 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4"/>',
        'eye' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/>',
        'code' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m8 17-5-5 5-5m8 0 5 5-5 5m-3-12-2 14"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
        'erp' => '<rect x="3" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M14 17.5h7M17.5 14v7"/>',
        'menu' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>',
        'chevron-down' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>',
    ];

    $inner = $paths[$name] ?? '';
    return '<svg' . $cls . ' width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/**
 * Ícones SVG monocromáticos da stack (estilo Alisson Lima).
 */
function skillIcon(string $name, int $size = 34): string
{
    $icons = [
        'php' => '<ellipse cx="16" cy="16" rx="14" ry="8.5" fill="none" stroke="currentColor" stroke-width="1.9"/><text x="16" y="19.5" text-anchor="middle" font-family="Fira Code, monospace" font-size="9.5" font-weight="700" fill="currentColor">php</text>',
        'mysql' => '<ellipse cx="16" cy="8.5" rx="9" ry="3.6" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.9" d="M7 8.5v7c0 2 4 3.6 9 3.6s9-1.6 9-3.6v-7M7 15.5v7c0 2 4 3.6 9 3.6s9-1.6 9-3.6v-7"/>',
        'html5' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M6 5h20l-2 19-8 3-8-3L6 5Z"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M21 10H11.5l.4 5h8.2l-.7 6.2L16 22.3l-3.4-1.1-.2-2.2"/>',
        'css3' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M6 5h20l-2 19-8 3-8-3L6 5Z"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M11 10h10l-.8 5h-7.8l-.2 2.8 3.8 1.4 3.5-1.4.4-2.8"/>',
        'js' => '<rect x="5" y="5" width="22" height="22" rx="3" fill="none" stroke="currentColor" stroke-width="1.9"/><text x="16" y="21" text-anchor="middle" font-family="Inter, sans-serif" font-size="11.5" font-weight="800" fill="currentColor">JS</text>',
        'htmx' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m10 10-5 6 5 6m12-12 5 6-5 6m-4-14-4 16"/>',
        'bootstrap' => '<rect x="5" y="5" width="22" height="22" rx="5" fill="none" stroke="currentColor" stroke-width="1.9"/><text x="16" y="21.2" text-anchor="middle" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="currentColor">B</text>',
        'api' => '<circle cx="8" cy="16" r="3" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="24" cy="9" r="3" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="24" cy="23" r="3" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="M11 14.8 21.2 10.2M11 17.2l10.2 4.6"/>',
        'ts' => '<rect x="5" y="5" width="22" height="22" rx="3" fill="none" stroke="currentColor" stroke-width="1.9"/><text x="16" y="21" text-anchor="middle" font-family="Inter, sans-serif" font-size="11.5" font-weight="800" fill="currentColor">TS</text>',
        'git' => '<circle cx="11" cy="9" r="2.6" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="11" cy="23" r="2.6" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="21" cy="13" r="2.6" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.9" d="M11 11.6v8.8M21 15.6c0 3.2-2.5 5.4-7.4 6.6"/>',
        'github' => '<path fill="currentColor" transform="translate(4,4)" d="M12 .5a12 12 0 0 0-3.79 23.39c.6.11.82-.26.82-.58v-2.04c-3.34.73-4.04-1.61-4.04-1.61-.55-1.39-1.34-1.76-1.34-1.76-1.09-.75.08-.73.08-.73 1.21.08 1.84 1.24 1.84 1.24 1.07 1.84 2.81 1.31 3.5 1 .11-.78.42-1.31.76-1.61-2.67-.3-5.47-1.33-5.47-5.93 0-1.31.47-2.38 1.24-3.22-.12-.3-.54-1.52.12-3.17 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.3-1.23 3.3-1.23.66 1.65.24 2.87.12 3.17.77.84 1.24 1.91 1.24 3.22 0 4.61-2.81 5.62-5.48 5.92.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A12 12 0 0 0 12 .5Z"/>',
        'vscode' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M22 5.5v21l5-2.5V8l-5-2.5Zm0 1.5L7.5 21 5 19.2l17-12.2ZM5 12.8 7.5 11 22 25 5 12.8Z"/>',
        'linux' => '<rect x="5" y="7" width="22" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="m10 13 4 3-4 3m6 0h5"/>',
        'apache' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M10 26c4-9 8-15 15-20-1 8-5 14-12 18m-3 2 2-6m4-2 5-1"/>',
        'seo' => '<circle cx="14.5" cy="14.5" r="7.5" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m20.5 20.5 5 5M11.5 16l2.2-2.2 2 1.8 2.8-3.4"/>',
        'gemini' => '<path fill="currentColor" d="M16 4c.4 5.9 6.1 11.6 12 12-5.9.4-11.6 6.1-12 12-.4-5.9-6.1-11.6-12-12 5.9-.4 11.6-6.1 12-12Z"/>',
        'gpt' => '<g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><circle cx="16" cy="16" r="4.1"/><polygon points="16,5.2 25.3,10.6 25.3,21.4 16,26.8 6.7,21.4 6.7,10.6"/><path d="M16 5.2v6.7M25.3 10.6l-5.8 3.3M25.3 21.4l-5.8-3.3M16 26.8v-6.7M6.7 21.4l5.8-3.3M6.7 10.6l5.8 3.3"/></g>',
        'claude' => '<g stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><line x1="16" y1="5" x2="16" y2="27"/><line x1="5" y1="16" x2="27" y2="16"/><line x1="8.2" y1="8.2" x2="23.8" y2="23.8"/><line x1="23.8" y1="8.2" x2="8.2" y2="23.8"/><line x1="11.8" y1="5.8" x2="20.2" y2="26.2"/><line x1="20.2" y1="5.8" x2="11.8" y2="26.2"/><line x1="5.8" y1="11.8" x2="26.2" y2="20.2"/><line x1="5.8" y1="20.2" x2="26.2" y2="11.8"/></g>',
        'tinymce' => '<rect x="5" y="6" width="22" height="20" rx="3" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M9.5 12h13M9.5 16.5h9M9.5 21h11"/>',
        'swiper' => '<rect x="4" y="8" width="9" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8" opacity=".55"/><rect x="11" y="6" width="10" height="20" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><rect x="19" y="8" width="9" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8" opacity=".55"/>',
        'erp' => '<rect x="5" y="5" width="9" height="9" rx="2" fill="none" stroke="currentColor" stroke-width="1.9"/><rect x="18" y="5" width="9" height="9" rx="2" fill="none" stroke="currentColor" stroke-width="1.9"/><rect x="5" y="18" width="9" height="9" rx="2" fill="none" stroke="currentColor" stroke-width="1.9"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M18 22.5h9m-4.5-4.5v9"/>',
    ];

    $inner = $icons[$name] ?? '<circle cx="16" cy="16" r="10" fill="none" stroke="currentColor" stroke-width="1.9"/>';
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 32 32" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}
