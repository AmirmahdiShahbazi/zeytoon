<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Sparkles, Leaf, Award, HeartHandshake, CalendarCheck } from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    settings: { type: Object, default: () => ({}) },
});

const values = [
    { icon: Leaf, title: 'مواد اولیه تازه و روزانه', desc: 'انتخاب دقیق سبزیجات، گوشت و برنج ایرانی از بهترین تأمین‌کنندگان.' },
    { icon: Award, title: 'اصالت در پخت', desc: 'حفظ دستورپخت‌های اصیل ایرانی با استانداردهای حرفه‌ای آشپزی.' },
    { icon: HeartHandshake, title: 'میزبانی گرم و صمیمی', desc: 'فضایی آرام و دل‌نشین برای ثبت خاطره‌های خانوادگی و دوستانه.' },
];
</script>

<template>
    <Head title="درباره ما" />
    <PublicLayout :settings="settings">
        <section class="py-12 md:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 space-y-5">
                        <span class="text-xs font-semibold text-terracotta">داستان ما</span>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-ink">
                            {{ settings.about_title || 'داستانی از طعم و اصالت' }}
                        </h1>
                        <p class="text-muted text-base leading-loose">
                            {{ settings.about_description }}
                        </p>
                        <div class="pt-2 flex flex-wrap gap-3">
                            <Link
                                href="/menu"
                                class="px-5 py-3 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 transition"
                            >
                                مشاهده منو
                            </Link>
                            <Link
                                href="/reservation"
                                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-terracotta text-white text-sm font-medium hover:opacity-95 transition"
                            >
                                <CalendarCheck class="w-4 h-4" />
                                <span>رزرو میز</span>
                            </Link>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="aspect-[4/3] rounded-3xl overflow-hidden border border-line bg-surface shadow-sm">
                            <img
                                v-if="settings.about_image"
                                :src="settings.about_image"
                                :alt="settings.about_title"
                                class="w-full h-full object-cover"
                            />
                            <div
                                v-else
                                class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-olive/10 via-cream to-terracotta/15 p-8 text-center"
                            >
                                <Sparkles class="w-14 h-14 text-olive/45 mb-2" />
                                <span class="text-sm font-medium text-muted">فضای داخلی {{ settings.restaurant_name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="val in values"
                        :key="val.title"
                        class="bg-surface border border-line rounded-2xl p-6 space-y-3"
                    >
                        <div class="w-11 h-11 rounded-xl bg-olive/10 text-olive flex items-center justify-center">
                            <component :is="val.icon" class="w-5 h-5" />
                        </div>
                        <h2 class="text-lg font-bold text-ink">{{ val.title }}</h2>
                        <p class="text-sm text-muted leading-relaxed">{{ val.desc }}</p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>