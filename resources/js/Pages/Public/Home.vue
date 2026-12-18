<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    UtensilsCrossed,
    CalendarCheck,
    ArrowLeft,
    Phone,
    MapPin,
    Clock,
    Mail,
    Sparkles,
} from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import DishCard from '@/Components/Public/DishCard.vue';
import GalleryLightbox from '@/Components/Public/GalleryLightbox.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';
import { toPersianDigits } from '@/Composables/usePersian';

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
    featuredDishes: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    menuItems: { type: Array, default: () => [] },
    galleryImages: { type: Array, default: () => [] },
});

const selectedCategoryId = ref(props.categories[0]?.id ?? null);

const filteredMenuItems = computed(() => {
    if (!selectedCategoryId.value) return props.menuItems;
    return props.menuItems.filter((item) => item.category_id === selectedCategoryId.value);
});
</script>

<template>
    <Head title="صفحه اصلی" />
    <PublicLayout :settings="settings">
        <!-- ۵.۲ بخش معرفی اصلی (Hero) -->
        <section class="relative py-12 md:py-20 lg:py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-6 text-center lg:text-right">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-olive/10 text-olive text-xs sm:text-sm font-semibold">
                        <Sparkles class="w-4 h-4 text-terracotta" />
                        <span>خوش‌آمدید به {{ settings.restaurant_name || 'رستوران زیتون' }}</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-ink leading-tight">
                        {{ settings.hero_title || 'طعم اصیل، تجربه‌ای تازه' }}
                    </h1>

                    <p class="text-muted text-base md:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">
                        {{ settings.hero_description }}
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2">
                        <Link
                            href="/menu"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-olive text-white font-medium text-sm md:text-base hover:opacity-95 transition shadow-sm"
                        >
                            <UtensilsCrossed class="w-4 h-4" />
                            <span>مشاهده منو</span>
                        </Link>
                        <Link
                            href="/reservation"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-terracotta text-white font-medium text-sm md:text-base hover:opacity-95 transition shadow-sm"
                        >
                            <CalendarCheck class="w-4 h-4" />
                            <span>رزرو میز</span>
                        </Link>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative aspect-[4/3] rounded-3xl overflow-hidden border border-line bg-surface shadow-md">
                        <img
                            v-if="settings.hero_image"
                            :src="settings.hero_image"
                            :alt="settings.hero_title"
                            class="w-full h-full object-cover"
                        />
                        <div
                            v-else
                            class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-olive/15 via-cream to-terracotta/15 p-8 text-center"
                        >
                            <UtensilsCrossed class="w-16 h-16 text-olive/45 mb-3" />
                            <p class="text-sm font-semibold text-olive">تصویر اصلی رستوران</p>
                            <p class="text-xs text-muted mt-1">قابل تنظیم از پنل مدیریت زیتون</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ۵.۳ بخش غذاهای محبوب -->
        <section class="py-14 md:py-20 bg-surface border-y border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-xs font-semibold text-terracotta">انتخاب ویژه مشتریان</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-ink mt-1">محبوب‌ترین‌های زیتون</h2>
                    </div>
                    <Link
                        href="/menu"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-olive hover:text-terracotta transition"
                    >
                        <span>مشاهده کامل منو</span>
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                </div>

                <div v-if="featuredDishes.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <DishCard v-for="dish in featuredDishes" :key="dish.id" :dish="dish" />
                </div>
                <EmptyState v-else title="هنوز غذای ویژه‌ای انتخاب نشده است" />
            </div>
        </section>

        <!-- ۵.۴ بخش معرفی رستوران -->
        <section class="py-14 md:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <div class="aspect-[4/3] rounded-3xl overflow-hidden border border-line bg-surface shadow-sm">
                        <img
                            v-if="settings.about_image"
                            :src="settings.about_image"
                            :alt="settings.about_title"
                            class="w-full h-full object-cover"
                        />
                        <div
                            v-else
                            class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-terracotta/15 via-cream to-olive/10 p-8 text-center"
                        >
                            <Sparkles class="w-12 h-12 text-terracotta/60 mb-2" />
                            <p class="text-sm font-semibold text-ink">تصویر فضای رستوران و آشپزخانه</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 order-1 lg:order-2 space-y-5">
                    <span class="text-xs font-semibold text-terracotta">درباره ما</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-ink">
                        {{ settings.about_title || 'داستانی از طعم و اصالت' }}
                    </h2>
                    <p class="text-muted text-base leading-loose">
                        {{ settings.about_description }}
                    </p>
                    <div class="pt-2">
                        <Link
                            href="/about"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-olive text-olive font-medium text-sm hover:bg-olive hover:text-white transition"
                        >
                            <span>آشنایی بیشتر با زیتون</span>
                            <ArrowLeft class="w-4 h-4" />
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- ۵.۵ بخش دسته‌بندی منو -->
        <section class="py-14 md:py-20 bg-surface border-y border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <span class="text-xs font-semibold text-terracotta">تنوع غذاها و نوشیدنی‌ها</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-ink mt-1">منوی رستوران</h2>
                </div>

                <!-- تب‌های دسته‌بندی -->
                <div class="flex flex-wrap items-center justify-center gap-2.5 mb-10">
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        type="button"
                        @click="selectedCategoryId = cat.id"
                        :class="[
                            'px-4 py-2.5 rounded-xl text-sm font-medium transition cursor-pointer border',
                            selectedCategoryId === cat.id
                                ? 'bg-olive text-white border-olive shadow-xs'
                                : 'bg-cream text-ink border-line hover:border-olive/50',
                        ]"
                    >
                        {{ cat.name }}
                    </button>
                </div>

                <div v-if="filteredMenuItems.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <DishCard
                        v-for="dish in filteredMenuItems"
                        :key="dish.id"
                        :dish="dish"
                        :show-featured-badge="false"
                    />
                </div>
                <EmptyState
                    v-else
                    title="غذایی در این دسته‌بندی ثبت نشده است"
                    description="لطفاً دسته‌بندی دیگری را انتخاب کنید."
                />
            </div>
        </section>

        <!-- ۵.۶ بخش گالری تصاویر -->
        <section class="py-14 md:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-xs font-semibold text-terracotta">لحظه‌هایی از محیط رستوران</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-ink mt-1">نگاهی به فضای زیتون</h2>
                    </div>
                    <Link
                        href="/gallery"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-olive hover:text-terracotta transition"
                    >
                        <span>مشاهده همه تصاویر</span>
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                </div>

                <GalleryLightbox v-if="galleryImages.length" :images="galleryImages" />
                <EmptyState v-else title="تصویری در گالری ثبت نشده است" />
            </div>
        </section>

        <!-- ۵.۷ بخش دعوت به رزرو -->
        <section class="py-14 md:py-20 bg-olive text-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
                <h2 class="text-2xl md:text-4xl font-bold">میز شما آماده است</h2>
                <p class="text-white/85 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                    برای تجربه یک وعده غذایی دل‌نشین، همین حالا درخواست رزرو خود را ثبت کنید.
                </p>
                <div class="pt-2">
                    <Link
                        href="/reservation"
                        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-terracotta text-white font-semibold text-sm md:text-base hover:opacity-95 transition shadow-md"
                    >
                        <CalendarCheck class="w-5 h-5" />
                        <span>رزرو میز</span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ۵.۸ بخش اطلاعات تماس -->
        <section class="py-14 md:py-20 bg-surface">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <span class="text-xs font-semibold text-terracotta">ملاقات با ما</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-ink mt-1">اطلاعات تماس و ساعات کاری</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-cream border border-line rounded-2xl p-6 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center mb-3">
                            <Phone class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-ink">شماره تماس</h3>
                        <p class="text-sm text-muted">
                            <a :href="`tel:${settings.phone}`" class="ltr-content hover:text-olive transition">
                                {{ toPersianDigits(settings.phone) }}
                            </a>
                        </p>
                        <p v-if="settings.email" class="text-xs text-muted flex items-center gap-1.5 pt-1">
                            <Mail class="w-3.5 h-3.5 shrink-0" />
                            <span class="ltr-content">{{ settings.email }}</span>
                        </p>
                    </div>

                    <div class="bg-cream border border-line rounded-2xl p-6 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center mb-3">
                            <MapPin class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-ink">آدرس رستوران</h3>
                        <p class="text-sm text-muted leading-relaxed">{{ settings.address }}</p>
                        <a
                            v-if="settings.map_url"
                            :href="settings.map_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-terracotta hover:underline pt-1"
                        >
                            <span>مشاهده روی نقشه</span>
                            <ArrowLeft class="w-3.5 h-3.5" />
                        </a>
                    </div>

                    <div class="bg-cream border border-line rounded-2xl p-6 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center mb-3">
                            <Clock class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-ink">ساعات کاری</h3>
                        <p class="text-sm text-muted leading-relaxed">{{ toPersianDigits(settings.opening_hours) }}</p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>