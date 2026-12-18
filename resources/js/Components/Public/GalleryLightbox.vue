<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { X, ChevronRight, ChevronLeft, Image as ImageIcon, ZoomIn } from 'lucide-vue-next';

const props = defineProps({
    images: { type: Array, default: () => [] },
});

const activeIndex = ref(null);

const open = (index) => {
    activeIndex.value = index;
};

const close = () => {
    activeIndex.value = null;
};

const next = () => {
    if (activeIndex.value === null || !props.images.length) return;
    activeIndex.value = (activeIndex.value + 1) % props.images.length;
};

const prev = () => {
    if (activeIndex.value === null || !props.images.length) return;
    activeIndex.value = (activeIndex.value - 1 + props.images.length) % props.images.length;
};

const onKeydown = (e) => {
    if (activeIndex.value === null) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') next();
    if (e.key === 'ArrowRight') prev();
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <button
                v-for="(item, idx) in images"
                :key="item.id"
                type="button"
                @click="open(idx)"
                class="group relative aspect-[4/3] rounded-2xl overflow-hidden border border-line bg-surface text-right cursor-pointer focus:outline-none focus:ring-2 focus:ring-olive"
            >
                <img
                    v-if="item.image"
                    :src="item.image"
                    :alt="item.title"
                    loading="lazy"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                />
                <div
                    v-else
                    class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-olive/12 via-cream to-terracotta/12 text-olive/50"
                >
                    <ImageIcon class="w-10 h-10 mb-2" />
                    <span class="text-xs font-medium text-muted px-4 text-center">{{ item.title }}</span>
                </div>

                <!-- روکش اطلاعات در هاور -->
                <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-200 flex flex-col justify-between p-4">
                    <span class="self-end w-9 h-9 rounded-full bg-white/20 backdrop-blur-xs text-white flex items-center justify-center">
                        <ZoomIn class="w-4 h-4" />
                    </span>
                    <div class="text-white">
                        <p class="font-bold text-sm">{{ item.title }}</p>
                        <p v-if="item.description" class="text-xs text-white/80 mt-0.5 line-clamp-1">
                            {{ item.description }}
                        </p>
                    </div>
                </div>
            </button>
        </div>

        <!-- مودال بزرگ‌نمایی تصویر -->
        <div
            v-if="activeIndex !== null && images[activeIndex]"
            @click.self="close"
            class="fixed inset-0 z-50 bg-ink/85 backdrop-blur-xs flex items-center justify-center p-4"
        >
            <div class="relative w-full max-w-3xl bg-surface rounded-2xl overflow-hidden shadow-xl">
                <button
                    type="button"
                    aria-label="بستن"
                    @click="close"
                    class="absolute top-3 end-3 z-10 w-10 h-10 rounded-full bg-ink/70 text-white hover:bg-ink flex items-center justify-center cursor-pointer transition"
                >
                    <X class="w-5 h-5" />
                </button>

                <div class="aspect-[16/10] bg-cream flex items-center justify-center relative">
                    <img
                        v-if="images[activeIndex].image"
                        :src="images[activeIndex].image"
                        :alt="images[activeIndex].title"
                        class="w-full h-full object-contain bg-ink/5"
                    />
                    <div v-else class="text-center text-olive/60 p-8">
                        <ImageIcon class="w-16 h-16 mx-auto mb-3" />
                        <p class="text-sm font-semibold text-ink">{{ images[activeIndex].title }}</p>
                    </div>

                    <button
                        v-if="images.length > 1"
                        type="button"
                        aria-label="تصویر قبلی"
                        @click="prev"
                        class="absolute start-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-surface/90 text-ink shadow hover:bg-surface flex items-center justify-center cursor-pointer"
                    >
                        <ChevronRight class="w-5 h-5" />
                    </button>
                    <button
                        v-if="images.length > 1"
                        type="button"
                        aria-label="تصویر بعدی"
                        @click="next"
                        class="absolute end-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-surface/90 text-ink shadow hover:bg-surface flex items-center justify-center cursor-pointer"
                    >
                        <ChevronLeft class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-4 md:p-5 bg-surface border-t border-line">
                    <h4 class="font-bold text-ink text-base">{{ images[activeIndex].title }}</h4>
                    <p v-if="images[activeIndex].description" class="text-sm text-muted mt-1">
                        {{ images[activeIndex].description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>