<?php
/** Builds the SEO tags in <head>. The texts are in data/seo.php. */

/** Address of the website, without a slash at the end. */
function site_url(): string
{
    if (data('seo')['site_url']) {
        return rtrim(data('seo')['site_url'], '/');
    }
    $https = ($_SERVER['HTTPS'] ?? 'off') !== 'off' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $folder;
}

/** Full address of a page such as "work.php" or "project.php?slug=lumen". */
function page_url(string $page): string
{
    return site_url() . '/' . ($page === 'index.php' ? '' : $page);
}

/**
 * Title, description, image and address of the current page.
 * $page is the page's data; $entry is the project or article, if there is one.
 */
function seo(array $page, ?array $entry, string $slug): array
{
    $seo  = data('seo');
    $file = basename($_SERVER['SCRIPT_NAME']);
    $key  = $entry ? "$file?slug=$slug" : $file;
    $found = http_response_code() !== 404;

    $title       = $page['title'];
    $description = $page['description'];

    $type = match ($file) {
        'article.php' => 'article',
        'service.php' => 'service',
        default       => 'project',
    };
    if ($entry && $type === 'service') {
        $key = service_url($slug); // services/seo
    }

    if ($entry) {
        $values = [];
        foreach ($entry as $name => $value) {
            if (is_string($value)) {
                $values['{' . $name . '}'] = $value;
            }
        }
        $title       = strtr($seo["{$type}_title"], $values);
        $description = strtr($seo["{$type}_description"], $values);
    }
    if ($found) {
        $title       = $seo['pages'][$key]['title'] ?? $title;
        $description = $seo['pages'][$key]['description'] ?? $description;
    }

    $image = $entry['cover'] ?? $seo['share_image'];
    // Social platforms prefer jpg: use the 1200px "-og.jpg" copy when there is one.
    $path = null;
    foreach (["$image-og.jpg", "$image.jpg", "$image.webp"] as $file) {
        if (is_file(__DIR__ . "/../assets/images/$file")) {
            $path = "assets/images/$file";
            break;
        }
    }
    if ($path === null) { // cover not uploaded yet
        $path = 'assets/images/' . $seo['share_image'] . '.jpg';
    }
    $size  = @getimagesize(__DIR__ . "/../$path");

    return [
        'title'       => $title,
        'description' => $description,
        'url'         => page_url($key),
        'image'       => $size ? site_url() . "/$path" : '',
        'width'       => $size[0] ?? 0,
        'height'      => $size[1] ?? 0,
        'type'        => $file === 'article.php' ? 'article' : 'website',
        'kind'        => $entry ? $type : null, // article, service or project
        'index'       => $found && $seo['allow_indexing'],
        'found'       => $found,
    ];
}

/** Structured data for Google (JSON-LD). */
function seo_schema(array $meta, ?array $entry): string
{
    $home = page_url('index.php');
    $brand = [
        '@type'     => 'Organization',
        '@id'       => "$home#organization",
        'name'      => site('name'),
        'url'       => $home,
        'email'     => site('email'),
        'telephone' => site('phone'),
        'address'   => implode(', ', site('address')),
        'sameAs'    => array_values(site('social')),
    ];
    if (site('logo')) {
        $brand['logo'] = site_url() . '/' . (site('logo_light') ?: site('logo')); // Google shows logos on white
    }
    $graph = [
        $brand,
        ['@type' => 'WebSite', '@id' => "$home#website", 'url' => $home, 'name' => site('name'), 'publisher' => ['@id' => "$home#organization"]],
    ];

    if ($entry) {
        $kind = $meta['kind'] ?? 'project';
        $isArticle = $kind === 'article';
        $parent = ['article' => 'journal.php', 'service' => 'services.php'][$kind] ?? 'work.php';
        $crumb = fn (int $position, string $name, string $url) => ['@type' => 'ListItem', 'position' => $position, 'name' => $name, 'item' => $url];

        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                $crumb(1, 'Home', $home),
                $crumb(2, site('nav')[$parent] ?? ucfirst(basename($parent, '.php')), page_url($parent)),
                $crumb(3, $entry['title'], $meta['url']),
            ],
        ];
        if ($kind === 'service') {
            // A service page: the service, its price range in USD, and its questions and answers
            $item = [
                '@type'       => 'Service',
                'name'        => $entry['title'],
                'serviceType' => $entry['title'],
                'description' => $entry['summary'],
                'url'         => $meta['url'],
                'provider'    => ['@id' => "$home#organization"],
                'areaServed'  => ['@type' => 'Country', 'name' => 'United States'],
            ];
            if (!empty($entry['prices'])) {
                $item['offers'] = [
                    '@type'         => 'AggregateOffer',
                    'priceCurrency' => 'USD',
                    'lowPrice'      => min($entry['prices']),
                    'highPrice'     => max($entry['prices']),
                ];
            }
        } else {
            $item = [
                '@type'            => $isArticle ? 'BlogPosting' : 'CreativeWork',
                'headline'         => $entry['title'],
                'description'      => $entry['summary'],
                'url'              => $meta['url'],
                'mainEntityOfPage' => $meta['url'],
                'author'           => ['@id' => "$home#organization"],
                'publisher'        => ['@id' => "$home#organization"],
            ];
        }
        if ($meta['image']) {
            $item['image'] = $meta['image'];
        }
        if ($isArticle) {
            $item['datePublished'] = $entry['date'];
        }
        $graph[] = $item;

        if (!empty($entry['faq'])) {
            $graph[] = [
                '@type'      => 'FAQPage',
                'mainEntity' => array_map(fn ($question) => [
                    '@type'          => 'Question',
                    'name'           => $question['title'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $question['text']],
                ], $entry['faq']),
            ];
        }
    }

    return json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
    );
}
