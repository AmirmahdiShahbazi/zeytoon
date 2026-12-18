<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Phone, MapPin, Clock, Mail, Instagram, Send, CalendarCheck, ExternalLink } from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { toPersianDigits } from '@/Composables/usePersian';

defineProps({
    settings: { type: Object, default: () => ({}) },
});
</script>

<template>
    <Head title="تماس با ما" />
    <PublicLayout :settings="settings">
        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-ink">تماس با ما</h1>
                    <p class="text-sm md:text-base text-muted">
                        برای هماهنگی مهمانی‌ها، پرسش درباره منو یا رزرو میز با ما در ارتباط باشید.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-surface border border-line rounded-2xl p-6 space-y-5">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center shrink-0">
                                <Phone class="w-5 h-5" />
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-ink">تلفن تماس</h2>
                                <a :href="`tel:${settings.phone}`" class="ltr-content text-sm text-muted hover:text-olive mt-1 inline-block">
                                    {{ toPersianDigits(settings.phone) }}
                                </a>
                            </div>
                        </div>

                        <div v-if="settings.email" class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center shrink-0">
                                <Mail class="w-5 h-5" />
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-ink">ایمیل</h2>
                                <p class="ltr-content text-sm text-muted mt-1">{{ settings.email }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-olive/10 text-olive flex items-center justify-center shrink-0">
                                <Clock class="w-5 h-5" />
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-ink">ساعات کاری</h2>
                                <p class="text-sm text-muted mt-1">{{ toPersianDigits(settings.opening_hours) }}</p>
                            </div>
                        </div>

                        <div class="pt-2 flex items-center gap-3">
                            <a
                                v-if="settings?.social_links?.instagram"
                                :href="settings.social_links.instagram"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-xs font-medium text-ink hover:border-olive transition"
                            >
                                <Instagram class="w-4 h-4 text-terracotta" />
                                <span>اینستاگرام</span>
                            </a>
                            <a
                                v-if="settings?.social_links?.telegram"
                                :href="settings.social_links.telegram"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-xs font-medium text-ink hover:border-olive transition"
                            >
                                <Send class="w-4 h-4 text-olive" />
                                <span>تلگرام</span>
                            </a>
                        </div>
                    </div>

                    <div class="bg-surface border border-line rounded-2xl p-6 flex flex-col justify-between gap-6">
                        <div class="space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-terracotta/15 text-terracotta flex items-center justify-center">
                                <MapPin class="w-5 h-5" />
                            </div>
                            <h2 class="text-lg font-bold text-ink">نشانی رستوران</h2>
                            <p class="text-sm text-muted leading-loose">{{ settings.address }}</p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a
                                v-if="settings.map_url"
                                :href="settings.map_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-olive text-olive text-sm font-medium hover:bg-olive hover:text-white transition"
                            >
                                <ExternalLink class="w-4 h-4" />
                                <span>مسیریابی روی نقشه</span>
                            </a>
                            <Link
                                href="/reservation"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 transition"
                            >
                                <CalendarCheck class="w-4 h-4" />
                                <span>رزرو آنلاین میز</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>