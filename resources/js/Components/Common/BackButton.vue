<script setup>
import { router } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';

const props = defineProps({
    fallback: { type: String, default: '/' },
    label: { type: String, default: 'بازگشت' },
});

const goBack = () => {
    const hasInternalHistory =
        window.history.length > 1 &&
        (Boolean(window.history.state?.page) || document.referrer.startsWith(window.location.origin));

    if (hasInternalHistory) {
        window.history.back();
    } else {
        router.visit(props.fallback);
    }
};
</script>

<template>
    <button
        type="button"
        @click="goBack"
        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-surface border border-line text-sm font-medium text-ink hover:border-olive hover:text-olive transition shadow-2xs cursor-pointer"
    >
        <ArrowRight class="w-4 h-4" />
        <span>{{ label }}</span>
    </button>
</template>