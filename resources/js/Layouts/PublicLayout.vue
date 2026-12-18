<script setup>
import { computed, watchEffect } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SiteHeader from '@/Components/Public/SiteHeader.vue';
import SiteFooter from '@/Components/Public/SiteFooter.vue';
import BackButton from '@/Components/Common/BackButton.vue';

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
    showBack: { type: Boolean, default: true },
});

const page = usePage();
const branding = computed(() => page.props.branding || {});
const shouldShowBack = computed(() => props.showBack && page.url !== '/');

watchEffect(() => {
    const root = document.documentElement;
    if (branding.value.primary_color) {
        root.style.setProperty('--color-primary', branding.value.primary_color);
    }
    if (branding.value.secondary_color) {
        root.style.setProperty('--color-secondary', branding.value.secondary_color);
    }
    if (branding.value.background_color) {
        root.style.setProperty('--color-background', branding.value.background_color);
    }
});
</script>

<template>
    <div dir="rtl" class="min-h-screen flex flex-col bg-cream text-ink overflow-x-hidden">
        <SiteHeader :settings="settings" />

        <div v-if="shouldShowBack" class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            <BackButton fallback="/" />
        </div>

        <main class="flex-1">
            <slot />
        </main>

        <SiteFooter :settings="settings" />
    </div>
</template>