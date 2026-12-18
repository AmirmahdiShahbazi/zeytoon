<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import DishCard from '@/Components/Public/DishCard.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
    categories: { type: Array, default: () => [] },
    menuItems: { type: Array, default: () => [] },
});

const selectedCategory = ref('all');
const searchQuery = ref('');

const filteredItems = computed(() => {
    return props.menuItems.filter((item) => {
        const matchesCat = selectedCategory.value === 'all' || item.category_id === selectedCategory.value;
        const q = searchQuery.value.trim();
        const matchesSearch = !q || item.name.includes(q) || (item.description && item.description.includes(q));
        return matchesCat && matchesSearch;
    });
});
</script>

<template>
    <Head title="منوی رستوران" />
    <PublicLayout :settings="settings">
        <section class="py-12 md:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10 space-y-3">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-ink">منوی رستوران</h1>
                    <p class="text-sm md:text-base text-muted">
                        مجموعه‌ای از غذاهای اصیل ایرانی، پیش‌غذاها و نوشیدنی‌های تازه
                    </p>
                </div>

                <!-- فیلتر دسته‌بندی و جستجو -->
                <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="selectedCategory = 'all'"
                            :class="[
                                'px-4 py-2 rounded-xl text-sm font-medium border transition cursor-pointer',
                                selectedCategory === 'all'
                                    ? 'bg-olive text-white border-olive'
                                    : 'bg-surface text-ink border-line hover:border-olive/50',
                            ]"
                        >
                            همه
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectedCategory = cat.id"
                            :class="[
                                'px-4 py-2 rounded-xl text-sm font-medium border transition cursor-pointer',
                                selectedCategory === cat.id
                                    ? 'bg-olive text-white border-olive'
                                    : 'bg-surface text-ink border-line hover:border-olive/50',
                            ]"
                        >
                            {{ cat.name }}
                        </button>
                    </div>

                    <div class="relative w-full md:w-72">
                        <Search class="w-4 h-4 text-muted absolute top-1/2 -translate-y-1/2 start-3.5" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="جست‌وجو در نام غذا..."
                            class="w-full rounded-xl border border-line bg-surface ps-10 pe-4 py-2.5 text-sm focus:outline-none focus:border-olive"
                        />
                    </div>
                </div>

                <div v-if="filteredItems.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <DishCard v-for="dish in filteredItems" :key="dish.id" :dish="dish" />
                </div>
                <EmptyState
                    v-else
                    title="غذایی با این مشخصات یافت نشد"
                    description="عبارت جست‌وجو یا دسته‌بندی را تغییر دهید."
                />
            </div>
        </section>
    </PublicLayout>
</template>