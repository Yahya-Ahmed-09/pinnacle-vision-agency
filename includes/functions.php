<?php
/** Small helpers shared by all pages. */

/** Escape text for HTML output. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Read a value from includes/config.php. */
function site(string $key): mixed
{
    static $config = null;
    $config ??= require __DIR__ . '/config.php';

    return $config[$key];
}

/** Load a content file from /data. {brand}, {city} and {email} are filled in from config.php. */
function data(string $name): array
{
    static $cache = [];

    if (!isset($cache[$name])) {
        $values = ['{brand}' => site('name'), '{city}' => site('city'), '{email}' => site('email')];
        $content = require __DIR__ . "/../data/$name.php";
        array_walk_recursive($content, function (&$text) use ($values) {
            if (is_string($text)) {
                $text = strtr($text, $values);
            }
        });
        $cache[$name] = $content;
    }

    return $cache[$name];
}

/** The brand colours and fonts from config.php as CSS variables. */
function brand_css(): string
{
    $colors = site('colors');
    $block = function (string $selector, array $variables): string {
        $lines = '';
        foreach ($variables as $name => $value) {
            $lines .= "--$name:$value;";
        }

        return "$selector{{$lines}}";
    };

    $css = $block(':root', $colors['light'] + [
        'accent'          => $colors['accent'],
        'on-accent'       => $colors['on_accent'],
        'paper'           => $colors['light']['background'],
        'ink'             => $colors['light']['text'],
        'brand-font'      => '"' . site('font') . '"',
        'brand-font-mono' => '"' . site('font_mono') . '"',
    ]);

    return $css . $block(':root[data-theme="dark"]', $colors['dark'] + ['accent' => $colors['accent_dark']]);
}

/** The favicon from config.php, or the first letter of the brand on the accent colour. */
function favicon(): string
{
    if (site('favicon')) {
        return site('favicon');
    }
    $colors = site('colors');
    $svg = sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="7" fill="%s"/><text x="16" y="23" text-anchor="middle" font-family="Arial,sans-serif" font-weight="700" font-size="20" fill="%s">%s</text></svg>',
        $colors['accent'], $colors['on_accent'], e(mb_substr(site('name'), 0, 1))
    );

    return 'data:image/svg+xml,' . rawurlencode($svg);
}

/** CSS/JS URL with a version, so browsers fetch changed files. */
function asset(string $path): string
{
    $file = __DIR__ . "/../assets/$path";

    return "assets/$path?v=" . (is_file($file) ? filemtime($file) : 1);
}

/**
 * Responsive <img> from assets/images. Smaller copies are named
 * "name-512.webp", "name-1024.webp" and so on (400-2048), and are picked up automatically.
 */
function image(string $name, string $alt = '', string $sizes = '100vw', bool $lazy = true, string $class = ''): string
{
    static $cache = [];

    $dir = __DIR__ . '/../assets/images/';
    if (!is_file($dir . $name . '.webp')) {
        $name = site('placeholder_image'); // the real image has not been uploaded yet
    }

    if (!isset($cache[$name])) {
        [$width, $height] = getimagesize($dir . $name . '.webp');
        $srcset = [];
        foreach ([400, 512, 600, 683, 700, 768, 772, 800, 900, 1024, 1200, 1400, 2048] as $w) {
            if (is_file("$dir$name-$w.webp")) {
                $srcset[] = "assets/images/$name-$w.webp {$w}w";
            }
        }
        $srcset[] = "assets/images/$name.webp {$width}w";
        $cache[$name] = [$width, $height, implode(', ', $srcset)];
    }
    [$width, $height, $srcset] = $cache[$name];

    return sprintf(
        '<img src="assets/images/%s.webp" srcset="%s" sizes="%s" width="%d" height="%d" alt="%s"%s%s draggable="false">',
        $name, $srcset, e($sizes), $width, $height, e($alt),
        $lazy ? ' loading="lazy"' : '',
        $class ? ' class="' . $class . '"' : ''
    );
}

/** Wrap every word in a span so it can be revealed one by one. */
function split_words(string $text): string
{
    $words = array_map(fn ($word) => '<span class="split">' . e($word) . '</span>', explode(' ', $text));

    return implode(' ', $words);
}

/** Wrap every letter in a span, keeping words unbroken. */
function split_letters(string $text): string
{
    $words = array_map(function ($word) {
        $letters = array_map(fn ($letter) => '<span class="split">' . e($letter) . '</span>', mb_str_split($word));

        return '<span class="nowrap">' . implode('', $letters) . '</span>';
    }, explode(' ', $text));

    return implode(' ', $words);
}

/** 1 => "01" */
function two_digits(int $number): string
{
    return str_pad((string) $number, 2, '0', STR_PAD_LEFT);
}

/** Render a file from /partials with its own variables. */
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require __DIR__ . "/../partials/$name.php";
}

/** The entry after $slug, going back to the first one at the end. */
function next_entry(array $entries, string $slug): string
{
    $slugs = array_keys($entries);
    $index = array_search($slug, $slugs, true);

    return $slugs[($index + 1) % count($slugs)];
}

/** Address of a service page: "services/seo", or "service.php?slug=seo" when pretty_urls is off in config.php. */
function service_url(string $slug): string
{
    return site('pretty_urls') ? "services/$slug" : "service.php?slug=$slug";
}

/** One service from data/service-list.php by its slug, or null. */
function find_service(string $slug): ?array
{
    foreach (data('service-list') as $service) {
        if ($service['slug'] === $slug) {
            return $service;
        }
    }

    return null;
}

/** The starting price of a service ("From $1,499"), from the first package on the Services page. */
function service_price(string $name): string
{
    foreach (data('services')['packages'] as $group) {
        if ($group['service'] === $name) {
            return $group['plans'][0]['price'] ?? '';
        }
    }

    return '';
}

/** Send the 404 page and stop. */
function not_found(): never
{
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}
