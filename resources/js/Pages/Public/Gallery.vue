<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import GalleryLightbox from '@/Components/Public/GalleryLightbox.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';

defineProps({
    settings: { type: Object, default: () => ({}) },
    galleryImages: { type: Array, default: () => [] },
});
</script>

<template>
    <Head title="گالری تصاویر" />
    <PublicLayout :settings="settings">
        <section class="py-12 md:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10 space-y-3">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-ink">نگاهی به فضای زیتون</h1>
                    <p class="text-sm md:text-base text-muted">
                        تصاویری از غذاها، میزهای سرو و فضای داخلی رستوران
                    </p>
                </div>

                <GalleryLightbox v-if="galleryImages.length" :images="galleryImages" />
                <EmptyState v-else title="تصویری در گالری موجود نیست" />
            </div>
        </section>
    </PublicLayout>
</template>