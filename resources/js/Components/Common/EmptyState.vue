<script setup>
import { UtensilsCrossed } from 'lucide-vue-next';

defineProps({
    title: { type: String, default: 'موردی یافت نشد' },
    description: { type: String, default: 'در حال حاضر اطلاعاتی برای نمایش در این بخش وجود ندارد.' },
});
</script>

<template>
    <div class="bg-surface border border-line rounded-2xl p-8 md:p-12 text-center max-w-lg mx-auto">
        <div class="w-12 h-12 rounded-2xl bg-olive/10 text-olive flex items-center justify-center mx-auto mb-4">
            <UtensilsCrossed class="w-6 h-6" />
        </div>
        <h3 class="text-base font-bold text-ink">{{ title }}</h3>
        <p class="text-sm text-muted mt-1.5 leading-relaxed">{{ description }}</p>
        <div v-if="$slots.action" class="mt-5">
            <slot name="action" />
        </div>
    </div>
</template>