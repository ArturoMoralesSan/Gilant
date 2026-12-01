<script setup lang="ts">
import { ArrowRight } from 'lucide-vue-next'
import { computed } from 'vue'

import GilantFooter from '@/components/GilantFooter.vue'
import GilantHeader from '@/components/GilantHeader.vue'
import GilantLogoMark from '@/components/GilantLogoMark.vue'
import SeoHead from '@/components/SeoHead.vue'
import type { SeoData } from '@/components/SeoHead.vue'

import '../../css/gilant-landing.css'

const props = defineProps<{
    status: number
    seo: SeoData
}>()

const content = computed(() => {
    if (props.status === 404) {
        return {
            title: 'Esta página no existe.',
            description:
                'Es posible que el enlace haya cambiado o que la página ya no esté disponible. Te invitamos a conocer nuestros servicios y proyectos en madera.',
        }
    }

    if (props.status === 403) {
        return {
            title: 'No tienes acceso a esta página.',
            description:
                'Si crees que se trata de un error, ponte en contacto con nosotros.',
        }
    }

    return {
        title: 'Algo salió mal.',
        description:
            'Estamos trabajando para resolverlo. Intenta de nuevo en unos minutos o contáctanos directamente.',
    }
})
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="gilant-site">
        <GilantHeader />

        <main class="error-page">
            <div class="error-inner">
                <GilantLogoMark class="error-mark" />

                <span class="error-status">ERROR {{ status }}</span>

                <h1>{{ content.title }}</h1>

                <p>{{ content.description }}</p>

                <div class="error-actions">
                    <a href="/" class="error-primary">
                        Ir al inicio
                        <ArrowRight :size="16" aria-hidden="true" />
                    </a>

                    <a href="/servicios" class="error-secondary">
                        Ver servicios
                    </a>

                    <a href="/#contacto" class="error-secondary">
                        Contacto
                    </a>
                </div>
            </div>
        </main>

        <GilantFooter />
    </div>
</template>

<style scoped>
.error-page {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 70vh;
    padding: 140px 22px 100px;
    background: var(--gilant-cream);
    color: var(--gilant-text);
    text-align: center;
}

.error-inner {
    max-width: 620px;
}

.error-mark {
    display: block;
    margin-inline: auto;
    width: 56px;
    height: 56px;
    color: var(--gilant-gold);
}

.error-status {
    display: block;
    margin-top: 28px;
    color: var(--gilant-olive);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.22em;
}

.error-page h1 {
    margin: 14px 0 0;
    color: var(--gilant-forest);
    font-family: var(--gilant-font-serif);
    font-size: clamp(2.2rem, 5vw, 3.6rem);
    font-weight: 400;
    line-height: 1.1;
    letter-spacing: -0.015em;
}

.error-page p {
    margin: 20px auto 0;
    max-width: 500px;
    color: var(--gilant-text-light);
    font-size: 15px;
    line-height: 1.75;
}

.error-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 36px;
}

.error-actions a {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-decoration: none;
    text-transform: uppercase;
    transition:
        background 200ms ease,
        color 200ms ease,
        border-color 200ms ease;
}

.error-primary {
    background: var(--gilant-forest);
    color: var(--gilant-cream);
}

.error-primary:hover {
    background: var(--gilant-gold);
    color: var(--gilant-forest-dark);
}

.error-secondary {
    border: 1px solid var(--gilant-border);
    color: var(--gilant-forest);
}

.error-secondary:hover {
    border-color: var(--gilant-gold);
}
</style>
