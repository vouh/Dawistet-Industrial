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
    /** Keywords added to every page, after the page's own. */
    public const BASE_KEYWORDS = [
        'industrial insulation Kenya', 'refractory materials Kenya', 'thermal insulation Nairobi',
        'insulation suppliers in Kenya', 'refractory suppliers Nairobi', 'Dawistet Industrial',
    ];

    /** Page keywords followed by the site-wide ones, without duplicates. */
    public static function keywords(array|string|null $keywords): string
    {
        $own = is_array($keywords) ? $keywords : explode(',', (string) $keywords);

        return collect($own)->concat(self::BASE_KEYWORDS)
            ->map(fn ($k) => trim((string) $k))
            ->filter()
            ->unique(fn ($k) => mb_strtolower($k))
            ->take(30)
            ->implode(', ');
    }

    /** Search phrases people use for a product: name, category, uses, and buying intent in Kenya. */
    public static function productKeywords(Product $product): array
    {
        return [
            $product->name,
            "{$product->name} Kenya",
            "{$product->name} Nairobi",
            "{$product->name} price in Kenya",
            "buy {$product->name}",
            $product->spec ? "{$product->name} {$product->spec}" : null,
            $product->category?->name,
            $product->category ? "{$product->category->name} Kenya" : null,
            ...$product->usesList(),
        ];
    }

    /** The business, on every page: name, contact details and what it sells. */
    public static function business(): array
    {
        $site = config('site');

        return [
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => route('home').'#business',
            'name' => $site['company'],
            'alternateName' => 'Dawistet Industrial',
            'url' => route('home'),
            'logo' => asset('images/logo-email.jpg'),
            'image' => asset('images/boiler-installation.webp'),
            'description' => 'Supplier of thermal, refractory and acoustic insulation materials and installer of boilers, cladding, cyclones, incinerators, pizza ovens and roofing in Kenya.',
            'telephone' => '+'.$site['phone_intl'],
            'email' => $site['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Nairobi',
                'addressCountry' => 'KE',
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'Kenya'],
            'priceRange' => 'KES',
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
            'description' => $product->description,
            'image' => $product->image_url ? [$product->image_url] : null,
            'category' => $product->category?->name,
            'sku' => 'DW-'.$product->id,
            'brand' => ['@type' => 'Brand', 'name' => 'Dawistet Industrial'],
            'url' => $product->url(),
            // Google only accepts an offer with a price; products on request are listed without one.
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

    /** @param  Collection<int, Product>  $products */
    public static function productList(Collection $products): array
    {
        return [
            '@type' => 'ItemList',
            'name' => 'Industrial insulation and refractory products',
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
            'name' => 'Industrial installation services',
            'itemListElement' => $services->values()->map(fn (Service $s, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => array_filter([
                    '@type' => 'Service',
                    'name' => $s->title,
                    'description' => $s->text,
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
