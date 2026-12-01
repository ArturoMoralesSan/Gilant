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

interface ProductVariant {
    id: number
    name: string
}

interface Product {
    id: number
    slug: string
    title: string
    description: string | null
    image: string | null
    imageAlt: string
    variants: ProductVariant[]
}

const props = defineProps<{
    seo: SeoData
    banner: Banner | null
    products: Product[]
}>()

// -----------------------------------------------------------------------------
// PRODUCTOS
// -----------------------------------------------------------------------------

const products = computed(() =>
    props.products.map((product, index) => ({
        id: product.id,
        number: String(index + 1).padStart(2, '0'),
        title: product.title,
        description: product.description || '',
        image: product.image,
        imageAlt: product.imageAlt || product.title,

        // Variantes del producto.
        variants: product.variants ?? [],

        // Cada tarjeta abre su propia ficha individual.
        href: `/productos/${product.slug}`,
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
                scroll-target="#catalogo-productos"
                min-height="60vh"
                title="Productos de madera"
                eyebrow="Productos"
                description="Maderas tratadas y tropicales para estructuras y obra exterior."
            />

            <!-- CATÁLOGO DE PRODUCTOS -->
            <ItemCards
                id="catalogo-productos"
                variant="grid"
                :heading-level="1"
                :items="products"
                eyebrow="NUESTRAS SOLUCIONES"
                title="Productos diseñados para durar."
                empty-text="Estamos preparando nuestro catálogo de productos."
            />
        </main>

        <GilantFooter />
    </div>
</template>
