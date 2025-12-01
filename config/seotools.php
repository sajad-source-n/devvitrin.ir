<?php
/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'inertia' => env('SEO_TOOLS_INERTIA', false),

    'meta' => [
        'defaults' => [
            'title'        => "نمونه‌کار سئو فروشگاهی",
            'titleBefore'  => false,
            'description'  => 'این صفحه یک نمونه‌کار برای نمایش توانایی در پیاده‌سازی سئو حرفه‌ای در یک پروژه فروشگاهی است و در موتورهای جستجو ایندکس نمی‌شود.',
            'separator'    => ' | ',
            'keywords'     => ['نمونه‌کار', 'سئو فروشگاهی', 'SEO', 'meta tags'],
            'canonical'    => false,
            'robots'       => 'noindex, nofollow',
        ],

        'webmaster_tags' => [
            'google'    => null,
            'bing'      => null,
            'alexa'     => null,
            'pinterest' => null,
            'yandex'    => null,
            'norton'    => null,
        ],

        'add_notranslate_class' => false,
    ],

    'opengraph' => [
        'defaults' => [
            'title'       => 'نمونه‌کار سئو فروشگاهی',
            'description' => 'دمویی از پیاده‌سازی OpenGraph برای پروژه فروشگاهی؛ این صفحه noindex است.',
            'url'         => false,
            'type'        => 'website',
            'site_name'   => 'نمونه‌کار سئو',
            'images'      => [],
        ],
    ],

    'twitter' => [
        'defaults' => [
            //'card' => 'summary_large_image',
            //'site' => '@YourTwitter',
        ],
    ],

    'json-ld' => [
        'defaults' => [
            'title'       => 'نمونه‌کار سئو فروشگاهی',
            'description' => 'اجرای کامل JSON-LD Schema برای یک ساختار فروشگاهی – این صفحه در موتورهای جستجو ایندکس نمی‌شود.',
            'url'         => false,
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];
