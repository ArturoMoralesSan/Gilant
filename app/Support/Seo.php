<?php

namespace App\Support;

use App\Models\Contact;
use Illuminate\Support\Str;

/**
 * Datos SEO de las páginas públicas.
 *
 * Se envían como prop `seo` a Inertia. El Blade (resources/views/app.blade.php)
 * los imprime en el <head> para que los buscadores y redes sociales los lean
 * sin ejecutar JavaScript, y el componente SeoHead.vue los mantiene al navegar.
 */
class Seo
{
    public const SITE_NAME = 'Grupo Gilant';

    public const DEFAULT_IMAGE = '/images/og-default.png';

    /**
     * Normaliza los datos SEO de una página.
     *
     * @param  array{
     *     title: string,
     *     description?: string|null,
     *     path?: string,
     *     type?: string,
     *     image?: string|null,
     *     image_alt?: string|null,
     *     robots?: string,
     *     schema?: array<string, mixed>|null,
     * }  $data
     * @return array<string, mixed>
     */
    public static function make(array $data): array
    {
        $title = trim($data['title']);

        // Misma regla que el callback `title` de resources/js/app.ts.
        if (! str_contains($title, self::SITE_NAME)) {
            $title .= ' - '.self::SITE_NAME;
        }

        return [
            'title' => $title,
            'description' => self::excerpt($data['description'] ?? ''),
            'canonical' => self::url($data['path'] ?? request()->path()),
            'type' => $data['type'] ?? 'website',
            'image' => self::url($data['image'] ?? null) ?? self::url(self::DEFAULT_IMAGE),
            'image_alt' => $data['image_alt'] ?? self::SITE_NAME,
            'robots' => $data['robots'] ?? 'index, follow, max-image-preview:large',
            'schema' => $data['schema'] ?? null,
        ];
    }

    /**
     * URL absoluta a partir de una ruta relativa (las absolutas se conservan).
     */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = '/'.ltrim($path, '/');

        return rtrim(config('app.url'), '/').($path === '/' ? '/' : $path);
    }

    /**
     * Texto plano de máximo 160 caracteres para la meta descripción.
     */
    public static function excerpt(?string $text, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        return Str::limit($text, $limit - 3, '...');
    }

    /**
     * Referencia a la empresa para usar dentro de otros esquemas.
     *
     * @return array<string, string>
     */
    public static function organization(): array
    {
        return [
            '@type' => 'Organization',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
        ];
    }

    /**
     * Teléfono mexicano en formato internacional (+52 y 10 dígitos).
     * Ignora extensiones entre paréntesis y el "1" de móvil en desuso.
     */
    public static function phone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', preg_replace('/\(.*?\)/', '', $phone));

        if (strlen($digits) === 13 && str_starts_with($digits, '521')) {
            $digits = '52'.substr($digits, 3);
        }

        if (strlen($digits) === 10) {
            $digits = '52'.$digits;
        }

        return '+'.$digits;
    }

    /**
     * Ficha de negocio local (página de inicio).
     *
     * @return array<string, mixed>
     */
    public static function localBusiness(string $description, ?Contact $contact): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => self::url('/').'#negocio',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
            'logo' => self::url(self::DEFAULT_IMAGE),
            'image' => self::url(self::DEFAULT_IMAGE),
            'description' => $description,
            // Datos del portafolio de Grupo Gilant.
            'legalName' => 'Grupo Gilant del Noroeste, S.A. de C.V.',
            'slogan' => 'Construimos con madera donde la arquitectura se encuentra con la naturaleza.',
            'keywords' => 'construcción en madera, madera estructural, muelles de madera, marinas, decks, andadores, pérgolas, puentes de madera, cabañas, mass timber, obra exterior',
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $contact?->address,
                'addressLocality' => 'Durango',
                'addressRegion' => 'Durango',
                'addressCountry' => 'MX',
            ]),
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'México'],
                ['@type' => 'State', 'name' => 'Quintana Roo'],
                ['@type' => 'State', 'name' => 'Yucatán'],
                ['@type' => 'State', 'name' => 'Oaxaca'],
                ['@type' => 'State', 'name' => 'Baja California Sur'],
                ['@type' => 'State', 'name' => 'Nayarit'],
                ['@type' => 'State', 'name' => 'Guerrero'],
                ['@type' => 'State', 'name' => 'Sinaloa'],
                ['@type' => 'State', 'name' => 'Estado de México'],
                ['@type' => 'State', 'name' => 'Durango'],
            ],
            'knowsAbout' => [
                'Estructuras de madera y mass timber',
                'Muelles y marinas',
                'Puentes de madera',
                'Decks y andadores',
                'Pérgolas y arquitectura exterior',
                'Madera de pino tratada',
                'Maderas tropicales: tornillo, cumaru, ipe y teca',
            ],
            'email' => $contact?->email ?: 'info@gilant.com.mx',
            'telephone' => self::phone($contact?->phone_primary ?: '618 189 2080'),
            'sameAs' => array_values(array_filter([
                $contact?->facebook_url,
                $contact?->instagram_url,
            ])) ?: null,
        ]);
    }

    /**
     * Página de listado (productos, servicios, proyectos).
     *
     * @param  iterable<array{name: string, description?: string|null, image?: string|null, url: string}>  $items
     * @return array<string, mixed>
     */
    public static function collection(string $title, string $description, string $path, string $itemType, iterable $items): array
    {
        $list = [];

        foreach ($items as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => count($list) + 1,
                'item' => array_filter([
                    '@type' => $itemType,
                    'name' => $item['name'],
                    'description' => self::excerpt($item['description'] ?? '') ?: null,
                    'image' => self::url($item['image'] ?? null),
                    'url' => self::url($item['url']),
                ]),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'description' => $description,
            'url' => self::url($path),
            'inLanguage' => 'es-MX',
            'isPartOf' => self::website(),
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => count($list),
                'itemListElement' => $list,
            ],
        ];
    }
}
