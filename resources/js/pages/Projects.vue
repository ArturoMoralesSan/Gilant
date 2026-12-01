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

interface Project {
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
    projects: Project[]
}>()

// -----------------------------------------------------------------------------
// PROYECTOS
// -----------------------------------------------------------------------------

const projects = computed(() =>
    props.projects.map((project, index) => ({
        id: project.id,
        slug: project.slug,
        number: String(index + 1).padStart(2, '0'),
        title: project.title,
        description: project.description || '',
        image: project.image,
        imageAlt: project.imageAlt || project.title,

        // Cada tarjeta abre su propia ficha individual.
        href: `/proyectos/${project.slug}`,
    })),
)
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="gilant-site">
        <GilantHeader />

        <main>
            <!-- PORTADA -->
            <GilantHero
                :banner="props.banner"
                scroll-target="#catalogo-proyectos"
                min-height="60vh"
                title="Proyectos en madera que trascienden"
                eyebrow="Proyectos"
                description="Obras para hoteles, desarrollos turísticos y residenciales en todo México."
            />

            <!-- CATÁLOGO DE PROYECTOS -->
            <ItemCards
                id="catalogo-proyectos"
                variant="grid"
                :items="projects"
                eyebrow="NUESTROS PROYECTOS"
                title="Proyectos que reflejan nuestra experiencia."
                :heading-level="1"
                empty-text="Estamos preparando nuestro catálogo de proyectos."
            />
        </main>

        <GilantFooter />
    </div>
</template>
