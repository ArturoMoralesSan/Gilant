<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Preguntas frecuentes de Grupo Gilant.
 *
 * Fuentes: "gilant-portafolio.pdf", "Portafolio_Grupo_Gilant_Actualizado_
 * Clientes_Calidad.pdf" y "Gilant_Book_Preview.pdf" (servicios, aplicaciones,
 * maderas, zonas de trabajo, experiencia y proyectos de referencia).
 * No incluyen precios, plazos ni garantías específicas: esos datos se
 * definen en cada cotización.
 *
 * Es idempotente (busca por la pregunta): se puede correr varias veces sin
 * duplicar registros. Si se cambia el texto de una pregunta, la anterior
 * queda en la base y hay que borrarla desde el admin.
 *
 *   php artisan db:seed --class=GilantFaqSeeder
 */
class GilantFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            // -----------------------------------------------------------------
            // Proyectos
            // -----------------------------------------------------------------
            [
                'category' => 'Proyectos',
                'question' => '¿Qué tipo de proyectos realizan?',
                'answer' => 'Somos especialistas en construcción con madera estructural y obra exterior. Realizamos estructuras de madera y construcción en mass timber, muelles y marinas, puentes de madera, decks y andadores, pérgolas y estructuras exteriores, cabañas y casas en el árbol, muros de contención y obras personalizadas.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Cuánta experiencia tienen?',
                'answer' => 'Contamos con más de 10 años de experiencia en construcción con madera, con proyectos para hoteles, resorts, desarrollos turísticos y residencias en distintas regiones de México.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Participan en todo el proceso o solo en la construcción?',
                'answer' => 'Podemos acompañar el proyecto completo: diseño y proyecto, suministro y habilitado de la madera, fabricación, ejecución, montaje y acabados. Por ejemplo, en el Puente de Madera Canalán (One&Only Mandarina, Nayarit, 2023) realizamos el diseño y proyecto, el suministro y habilitado de pino tratado con CCA, la ejecución, el montaje y los acabados. También colaboramos con despachos privados de arquitectura cuando el diseño ya está definido.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿En qué zonas de México trabajan?',
                'answer' => 'Hemos realizado proyectos en Cancún y la Riviera Maya, Yucatán, Oaxaca, Baja California, Nayarit, Valle de Bravo, Mazatlán, Durango y zonas serranas. Si tu proyecto está en otra región, contáctanos para revisarlo.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Pueden construir en entornos naturales como selva, manglar o playa?',
                'answer' => 'Sí. Construimos puentes, pasarelas y estructuras elevadas en entornos naturales, selvas y manglares, así como muelles flotantes y fijos, plataformas y estructuras marítimas. En estos casos la elección de la madera y del sistema constructivo se adapta a las condiciones del terreno y del entorno.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Construyen puentes para carritos de golf o vehículos?',
                'answer' => 'Sí. Además de puentes y pasarelas peatonales, diseñamos y construimos puentes de madera para el paso de carritos de golf y vehículos, tanto en desarrollos turísticos como en entornos naturales.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Para qué se usan las pérgolas y la arquitectura exterior en madera?',
                'answer' => 'Diseñamos y construimos espacios exteriores que integran la madera con el entorno, creando áreas de sombra, descanso y convivencia. Se aplican en pérgolas, terrazas, decks y áreas de descanso para hoteles, resorts, residencias y proyectos turísticos.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Hacen muros de contención de madera?',
                'answer' => 'Sí. Diseñamos y construimos soluciones en madera para contener, delimitar y proteger espacios exteriores en todo tipo de terreno: muros y contenciones, bordos y lagos, paisajismo, desarrollos turísticos, campos de golf y obras exteriores.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Fabrican vigas y estructuras de gran formato?',
                'answer' => 'Sí. Desarrollamos estructuras de madera y mass timber para grandes claros, con vigas, columnas y sistemas estructurales. En el Restaurante Outdoor de Rosewood Mandarina (Nayarit, 2024) realizamos el habilitado, la fabricación de vigas laminadas, el suministro, el montaje y los acabados.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Realizan proyectos a la medida?',
                'answer' => 'Sí. Además de nuestras líneas de trabajo, desarrollamos obras personalizadas con diseño a la medida, desde la planeación hasta la instalación.',
            ],
            [
                'category' => 'Proyectos',
                'question' => '¿Con qué tipo de clientes han trabajado?',
                'answer' => 'Hemos participado en proyectos para hoteles, desarrollos turísticos y residenciales, entre ellos Grupo Vidanta (Riviera Maya, Acapulco, Riviera Nayarit y Los Cabos), Rosewood Mandarina, One&Only Mandarina, RLH Properties, Siari · A Ritz-Carlton Reserve, Nauka Ritz, Costa Palmas, FONATUR, Hotel Hacienda Los Cabos, Grand Velas Riviera Maya y Banyan Tree Mayakoba.',
            ],

            // -----------------------------------------------------------------
            // Maderas
            // -----------------------------------------------------------------
            [
                'category' => 'Maderas',
                'question' => '¿Qué maderas utilizan?',
                'answer' => 'Trabajamos con madera de la más alta calidad, seleccionada para proyectos estructurales y de exterior: madera tratada a presión, como el pino tratado con CCA, y maderas tropicales de la Amazonía como tornillo, cumaru, ipe y teca. Otras especies pueden estar disponibles según el proyecto y la disponibilidad.',
            ],
            [
                'category' => 'Maderas',
                'question' => '¿Qué ventajas tiene la madera tratada a presión?',
                'answer' => 'El tratamiento a presión aumenta la resistencia de la madera a la humedad, a los insectos y a la exposición ambiental, por lo que es ideal para aplicaciones estructurales y exteriores. En proyectos como puentes y pasarelas utilizamos pino tratado con CCA.',
            ],
            [
                'category' => 'Maderas',
                'question' => '¿Cuándo conviene usar maderas tropicales?',
                'answer' => 'Las maderas tropicales como ipe, cumaru, tornillo y teca tienen alta densidad y durabilidad natural, por lo que se recomiendan para decks, muelles y obras exteriores de gran exigencia. Te orientamos sobre la especie más adecuada según el uso, la exposición y el diseño.',
            ],

            // -----------------------------------------------------------------
            // Mantenimiento
            // -----------------------------------------------------------------
            [
                'category' => 'Mantenimiento',
                'question' => '¿Las estructuras de madera necesitan mantenimiento?',
                'answer' => 'Sí. Como toda construcción en exteriores, la madera requiere un mantenimiento periódico para conservar su apariencia y su desempeño. La frecuencia depende de la especie, el acabado y la exposición al sol, la lluvia o el agua salada; al entregar la obra te indicamos los cuidados recomendados.',
            ],

            // -----------------------------------------------------------------
            // Cotizaciones
            // -----------------------------------------------------------------
            [
                'category' => 'Cotizaciones',
                'question' => '¿Cómo solicito una cotización?',
                'answer' => 'Puedes llenar el formulario de contacto del sitio, escribirnos por WhatsApp al +52 1 618 189 2080 o enviarnos un correo a info@gilant.com.mx. Revisamos tu información y te contactamos para definir los siguientes pasos.',
            ],
            [
                'category' => 'Cotizaciones',
                'question' => '¿Qué información necesitan para cotizar?',
                'answer' => 'Nos ayuda conocer el tipo de estructura, la ubicación del proyecto, las medidas aproximadas, la fecha estimada y, si los tienes, planos, fotografías del sitio o referencias de diseño. Con eso podemos darte una propuesta más precisa.',
            ],
            [
                'category' => 'Cotizaciones',
                'question' => '¿Cuánto tarda un proyecto?',
                'answer' => 'Depende del tamaño de la obra, la especie de madera, el sitio y el alcance (diseño, fabricación y montaje). Al revisar tu proyecto te compartimos un programa de trabajo con los tiempos estimados.',
            ],
        ];

        foreach ($faqs as $order => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'category' => $faq['category'],
                    'sort_order' => $order + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}
