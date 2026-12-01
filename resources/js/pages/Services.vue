<script setup lang="ts">
import { computed } from 'vue'

import GilantFooter from '@/components/GilantFooter.vue'
import GilantHeader from '@/components/GilantHeader.vue'
import GilantHero from '@/components/GilantHero.vue'
import ItemCards from '@/components/ItemCards.vue'

import SeoHead from '@/components/SeoHead.vue'
import type { SeoData } from '@/components/SeoHead.vue'

import '../../css/gilant-landing.css'

// -----------------------------------------------------------------------------
// TIPOS
// -----------------------------------------------------------------------------

interface Banner {
    title: string
    subtitle: string | null
    description: string | null
    image: string
    image_url: string
    alt_text: string | null
    link_url: string | null
    button_text: string | null
    open_in_new_tab: boolean
}

interface Service {
    id: number
    slug: string
    title: string
    description: string | null
    image: string | null
    imageAlt: string
}

const props = defineProps<{
    seo: SeoData
    banner: Banner | null
    projects: Service[]
    maquila: Service[]
}>()

// -----------------------------------------------------------------------------
// PROYECTOS
// -----------------------------------------------------------------------------

const projects = computed(() =>
    props.projects.map((service, index) => ({
        id: service.id,
        slug: service.slug,
        number: String(index + 1).padStart(2, '0'),
        title: service.title,
        description: service.description || '',
        image: service.image,
        imageAlt: service.imageAlt || service.title,
        href: `/servicios/${service.slug}`,
    })),
)

// -----------------------------------------------------------------------------
// MAQUILA
// -----------------------------------------------------------------------------

const maquila = computed(() =>
    props.maquila.map((service, index) => ({
        id: service.id,
        slug: service.slug,
        number: String(index + 1).padStart(2, '0'),
        title: service.title,
        description: service.description || '',
        image: service.image,
        imageAlt: service.imageAlt || service.title,
        href: `/servicios/${service.slug}`,
    })),
)
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="services-page">
        <GilantHeader />

        <main>
            <!-- HERO -->
            <GilantHero
                :banner="props.banner"
                scroll-target="#catalogo-servicios"
                min-height="60vh"
                title="Diseño, ingeniería y construcción en madera"
                eyebrow="Servicios"
                description="Muelles y marinas, decks, pérgolas, puentes, cabañas y estructuras mass timber."
            />

            <!-- INTRODUCCIÓN GENERAL -->
            <section
                id="catalogo-servicios"
                class="services-intro"
            >
                <div class="services-container">
                    <div class="services-intro-grid">
                        <div class="services-intro-heading">
                            <span class="services-eyebrow">
                                LO QUE HACEMOS
                            </span>

                            <h2 class="services-title">
                                Soluciones en madera
                                <span>para cada proyecto.</span>
                            </h2>
                        </div>

                        <div class="services-intro-content">
                            <p>
                                En Grupo Gilant diseñamos y construimos
                                soluciones en madera estructural y obra
                                exterior para cada necesidad, respaldadas por
                                nuestra experiencia y compromiso con la calidad.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN DE PROYECTOS -->
            <ItemCards
                id="proyectos"
                variant="grid"
                :items="projects"
                :heading-level="2"
                eyebrow="NUESTRO TRABAJO"
                title="Proyectos"
                :compact="true"
                empty-text="Estamos preparando nuestra sección de proyectos."
            />

            <!-- SECCIÓN DE MAQUILA -->
            <ItemCards
                id="maquila"
                variant="grid"
                :items="maquila"
                :heading-level="2"
                eyebrow="SOLUCIONES A TU MEDIDA"
                title="Maquila"
                :compact="true"
                empty-text="Estamos preparando nuestra sección de maquila."
            />
        </main>

        <GilantFooter />
    </div>
</template>

<style scoped>
/* =========================================================
   SERVICIOS — GRUPO GILANT
   Identidad: bosque, olivo, arena y madera
========================================================= */

.services-page {
    --page-forest: #243b30;
    --page-forest-dark: #172b21;
    --page-olive: #78875b;
    --page-olive-light: #a5b18b;
    --page-sand: #e9e1d2;
    --page-cream: #f7f5ef;
    --page-paper: #fffefa;
    --page-wood: #b58b5b;
    --page-ink: #29372e;
    --page-muted: #727c72;

    width: 100%;
    min-width: 0;
    overflow: clip;
    color: var(--page-ink);
    background: var(--page-paper);
}

.services-page main {
    width: 100%;
    min-width: 0;
}

.services-container {
    width: min(88%, 1440px);
    margin-inline: auto;
}

/* =========================================================
   INTRODUCCIÓN
========================================================= */

.services-intro {
    position: relative;
    width: 100%;
    padding: clamp(85px, 10vw, 145px) 0;
    overflow: hidden;
    background: var(--page-paper);
}

.services-intro-grid {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    align-items: center;
    gap: clamp(55px, 9vw, 150px);
}

.services-intro-heading {
    position: relative;
    max-width: 600px;
}

.services-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--page-olive);
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.2em;
    line-height: 1.5;
    text-transform: uppercase;
}

.services-eyebrow::before {
    width: 28px;
    height: 1px;
    background: var(--page-wood);
    content: '';
}

.services-title {
    margin: 22px 0 0;
    color: var(--page-forest);
    font-family: var(--gilant-font-serif);
    font-size: clamp(2.8rem, 5.5vw, 5.3rem);
    font-weight: 400;
    letter-spacing: -0.015em;
    line-height: 1.02;
}

.services-title span {
    display: block;
    color: var(--page-olive);
}

.services-intro-heading::after {
    display: block;
    width: 66px;
    height: 3px;
    margin-top: 34px;
    background: var(--page-wood);
    content: '';
}

.services-intro-content {
    position: relative;
    padding: 12px 0 12px 34px;
    border-left: 1px solid #dce1d7;
}

.services-intro-content p {
    margin: 0;
    color: #626f64;
    font-size: clamp(1.02rem, 1.3vw, 1.16rem);
    line-height: 2;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 850px) {
    .services-container {
        width: 92%;
    }

    .services-intro-grid {
        grid-template-columns: 1fr 1fr;
        gap: 45px;
    }
}

@media (max-width: 650px) {
    .services-container {
        width: 90%;
    }

    .services-intro {
        padding: 78px 0;
    }

    .services-intro-grid {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .services-intro-content {
        padding: 0 0 0 22px;
    }

    .services-intro-content p {
        font-size: 1rem;
    }
}

@media (max-width: 420px) {
    .services-title {
        font-size: 2.65rem;
    }
}
</style>