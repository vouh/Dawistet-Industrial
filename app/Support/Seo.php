<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Search-engine data for the public site: keywords and schema.org JSON-LD
 * (the structured data Google reads to understand products, services and the business).
 */
class Seo
{
    /**
     * Brand + Kenya industry phrases added to every page after the page's own keywords.
     * Helps Google/Chrome match “Dawistet”, “Dawistet Industrial”, and related product searches.
     */
    public const BASE_KEYWORDS = [
        // Brand (exact + common variants people type)
        'Dawistet',
        'Dawistet Industrial',
        'Dawistet Technology Industrial Limited',
        'Dawistet Technology',
        'Dawistet Kenya',
        'Dawistet Nairobi',
        'Dawistettechnology',
        // Core catalogue / services
        'industrial insulation Kenya',
        'refractory materials Kenya',
        'thermal insulation Nairobi',
        'insulation suppliers in Kenya',
        'refractory suppliers Nairobi',
        'rockwool Kenya',
        'ceramic fibre Kenya',
        'fire bricks Kenya',
        'boiler insulation Kenya',
        'industrial cladding Kenya',
    ];

    /** Page keywords followed by the site-wide ones, without duplicates. */
    public static function keywords(array|string|null $keywords): string
    {
        $own = is_array($keywords) ? $keywords : explode(',', (string) $keywords);

        return collect($own)->concat(self::BASE_KEYWORDS)
            ->map(fn ($k) => trim((string) $k))
            ->filter()
            ->unique(fn ($k) => mb_strtolower($k))
            ->take(40)
            ->implode(', ');
    }

    /** Search phrases people use for a product: name, category, uses, brand, and buying intent in Kenya. */
    public static function productKeywords(Product $product): array
    {
        $name = $product->name;
        $category = $product->category?->name;

        return array_values(array_filter([
            $name,
            "{$name} Kenya",
            "{$name} Nairobi",
            "{$name} price Kenya",
            "{$name} price in Kenya",
            "buy {$name} Kenya",
            "{$name} supplier Kenya",
            "{$name} Dawistet",
            "Dawistet {$name}",
            $product->spec ? "{$name} {$product->spec}" : null,
            $category,
            $category ? "{$category} Kenya" : null,
            $category ? "{$category} Nairobi" : null,
            $category ? "buy {$category} Kenya" : null,
            ...$product->usesList(),
            'Dawistet Industrial products',
            'insulation materials Kenya',
        ]));
    }

    /** Keywords for a service detail page. */
    public static function serviceKeywords(Service $service): array
    {
        return array_values(array_filter([
            $service->title,
            "{$service->title} Kenya",
            "{$service->title} Nairobi",
            "{$service->title} Dawistet",
            'Dawistet '.$service->title,
            'industrial installation Kenya',
            'insulation installation Kenya',
            'Dawistet Industrial services',
            ...(($service->points && is_array($service->points)) ? array_slice($service->points, 0, 6) : []),
        ]));
    }

    /** The business, on every page: name, contact details and what it sells. */
    public static function business(): array
    {
        $site = config('site');

        return [
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => route('home').'#business',
            'name' => $site['company'],
            'legalName' => $site['company'],
            'alternateName' => [
                'Dawistet',
                'Dawistet Industrial',
                'Dawistet Technology Industrial',
                'Dawistet Technology Industrial Limited',
            ],
            'url' => route('home'),
            'logo' => asset('images/logo-email.jpg'),
            'image' => asset('images/boiler-installation.webp'),
            'description' => 'Dawistet Technology Industrial Limited (Dawistet Industrial) supplies thermal, refractory and acoustic insulation materials and installs boilers, cladding, cyclones, incinerators, pizza ovens and roofing across Kenya.',
            'telephone' => '+'.$site['phone_intl'],
            'email' => $site['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['location'] ?? 'Industrial Area',
                'addressLocality' => 'Nairobi',
                'addressRegion' => 'Nairobi',
                'addressCountry' => 'KE',
            ],
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'Kenya'],
                ['@type' => 'City', 'name' => 'Nairobi'],
            ],
            'priceRange' => 'KES',
            'knowsAbout' => [
                'Thermal insulation',
                'Refractory materials',
                'Acoustic insulation',
                'Industrial cladding',
                'Boiler installation',
                'Cyclone installation',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+'.$site['phone_intl'],
                'contactType' => 'sales',
                'areaServed' => 'KE',
                'availableLanguage' => ['English', 'Swahili'],
            ],
        ];
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => route('home').'#website',
            'name' => 'Dawistet Industrial',
            'alternateName' => [
                'Dawistet',
                'Dawistet Technology Industrial Limited',
            ],
            'url' => route('home'),
            'publisher' => ['@id' => route('home').'#business'],
            'inLanguage' => 'en-KE',
        ];
    }

    public static function product(Product $product): array
    {
        return array_filter([
            '@type' => 'Product',
            '@id' => $product->url().'#product',
            'name' => $product->name,
            'description' => Str::limit(strip_tags((string) $product->description), 300),
            'image' => $product->image_url ? [$product->image_url] : null,
            'category' => $product->category?->name,
            'sku' => 'DW-'.$product->id,
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Dawistet Industrial',
                'alternateName' => 'Dawistet',
            ],
            'url' => $product->url(),
            'keywords' => implode(', ', array_slice(self::productKeywords($product), 0, 12)),
            // Google rich results need a numeric price; products on request omit offers.
            'offers' => $product->price ? [
                '@type' => 'Offer',
                'url' => $product->url(),
                'price' => $product->price,
                'priceCurrency' => 'KES',
                'availability' => 'https://schema.org/InStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => ['@id' => route('home').'#business'],
            ] : null,
        ]);
    }

    public static function service(Service $service): array
    {
        return array_filter([
            '@type' => 'Service',
            '@id' => $service->url().'#service',
            'name' => $service->title,
            'description' => Str::limit(strip_tags((string) ($service->summary ?: $service->text)), 300),
            'url' => $service->url(),
            'image' => $service->image_url,
            'serviceType' => $service->title,
            'provider' => ['@id' => route('home').'#business'],
            'brand' => ['@type' => 'Brand', 'name' => 'Dawistet Industrial'],
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'Kenya'],
                ['@type' => 'City', 'name' => 'Nairobi'],
            ],
        ]);
    }

    /** @param  Collection<int, Product>  $products */
    public static function productList(Collection $products): array
    {
        return [
            '@type' => 'ItemList',
            'name' => 'Dawistet Industrial insulation and refractory products',
            'itemListElement' => $products->values()->map(fn (Product $p, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $p->url(),
                'name' => $p->name,
            ])->all(),
        ];
    }

    /** @param  Collection<int, Service>  $services */
    public static function services(Collection $services): array
    {
        return [
            '@type' => 'ItemList',
            'name' => 'Dawistet Industrial installation services',
            'itemListElement' => $services->values()->map(fn (Service $s, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => array_filter([
                    '@type' => 'Service',
                    'name' => $s->title,
                    'description' => Str::limit(strip_tags((string) ($s->summary ?: $s->text)), 200),
                    'url' => $s->url(),
                    'image' => $s->image_url,
                    'serviceType' => $s->title,
                    'provider' => ['@id' => route('home').'#business'],
                    'areaServed' => ['@type' => 'Country', 'name' => 'Kenya'],
                ]),
            ])->all(),
        ];
    }

    /** @param  array<string, string>  $trail  label => url, from Home down to the current page */
    public static function breadcrumbs(array $trail): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($trail)->keys()->map(fn ($label, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $label,
                'item' => $trail[$label],
            ])->all(),
        ];
    }

    /** One JSON-LD graph for the page, safe to print inside a <script> tag. */
    public static function graph(array $schema): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => [self::business(), self::website(), ...$schema]],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP,
        );
    }

    /** Absolute URL for a share image given as a site path, stored path or URL. */
    public static function imageUrl(?string $image): string
    {
        return match (true) {
            ! $image => asset('images/boiler-installation.webp'),
            Str::startsWith($image, ['http://', 'https://']) => $image,
            default => asset($image),
        };
    }
}
