<script setup>
import { UtensilsCrossed, Sparkles } from 'lucide-vue-next';
import { formatPrice } from '@/Composables/usePersian';

defineProps({
    dish: { type: Object, required: true },
    showFeaturedBadge: { type: Boolean, default: true },
});
</script>

<template>
    <article
        :class="[
            'bg-surface border border-line rounded-2xl overflow-hidden flex flex-col transition duration-200',
            dish.is_available ? 'hover:shadow-md hover:-translate-y-0.5' : 'opacity-80',
        ]"
    >
        <!-- تصویر غذا -->
        <div class="relative aspect-[4/3] bg-cream overflow-hidden">
            <img
                v-if="dish.image"
                :src="dish.image"
                :alt="dish.name"
                loading="lazy"
                class="w-full h-full object-cover"
            />
            <div
                v-else
                class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-olive/10 via-cream to-terracotta/10 text-olive/45"
            >
                <UtensilsCrossed class="w-10 h-10 mb-1.5" />
                <span class="text-xs font-medium text-muted">تصویر غذا</span>
            </div>

            <!-- برچسب وضعیت یا ویژه -->
            <div class="absolute top-3 start-3 flex flex-wrap gap-1.5">
                <span
                    v-if="!dish.is_available"
                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-ink/85 text-white"
                >
                    ناموجود
                </span>
                <span
                    v-else-if="showFeaturedBadge && dish.is_featured"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-terracotta text-white shadow-xs"
                >
                    <Sparkles class="w-3 h-3" />
                    <span>پیشنهاد سرآشپز</span>
                </span>
            </div>
        </div>

        <!-- محتوای کارت -->
        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
            <div>
                <h3 class="text-base md:text-lg font-bold text-ink leading-snug">
                    {{ dish.name }}
                </h3>
                <p v-if="dish.description" class="text-sm text-muted mt-2 leading-relaxed line-clamp-2">
                    {{ dish.description }}
                </p>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-between">
                <span class="text-xs text-muted">قیمت</span>
                <span
                    :class="[
                        'text-sm md:text-base font-bold',
                        dish.is_available ? 'text-olive' : 'text-muted line-through',
                    ]"
                >
                    {{ formatPrice(dish.price) }}
                </span>
            </div>
        </div>
    </article>
</template>