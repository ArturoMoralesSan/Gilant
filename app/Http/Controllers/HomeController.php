<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Faq;
use App\Support\Seo;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    
public function index(): Response
{
    /*
    |--------------------------------------------------------------------------
    | Banner principal
    |--------------------------------------------------------------------------
    */

    $banner = Banner::query()
        ->where('position', 'home')
        ->where('is_active', true)
        ->where(function ($query) {
            $query->whereNull('starts_at')
                ->orWhere('starts_at', '<=', now());
        })
        ->where(function ($query) {
            $query->whereNull('ends_at')
                ->orWhere('ends_at', '>=', now());
        })
        ->orderBy('sort_order')
        ->orderBy('id')
        ->first();

    if ($banner) {
        $banner->image_url = Storage::disk('public')
            ->url($banner->image);
    }

    /*
    |--------------------------------------------------------------------------
    | Productos
    |--------------------------------------------------------------------------
    */

    $products = Product::query()
        ->with([
            'gallery.images',
            'variants' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
        ])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->limit(4)
        ->get([
            'id',
            'name',
            'slug',
            'short_description',
            'material',
            'treatment',
            'retention',
            'retention_unit',
        ])
        ->map(function (Product $product) {
            $images = $product->gallery?->images ?? collect();

            $image = $images->firstWhere('is_primary', true)
                ?? $images->first();

            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'short_description' => $product->short_description,

                'material' => $product->material,
                'treatment' => $product->treatment,
                'retention' => $product->retention,
                'retention_unit' => $product->retention_unit,

                'image_url' => $image
                    ? Storage::disk('public')->url($image->file)
                    : null,

                'image_alt' => $image?->alt ?: $product->name,

                'variants' => $product->variants
                    ->map(function ($variant) {
                        return [
                            'id' => $variant->id,
                            'name' => $variant->name,
                        ];
                    })
                    ->values(),
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Servicios
    |--------------------------------------------------------------------------
    */

    $services = Service::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->limit(4)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Proyectos
    |--------------------------------------------------------------------------
    */

    $projects = Project::query()
        ->with(['gallery.images'])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->limit(5)
        ->get([
            'id',
            'name',
            'slug',
            'description',
        ])
        ->map(function (Project $project) {
            $images = $project->gallery?->images ?? collect();

            $image = $images->firstWhere('is_primary', true);

            if (!$image) {
                $image = $images->first();
            }

            return [
                'id' => $project->id,
                'name' => $project->name,
                'slug' => $project->slug,
                'short_description' => $project->description,

                'image_url' => $image
                    ? Storage::disk('public')->url($image->file)
                    : null,

                'image_alt' => $image?->alt ?: $project->name,
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Acerca de nosotros
    |--------------------------------------------------------------------------
    */

    $about = About::query()
        ->with(['gallery.images'])
        ->first();

    if ($about) {
        $images = $about->gallery?->images ?? collect();

        $about = [
            'id' => $about->id,
            'who_we_are' => $about->who_we_are,
            'history' => $about->history,

            'gallery_images' => $images
                ->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'file' => $image->file,
                        'url' => Storage::disk('public')->url($image->file),
                        'alt' => $image->alt,
                        'is_primary' => $image->is_primary,
                        'sort_order' => $image->sort_order,
                    ];
                })
                ->values(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Clientes
    |--------------------------------------------------------------------------
    */

    $clients = Client::query()
        ->orderBy('id')
        ->get()
        ->map(function (Client $client) {
            return [
                'id' => $client->id,
                'name' => $client->name,

                'logo_url' => $client->logo
                    ? Storage::disk('public')->url($client->logo)
                    : null,
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Contacto
    |--------------------------------------------------------------------------
    */

    $contact = Contact::query()->first();

    /*
    |--------------------------------------------------------------------------
    | Opciones del formulario de cotización (catálogo completo)
    |--------------------------------------------------------------------------
    */

    $quoteOptions = [
        'products' => Product::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name']),

        'services' => Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name']),
    ];

    /*
    |--------------------------------------------------------------------------
    | Respuesta Inertia
    |--------------------------------------------------------------------------
    */

    $seoDescription = 'Más de 10 años construyendo en madera estructural: muelles, decks, pérgolas, puentes y cabañas para hoteles y desarrollos turísticos en todo México.';

    return Inertia::render('Welcome', [
        'seo' => Seo::make([
            'title' => 'Construcción en madera estructural y obra exterior | Grupo Gilant',
            'description' => $seoDescription,
            'path' => '/',
            'image_alt' => 'Grupo Gilant, construcción en madera estructural',
            'schema' => Seo::localBusiness($seoDescription, $contact),
        ]),
        'banner' => $banner,
        'products' => $products,
        'services' => $services,
        'projects' => $projects,
        'clients' => $clients,
        'contact' => $contact,
        'about' => $about,
        'quoteOptions' => $quoteOptions,
    ]);
}


    public function nosotros(): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Banner de Nosotros
        |--------------------------------------------------------------------------
        */

        $banner = Banner::query()
            ->where('position', 'about')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner) {
            $banner->image_url = Storage::disk('public')
                ->url($banner->image);
        }

        /*
        |--------------------------------------------------------------------------
        | Información de Nosotros
        |--------------------------------------------------------------------------
        */

        $about = About::query()
            ->with([
                'values',
                'gallery.images',
            ])
            ->first();

        if ($about) {
            $about->setAttribute(
                'gallery_images',
                $about->gallery?->images
                    ->map(function ($image) {
                        return [
                            'id' => $image->id,
                            'file' => $image->file,
                            'url' => Storage::disk('public')
                                ->url($image->file),
                            'alt' => $image->alt,
                            'is_primary' => $image->is_primary,
                            'sort_order' => $image->sort_order,
                        ];
                    })
                    ->values()
                    ->all() ?? []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $seoTitle = 'Nosotros | Especialistas en construcción con madera | Grupo Gilant';
        $seoDescription = 'Grupo Gilant del Noroeste: más de 10 años en construcción con madera estructural y obra exterior, de la planeación y el diseño a la instalación.';

        return Inertia::render('About', [
            'seo' => Seo::make([
                'title' => $seoTitle,
                'description' => $seoDescription,
                'path' => '/nosotros',
                'image' => $banner?->image_url,
                'image_alt' => $banner?->alt_text ?: 'Historia de Grupo Gilant',
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'AboutPage',
                    'name' => $seoTitle,
                    'description' => $seoDescription,
                    'url' => Seo::url('/nosotros'),
                    'inLanguage' => 'es-MX',
                    'isPartOf' => Seo::website(),
                    'about' => Seo::organization(),
                ],
            ]),
            'banner' => $banner,
            'about' => $about,
        ]);
    }

    public function products(): Response
    {
        // Grupo Gilant no publica catálogo: sin productos activos la página no existe.
        abort_unless(Product::query()->where('is_active', true)->exists(), 404);

        /*
        |--------------------------------------------------------------------------
        | Banner de Productos
        |--------------------------------------------------------------------------
        */

        $banner = Banner::query()
            ->where('position', 'products')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner) {
            $banner->image_url = Storage::disk('public')
                ->url($banner->image);
        }

        /*
        |--------------------------------------------------------------------------
        | Catálogo de Productos
        |--------------------------------------------------------------------------
        */

        $products = Product::query()
            ->with([
                'gallery.images',
                'variants' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'short_description',
            ])
            ->map(function (Product $product) {
                $images = $product->gallery?->images ?? collect();

                $image = $images->firstWhere('is_primary', true)
                    ?? $images->first();

                return [
                    'id' => $product->id,
                    'slug' => $product->slug,
                    'title' => $product->name,
                    'description' => $product->short_description,
                    'image' => $image
                        ? Storage::disk('public')->url($image->file)
                        : null,
                    'imageAlt' => $image?->alt ?: $product->name,

                    // Variantes activas del producto.
                    'variants' => $product->variants
                        ->map(function ($variant) {
                            return [
                                'id' => $variant->id,
                                'name' => $variant->name,
                            ];
                        })
                        ->values(),
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $seoTitle = 'Productos de madera para construcción | Grupo Gilant';
        $seoDescription = 'Catálogo de productos de madera de Grupo Gilant para estructuras, decks, muelles y obra exterior, con maderas de alta calidad y envío a todo México.';

        return Inertia::render('Products', [
            'seo' => Seo::make([
                'title' => $seoTitle,
                'description' => $seoDescription,
                'path' => '/productos',
                'image' => $banner?->image_url,
                'image_alt' => $banner?->alt_text ?: 'Productos de madera de Grupo Gilant',
                'schema' => Seo::collection($seoTitle, $seoDescription, '/productos', 'Product', $products->map(fn ($p) => [
                    'name' => $p['title'],
                    'description' => $p['description'],
                    'image' => $p['image'],
                    'url' => '/productos/'.$p['slug'],
                ])),
            ]),
            'banner' => $banner,
            'products' => $products,
        ]);
    }


    public function services(): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Banner de Servicios
        |--------------------------------------------------------------------------
        */

        $banner = Banner::query()
            ->where('position', 'services')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner) {
            $banner->image_url = Storage::disk('public')
                ->url($banner->image);
        }

        /*
        |--------------------------------------------------------------------------
        | Catálogo de Servicios
        |--------------------------------------------------------------------------
        */

        $services = Service::query()
            ->with(['gallery.images'])
            ->where('is_active', true)
            ->whereIn('category', ['proyectos', 'maquila'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'description',
                'category',
            ])
            ->map(function (Service $service) {
                $images = $service->gallery?->images ?? collect();

                $image = $images->firstWhere('is_primary', true);

                if (!$image) {
                    $image = $images->first();
                }

                return [
                    'id' => $service->id,
                    'slug' => $service->slug,
                    'title' => $service->name,
                    'category' => $service->category,
                    'description' => $service->description,
                    'image' => $image
                        ? Storage::disk('public')->url($image->file)
                        : null,
                    'imageAlt' => $image?->alt ?: $service->name,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | Separación por Categoría
        |--------------------------------------------------------------------------
        */

        $projects = $services
            ->where('category', 'proyectos')
            ->values();

        $maquila = $services
            ->where('category', 'maquila')
            ->values();

            /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $seoTitle = 'Muelles, decks, pérgolas y estructuras de madera | Grupo Gilant';
        $seoDescription = 'Diseñamos y construimos muelles y marinas, decks, pérgolas, muros de contención, puentes, cabañas y estructuras de madera mass timber en todo México.';

        return Inertia::render('Services', [
            'seo' => Seo::make([
                'title' => $seoTitle,
                'description' => $seoDescription,
                'path' => '/servicios',
                'image' => $banner?->image_url,
                'image_alt' => $banner?->alt_text ?: 'Servicios de Grupo Gilant',
                'schema' => Seo::collection($seoTitle, $seoDescription, '/servicios', 'Service', $projects->concat($maquila)->map(fn ($s) => [
                    'name' => $s['title'],
                    'description' => $s['description'],
                    'image' => $s['image'],
                    'url' => '/servicios/'.$s['slug'],
                ])),
            ]),
            'banner' => $banner,
            'projects' => $projects,
            'maquila' => $maquila,
        ]);
    }

    public function projects(): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Banner de Proyectos
        |--------------------------------------------------------------------------
        */

        $banner = Banner::query()
            ->where('position', 'projects')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($banner) {
            $banner->image_url = Storage::disk('public')
                ->url($banner->image);
        }

        /*
        |--------------------------------------------------------------------------
        | Catálogo de Proyectos
        |--------------------------------------------------------------------------
        */

        $projects = Project::query()
            ->with(['gallery.images'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'description',
            ])
            ->map(function (Project $project) {
                $images = $project->gallery?->images ?? collect();

                $image = $images->firstWhere('is_primary', true);

                if (!$image) {
                    $image = $images->first();
                }

                return [
                    'id' => $project->id,
                    'slug' => $project->slug,
                    'title' => $project->name,
                    'description' => $project->description,
                    'image' => $image
                        ? Storage::disk('public')->url($image->file)
                        : null,
                    'imageAlt' => $image?->alt ?: $project->name,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $seoTitle = 'Proyectos de construcción en madera | Grupo Gilant';
        $seoDescription = 'Proyectos de Grupo Gilant: muelles, marinas, decks, puentes y estructuras de madera para desarrollos residenciales, turísticos y comerciales en México.';

        return Inertia::render('Projects', [
            'seo' => Seo::make([
                'title' => $seoTitle,
                'description' => $seoDescription,
                'path' => '/proyectos',
                'image' => $banner?->image_url,
                'image_alt' => $banner?->alt_text ?: 'Proyectos de Grupo Gilant',
                'schema' => Seo::collection($seoTitle, $seoDescription, '/proyectos', 'CreativeWork', $projects->map(fn ($p) => [
                    'name' => $p['title'],
                    'description' => $p['description'],
                    'image' => $p['image'],
                    'url' => '/proyectos/'.$p['slug'],
                ])),
            ]),
            'banner' => $banner,
            'projects' => $projects,
        ]);
    }

    public function showProduct(string $slug): Response
    {
        $product = Product::query()
            ->with([
                'variants' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
                'gallery.images',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $images = $product->gallery?->images ?? collect();

        $gallery = $images->map(function ($image) use ($product) {
            return [
                'id' => $image->id,
                'url' => Storage::disk('public')->url($image->file),
                'alt' => $image->alt ?: $product->name,
                'is_primary' => $image->is_primary,
            ];
        })->values();

        $primaryImage = $gallery->firstWhere('is_primary', true);

        $variants = $product->variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'name' => $variant->name,
                'length' => $variant->length,
                'length_unit' => $variant->length_unit,
                'diameter' => $variant->diameter,
                'diameter_unit' => $variant->diameter_unit,
                'width' => $variant->width,
                'width_unit' => $variant->width_unit,
                'thickness' => $variant->thickness,
                'thickness_unit' => $variant->thickness_unit,
                'specifications' => $variant->specifications ?? [],
            ];
        })->values();

        $mainImage = $primaryImage['url'] ?? $gallery->first()['url'] ?? null;
        $seoDescription = Seo::excerpt($product->short_description ?: $product->description)
            ?: "Conoce las características y especificaciones de {$product->name} en Grupo Gilant.";

        return Inertia::render('ProductShow', [
            'seo' => Seo::make([
                'title' => "{$product->name} | Grupo Gilant",
                'description' => $seoDescription,
                'path' => '/productos/'.$product->slug,
                'type' => 'product',
                'image' => $mainImage,
                'image_alt' => $primaryImage['alt'] ?? $product->name,
                'schema' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'Product',
                    'name' => $product->name,
                    'description' => $seoDescription,
                    'image' => $gallery->pluck('url')->all() ?: null,
                    'material' => $product->material,
                    'url' => Seo::url('/productos/'.$product->slug),
                    'brand' => ['@type' => 'Brand', 'name' => Seo::SITE_NAME],
                ]),
            ]),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'short_description' => $product->short_description,
                'description' => $product->description,
                'material' => $product->material,
                'treatment' => $product->treatment,
                'retention' => $product->retention,
                'retention_unit' => $product->retention_unit,
                'gallery' => $gallery,
                'main_image' => $primaryImage['url'] ?? $gallery->first()['url'] ?? null,
                'variants' => $variants,
            ],
        ]);
    }

    public function showService(string $slug): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Servicio
        |--------------------------------------------------------------------------
        */

        $service = Service::query()
            ->with([
                'gallery.images',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Galería de imágenes
        |--------------------------------------------------------------------------
        */

        $images = $service->gallery?->images ?? collect();

        $gallery = $images->map(function ($image) use ($service) {
            return [
                'id' => $image->id,
                'url' => Storage::disk('public')->url($image->file),
                'alt' => $image->alt ?: $service->name,
                'is_primary' => $image->is_primary,
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Imagen principal
        |--------------------------------------------------------------------------
        */

        $primaryImage = $gallery->firstWhere('is_primary', true);

        /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $mainImage = $primaryImage['url'] ?? $gallery->first()['url'] ?? null;
        $seoDescription = Seo::excerpt($service->description)
            ?: "Conoce el servicio de {$service->name} de Grupo Gilant y descubre nuestras soluciones en construcción con madera.";

        return Inertia::render('ServiceShow', [
            'seo' => Seo::make([
                'title' => "{$service->name} | Grupo Gilant",
                'description' => $seoDescription,
                'path' => '/servicios/'.$service->slug,
                'image' => $mainImage,
                'image_alt' => $primaryImage['alt'] ?? $service->name,
                'schema' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    '@id' => Seo::url('/servicios/'.$service->slug).'#service',
                    'name' => $service->name,
                    'description' => $seoDescription,
                    'image' => $gallery->pluck('url')->all() ?: null,
                    'url' => Seo::url('/servicios/'.$service->slug),
                    'provider' => Seo::organization(),
                    'areaServed' => ['@type' => 'Country', 'name' => 'México'],
                ]),
            ]),
            'service' => [
                'id' => $service->id,
                'name' => $service->name,
                'slug' => $service->slug,
                'description' => $service->description,
                'gallery' => $gallery,
                'main_image' => $primaryImage['url'] ?? $gallery->first()['url'] ?? null,
            ],
        ]);
    }

    public function showProject(string $slug): Response
    {
        /*
        |--------------------------------------------------------------------------
        | Proyecto
        |--------------------------------------------------------------------------
        */

        $project = Project::query()
            ->with([
                'gallery.images',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Galería de imágenes
        |--------------------------------------------------------------------------
        */

        $images = $project->gallery?->images ?? collect();

        $gallery = $images->map(function ($image) use ($project) {
            return [
                'id' => $image->id,
                'url' => Storage::disk('public')->url($image->file),
                'alt' => $image->alt ?: $project->name,
                'is_primary' => $image->is_primary,
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Imagen principal
        |--------------------------------------------------------------------------
        */

        $primaryImage = $gallery->firstWhere('is_primary', true);

        /*
        |--------------------------------------------------------------------------
        | Respuesta Inertia
        |--------------------------------------------------------------------------
        */

        $mainImage = $primaryImage['url'] ?? $gallery->first()['url'] ?? null;
        $seoDescription = Seo::excerpt($project->description)
            ?: "Conoce {$project->name}, un proyecto de construcción con madera estructural y obra exterior de Grupo Gilant.";

        return Inertia::render('ProjectShow', [
            'seo' => Seo::make([
                'title' => "{$project->name} | Grupo Gilant",
                'description' => $seoDescription,
                'path' => '/proyectos/'.$project->slug,
                'image' => $mainImage,
                'image_alt' => $primaryImage['alt'] ?? $project->name,
                'schema' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'CreativeWork',
                    '@id' => Seo::url('/proyectos/'.$project->slug).'#project',
                    'name' => $project->name,
                    'description' => $seoDescription,
                    'image' => $gallery->pluck('url')->all() ?: null,
                    'url' => Seo::url('/proyectos/'.$project->slug),
                    'creator' => Seo::organization(),
                ]),
            ]),
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
                'slug' => $project->slug,
                'description' => $project->description,
                'gallery' => $gallery,
                'main_image' => $primaryImage['url'] ?? $gallery->first()['url'] ?? null,
            ],
        ]);
    }

    public function faqs(): Response
    {
        $faqs = Faq::query()
            ->active()
            ->ordered()
            ->get([
                'id',
                'question',
                'answer',
                'category',
                'sort_order',
            ]);

        $seoTitle = 'Preguntas frecuentes | Grupo Gilant';
        $seoDescription = 'Respuestas sobre construcción en madera, muelles, decks, pérgolas, tipos de madera, mantenimiento, tiempos de obra y cotizaciones con Grupo Gilant.';

        return Inertia::render('Faqs', [
            'seo' => Seo::make([
                'title' => $seoTitle,
                'description' => $seoDescription,
                'path' => '/preguntas-frecuentes',
                'image_alt' => 'Preguntas frecuentes de Grupo Gilant',
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'name' => $seoTitle,
                    'description' => $seoDescription,
                    'url' => Seo::url('/preguntas-frecuentes'),
                    'inLanguage' => 'es-MX',
                    'isPartOf' => Seo::website(),
                    'mainEntity' => $faqs->map(fn ($faq) => [
                        '@type' => 'Question',
                        'name' => $faq->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                    ])->values()->all(),
                ],
            ]),
            'faqs' => $faqs,
        ]);
    }
}
