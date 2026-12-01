<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Textos extraídos de "Portafolio_Grupo_Gilant_Actualizado_Clientes_Calidad.pdf".
 * Solo información textual (sin imágenes).
 */
class GilantPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Nosotros
        $about = About::updateOrCreate(['id' => 1], [
            'who_we_are' => "En Grupo Gilant del Noroeste, S.A. de C.V. somos especialistas en la construcción con madera estructural y en proyectos de obra exterior. Combinamos experiencia, conocimiento técnico y un profundo respeto por la naturaleza para crear estructuras sólidas, funcionales y de gran belleza.\n\nTrabajamos con maderas de alta calidad, diseño personalizado y un equipo comprometido con la excelencia en cada proyecto, desde la planeación hasta la instalación.\n\nContamos con más de 10 años de experiencia y proyectos en Cancún, Yucatán, Oaxaca, Baja California, Nayarit, Valle de Bravo, Mazatlán, Durango y zonas serranas. Hemos trabajado para hoteles, resorts y desarrollos turísticos y residenciales, y colaboramos con despachos privados de arquitectura.",
            'history' => implode("\n\n", [
                'En Grupo Gilant, nuestra trayectoria se ha formado trabajando con madera y enfrentando los retos de cada proyecto. Cada estructura montada, cada unión resuelta y cada obra entregada han fortalecido nuestra experiencia y nuestra manera de construir: con conocimiento técnico, precisión y compromiso.',
                'Hemos participado en proyectos de decks, pérgolas, muelles, andadores, puentes y estructuras de madera de gran formato. Esa diversidad nos ha permitido trabajar en distintos terrenos y condiciones, entender las exigencias de la madera en exteriores y desarrollar soluciones acordes con cada obra.',
                'Conocemos la madera desde su selección y preparación hasta su montaje y conservación. Combinamos el oficio de trabajarla con la planeación y la coordinación técnica que requiere cada estructura, cuidando tanto los elementos que quedan a la vista como los que sostienen el conjunto.',
                'Seguimos construyendo nuestra historia con la misma convicción: el carácter de una empresa se demuestra en su trabajo. Y el nuestro está en cada proyecto que llevamos a obra.',
            ]),
        ]);

        // Valores del portafolio. El ícono debe existir en iconMap de About.vue.
        $values = [
            [
                'name' => 'Experiencia en madera',
                'description' => 'Más de 10 años construyendo con madera estructural y obra exterior en distintos terrenos y condiciones.',
                'icon' => 'treedeciduous',
            ],
            [
                'name' => 'Fabricación y montaje',
                'description' => 'Habilitamos, fabricamos y montamos cada estructura, desde vigas laminadas hasta puentes, muelles y decks.',
                'icon' => 'factory',
            ],
            [
                'name' => 'Calidad y durabilidad',
                'description' => 'Maderas de la más alta calidad, seleccionadas para proyectos estructurales y de exterior.',
                'icon' => 'shieldcheck',
            ],
            [
                'name' => 'Compromiso con el medio',
                'description' => 'Construimos con respeto por la naturaleza, integrando cada estructura con su entorno.',
                'icon' => 'leaf',
            ],
        ];
        foreach ($values as $i => $value) {
            $about->values()->updateOrCreate(
                ['name' => $value['name']],
                [
                    'description' => $value['description'],
                    'icon' => $value['icon'],
                    'sort_order' => $i,
                ],
            );
        }

        // Líneas de trabajo (servicios y proyectos)
        $lines = [
            [
                'name' => 'Estructuras de Madera & Mass Timber',
                'short' => 'Grandes claros, vigas, columnas y sistemas estructurales de madera.',
                'description' => 'Grandes claros, vigas, columnas y sistemas estructurales de madera.',
                'applications' => null,
            ],
            [
                'name' => 'Decks & Andadores',
                'short' => 'Terrazas, pasarelas y soluciones de circulación exterior en madera de alta resistencia.',
                'description' => 'Terrazas, pasarelas y soluciones de circulación exterior en madera de alta resistencia.',
                'applications' => null,
            ],
            [
                'name' => 'Estructuras Elevadas & en la Naturaleza',
                'short' => 'Puentes, pasarelas y estructuras en entornos naturales, selvas y manglares.',
                'description' => 'Puentes, pasarelas y estructuras en entornos naturales, selvas y manglares. Incluye puentes de madera para carritos de golf y vehículos.',
                'applications' => null,
            ],
            [
                'name' => 'Cabañas & Casas en el Árbol',
                'short' => 'Espacios únicos que se integran con el entorno.',
                'description' => 'Espacios únicos que se integran con el entorno.',
                'applications' => null,
            ],
            [
                'name' => 'Muelles & Marinas',
                'short' => 'Muelles flotantes y fijos, plataformas, andadores y estructuras marítimas.',
                'description' => 'Muelles flotantes y fijos, plataformas, andadores y estructuras marítimas.',
                'applications' => null,
            ],
            [
                'name' => 'Pérgolas & Arquitectura Exterior',
                'short' => 'Espacios de sombra, confort y diseño natural.',
                'description' => 'Diseñamos y construimos espacios exteriores que integran la madera con el entorno, creando áreas de sombra, descanso y convivencia.',
                'applications' => 'Pérgolas · Terrazas · Decks · Áreas de descanso · Hoteles · Resorts · Residencias · Proyectos turísticos',
            ],
            [
                'name' => 'Muros de Contención',
                'short' => 'Soluciones funcionales y duraderas para todo tipo de terreno.',
                'description' => 'Diseñamos y construimos soluciones en madera para contener, delimitar y proteger espacios exteriores, integrando funcionalidad, resistencia y una estética natural.',
                'applications' => 'Muros y contenciones · Bordos y lagos · Paisajismo · Desarrollos turísticos · Campos de golf · Obras exteriores',
            ],
        ];

        foreach ($lines as $i => $line) {
            $description = $line['description']
                .($line['applications'] ? "\n\nAplicaciones: ".$line['applications'] : '');

            Service::updateOrCreate(['slug' => Str::slug($line['name'])], [
                'name' => $line['name'],
                'category' => 'proyectos',
                'short_description' => $line['short'],
                'description' => $description,
                'is_active' => true,
                'sort_order' => $i,
            ]);

            Project::updateOrCreate(['slug' => Str::slug($line['name'])], [
                'name' => $line['name'],
                'category' => $line['name'],
                'description' => $description,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // Clientes: el logotipo es opcional; sin logo se muestra el nombre.
        $clients = [
            'Grupo Vidanta',
            'Vidanta Riviera Maya',
            'Vidanta Acapulco',
            'Vidanta Riviera Nayarit',
            'Vidanta Los Cabos',
            'RLH Properties · Mandarina',
            'RLH Properties · Mayakoba',
            'Siari · A Ritz-Carlton Reserve',
            'Módica Ledezma',
            'Costa Palmas · Four Seasons · Aman',
            'FONATUR',
            'Rosewood Mandarina',
            'One&Only Mandarina',
            'Hotel Hacienda Los Cabos',
            'Grand Velas Riviera Maya',
            'Banyan Tree Mayakoba',
            'Nauka Ritz',
        ];

        // Corrección del nombre (los portafolios dicen "Módica Ledezma").
        Client::where('name', 'Médica Ledezma')->update(['name' => 'Módica Ledezma']);

        foreach ($clients as $name) {
            Client::firstOrCreate(['name' => $name], ['logo' => null]);
        }

        // Contacto
        Contact::updateOrCreate(['id' => 1], [
            'email' => 'info@gilant.com.mx',
            'phone_primary' => '+52 1 618 189 2080',
            'whatsapp' => '618 189 2080',
        ]);
    }
}
