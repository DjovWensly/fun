<?php
declare(strict_types=1);

// Bump this when you change CSS/JS so browsers (and InfinityFree's cache) fetch the new files.
const GP_ASSET_VERSION = '19';

/** Display info for each game (the rules live in inc/games/*.php). 'art' is a small SVG drawing. */
function gp_catalog(): array
{
    $tile = function (int $x, int $y, int $rot, array $top, array $bottom): string {
        $pip = function (array $pos, int $oy): string {
            $map = [1 => [9, 9], 2 => [17, 9], 3 => [25, 9], 4 => [9, 17], 5 => [17, 17], 6 => [25, 17], 7 => [9, 25], 8 => [17, 25], 9 => [25, 25]];
            $s = '';
            foreach ($pos as $p) {
                $s .= '<circle cx="' . $map[$p][0] . '" cy="' . ($map[$p][1] + $oy) . '" r="3"/>';
            }
            return $s;
        };
        return '<g transform="translate(' . $x . ' ' . $y . ') rotate(' . $rot . ' 17 34)">'
            . '<rect x="1" y="1" width="32" height="66" rx="5" fill="#fbf7ec" stroke="#14110d" stroke-width="2"/>'
            . '<line x1="6" y1="34" x2="28" y2="34" stroke="#6a6255" stroke-width="1.5"/>'
            . '<g fill="#14110d">' . $pip($top, 0) . $pip($bottom, 33) . '</g></g>';
    };

    return [
        'dominoes' => [
            'art_class' => 'art-felt',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true">'
                . $tile(12, 10, -12, [1, 5, 9], [1, 3, 7, 9]) . $tile(44, 12, 14, [1, 3, 4, 6, 7, 9], [5]) . '</svg>',
        ],
        'truthdare' => [
            'art_class' => 'art-cards',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" font-family="Archivo, Arial, sans-serif" font-weight="900">'
                . '<g transform="rotate(-10 30 48)"><rect x="10" y="16" width="40" height="58" rx="5" fill="#edf2fb" stroke="#14110d" stroke-width="2"/>'
                . '<text x="30" y="56" text-anchor="middle" font-size="30" fill="#1f4592">?</text></g>'
                . '<g transform="rotate(9 60 44)"><rect x="40" y="12" width="40" height="58" rx="5" fill="#fbece6" stroke="#14110d" stroke-width="2"/>'
                . '<text x="60" y="52" text-anchor="middle" font-size="30" fill="#c4381d">!</text></g></svg>',
        ],
        'tictactoe' => [
            'art_class' => 'art-grid',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" stroke-linecap="round">'
                . '<g stroke="#1f4592" stroke-width="5"><path d="M18 18l14 14M32 18l-14 14"/><path d="M42 42l14 14M56 42l-14 14"/><path d="M66 66l10 10M76 66l-10 10"/></g>'
                . '<g fill="none" stroke="#c4381d" stroke-width="5"><circle cx="49" cy="25" r="8"/><circle cx="25" cy="61" r="8"/></g>'
                . '<path d="M12 12L80 80" stroke="#e3a21a" stroke-width="3" opacity=".8"/></svg>',
        ],
        'whoofus' => [
            'art_class' => 'art-pink',
            'scripts' => ['assets/js/games/poll-common.js'],
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" font-family="Archivo, Arial, sans-serif" font-weight="900">'
                . '<g stroke="#14110d" stroke-width="2"><circle cx="30" cy="34" r="11" fill="#fbf7ec"/><path d="M12 72c2-14 10-21 18-21s16 7 18 21z" fill="#1f4592"/>'
                . '<circle cx="60" cy="34" r="11" fill="#fbf7ec"/><path d="M42 72c2-14 10-21 18-21s16 7 18 21z" fill="#c4381d"/></g>'
                . '<text x="45" y="20" text-anchor="middle" font-size="22" fill="#14110d">?</text></svg>',
        ],
        'wouldrather' => [
            'art_class' => 'art-split',
            'scripts' => ['assets/js/games/poll-common.js'],
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" font-family="Archivo, Arial, sans-serif" font-weight="900">'
                . '<rect x="8" y="18" width="34" height="54" rx="5" fill="#1f4592" stroke="#14110d" stroke-width="2"/>'
                . '<rect x="48" y="18" width="34" height="54" rx="5" fill="#c4381d" stroke="#14110d" stroke-width="2"/>'
                . '<text x="25" y="53" text-anchor="middle" font-size="22" fill="#fff">A</text><text x="65" y="53" text-anchor="middle" font-size="22" fill="#fff">B</text></svg>',
        ],
        'mystery' => [
            'art_class' => 'art-mystery',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" font-family="Archivo, Arial, sans-serif" font-weight="900" font-size="15" text-anchor="middle">'
                . '<g stroke="#14110d" stroke-width="2">'
                . '<rect x="8" y="22" width="22" height="22" rx="3" fill="#2f7d4f"/><rect x="34" y="22" width="22" height="22" rx="11" fill="#e3a21a"/><rect x="60" y="22" width="22" height="22" rx="3" fill="#d9ccb4"/>'
                . '<rect x="8" y="50" width="22" height="22" rx="3" fill="#fffaf0"/><rect x="34" y="50" width="22" height="22" rx="3" fill="#fffaf0"/><rect x="60" y="50" width="22" height="22" rx="3" fill="#fffaf0"/></g>'
                . '<text x="19" y="38" fill="#fff">M</text><text x="45" y="38" fill="#14110d">O</text><text x="71" y="38" fill="#14110d">T</text>'
                . '<text x="45" y="66" fill="#14110d">?</text></svg>',
        ],
        'plusmoins' => [
            'art_class' => 'art-plusmoins',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" font-family="Archivo, Arial, sans-serif" font-weight="900" text-anchor="middle">'
                . '<rect x="18" y="16" width="54" height="58" rx="6" fill="#fffaf0" stroke="#14110d" stroke-width="2"/>'
                . '<text x="45" y="56" font-size="28" fill="#14110d">?</text>'
                . '<path d="M45 4l9 10h-18z" fill="#2f7d4f" stroke="#14110d" stroke-width="2" stroke-linejoin="round"/>'
                . '<path d="M45 86l9-10h-18z" fill="#c4381d" stroke="#14110d" stroke-width="2" stroke-linejoin="round"/></svg>',
        ],
        'duo' => [
            'art_class' => 'art-duo',
            'art' => '',
        ],
        'drawguess' => [
            'art_class' => 'art-paper',
            'art' => '<svg viewBox="0 0 90 90" width="86" height="86" aria-hidden="true" stroke-linecap="round" stroke-linejoin="round">'
                . '<path d="M14 62c8-20 16-30 24-18s14 6 20-8" fill="none" stroke="#c4381d" stroke-width="4"/>'
                . '<path d="M16 30c6-6 12-6 16 0" fill="none" stroke="#1f4592" stroke-width="3"/>'
                . '<g transform="rotate(40 62 46)"><rect x="56" y="14" width="12" height="52" rx="2" fill="#e3a21a" stroke="#14110d" stroke-width="2"/>'
                . '<path d="M56 66l6 12 6-12z" fill="#fbf7ec" stroke="#14110d" stroke-width="2"/><path d="M60 74l2 4 2-4z" fill="#14110d"/></g></svg>',
        ],
    ];
}

/** The little logo next to the site name: a domino tile, slightly tilted. */
function gp_logo(): string
{
    return '<svg width="18" height="30" viewBox="0 0 18 30" aria-hidden="true"><g transform="rotate(-8 9 15)">'
        . '<rect x="1.5" y="1.5" width="15" height="27" rx="3" fill="#f2ebdd" stroke="#f2ebdd"/>'
        . '<line x1="4" y1="15" x2="14" y2="15" stroke="#1c1915" stroke-width="1.2"/>'
        . '<g fill="#1c1915"><circle cx="9" cy="8" r="1.8"/><circle cx="5.8" cy="19.5" r="1.6"/><circle cx="12.2" cy="24" r="1.6"/></g></g></svg>';
}

/** French text printed in the HTML itself (search engines read it; the page script then switches language). */
function gp_seo(string $key): string
{
    static $texts = null;
    if ($texts === null) {
        $texts = json_decode((string)@file_get_contents(GP_ROOT . '/data/seo.json'), true) ?: [];
    }
    $custom = gp_setting($key);
    if (is_array($custom) && !empty($custom['fr'])) {
        return (string)$custom['fr'];
    }
    return (string)($texts[$key] ?? '');
}

/** https://host of this site, also behind InfinityFree's proxy. */
function gp_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $host = preg_replace('/[^A-Za-z0-9.:-]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return ($https ? 'https' : 'http') . '://' . $host;
}

function gp_header(string $titleKey, string $extraTitle = ''): void
{
    $home = (string)gp_setting('home_url');
    // Pages are always re-checked by the browser, so after an update they point to the new
    // CSS/JS files (those are versioned with GP_ASSET_VERSION and can stay cached).
    if (!headers_sent()) {
        header('Cache-Control: no-cache, must-revalidate');
    }
    $page = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    $indexable = in_array($page, ['index.php', 'local.php'], true) && $extraTitle === '';
    $url = gp_base_url() . '/' . ($page === 'index.php' ? '' : $page);
    ?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#1c1915">
  <title><?= $extraTitle !== '' ? gp_h($extraTitle) . ' · ' : '' ?><?= gp_h(gp_seo('site_title') ?: 'Soirée Jeux') ?><?= $page === 'index.php' ? ' · ' . gp_h(gp_seo('seo_title_tail')) : ($page === 'local.php' ? ' · ' . gp_h(gp_seo('seo_local')) : '') ?></title>
<?php if ($indexable): ?>
  <meta name="description" content="<?= gp_h(gp_seo('description')) ?>">
  <link rel="canonical" href="<?= gp_h($url) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= gp_h(gp_seo('site_title')) ?>">
  <meta property="og:description" content="<?= gp_h(gp_seo('description')) ?>">
  <meta property="og:url" content="<?= gp_h($url) ?>">
  <meta property="og:locale" content="fr_FR">
<?php else: ?>
  <!-- game tables, admin and diagnostics change all the time and are private: keep them out of search results -->
  <meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?= gp_icon_tags() ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&display=swap">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= GP_ASSET_VERSION ?>">
  <script>window.GP_CONFIG = <?= json_encode(gp_public_config(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><?= gp_logo() ?><span data-i18n="<?= gp_h($titleKey) ?>"></span></a>
  <div class="topbar-right">
    <?php if ($home !== ''): ?><a class="home-link" href="<?= gp_h($home) ?>" data-i18n="back_home"></a><?php endif; ?>
    <div class="lang-switch">
      <button type="button" data-lang="fr">FR</button>
      <button type="button" data-lang="en">EN</button>
      <button type="button" data-lang="ht" title="Kreyòl ayisyen">KR</button>
    </div>
  </div>
</header>
<?php
}

/**
 * Browser-tab icon. Put your own files in the img/ folder and they are used automatically:
 *   img/favicon.ico (or img/favicon.png / img/favicon.svg) and img/apple-touch-icon.png (phone home screen).
 * Without them, a small domino drawing is used.
 */
function gp_icon_tags(): string
{
    $tags = '';
    $types = ['favicon.ico' => 'image/x-icon', 'favicon.png' => 'image/png', 'favicon.svg' => 'image/svg+xml'];
    foreach ($types as $file => $mime) {
        $path = GP_ROOT . '/img/' . $file;
        if (is_file($path)) {
            // ?v=... so browsers notice when you replace the file
            $tags .= '  <link rel="icon" type="' . $mime . '" href="img/' . $file . '?v=' . filemtime($path) . '">' . "\n";
            break;
        }
    }
    if ($tags === '') {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 30"><rect x="1" y="1" width="16" height="28" rx="3" fill="#fbf7ec" stroke="#1c1915" stroke-width="2"/><line x1="4" y1="15" x2="14" y2="15" stroke="#1c1915"/><g fill="#1c1915"><circle cx="9" cy="8" r="2"/><circle cx="6" cy="20" r="2"/><circle cx="12" cy="24" r="2"/></g></svg>';
        $tags .= '  <link rel="icon" href="data:image/svg+xml,' . rawurlencode($svg) . '">' . "\n";
    }
    $touch = GP_ROOT . '/img/apple-touch-icon.png';
    if (is_file($touch)) {
        $tags .= '  <link rel="apple-touch-icon" href="img/apple-touch-icon.png?v=' . filemtime($touch) . '">' . "\n";
    }
    return $tags;
}

/**
 * Bottom of every page. The text comes from admin.php > Settings > "Footer text"
 * ({year} and {site} are replaced), or the built-in text in assets/js/common.js (key footer_text).
 */
function gp_footer(): void
{
    $home = (string)gp_setting('home_url');
    ?>
<footer class="site-footer">
  <p data-i18n="footer_text"></p>
  <?php if ($home !== ''): ?><p><a href="<?= gp_h($home) ?>" data-i18n="back_home"></a></p><?php endif; ?>
</footer>
</body>
</html>
<?php
}
