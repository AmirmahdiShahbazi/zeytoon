<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Phone, MapPin, Clock, Instagram, Send, Utensils } from 'lucide-vue-next';
import { toPersianDigits } from '@/Composables/usePersian';

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
});

const page = usePage();
const restaurantName = computed(() => props.settings?.restaurant_name || page.props.branding?.restaurant_name || 'رستوران زیتون');
</script>

<template>
    <footer class="bg-olive text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                <!-- معرفی کوتاه -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img
                            v-if="settings?.logo"
                            :src="settings.logo"
                            :alt="restaurantName"
                            class="w-10 h-10 rounded-xl object-cover bg-white"
                        />
                        <div v-else class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center">
                            <Utensils class="w-5 h-5" />
                        </div>
                        <span class="text-lg font-bold">{{ restaurantName }}</span>
                    </div>
                    <p class="text-sm text-white/80 leading-relaxed">
                        {{ settings?.tagline || 'تجربه‌ای دل‌نشین از طعم غذاهای اصیل ایرانی با مواد اولیه تازه و فضایی گرم.' }}
                    </p>
                </div>

                <!-- دسترسی سریع -->
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white">دسترسی سریع</h3>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><Link href="/" class="hover:text-white transition">صفحه اصلی</Link></li>
                        <li><Link href="/menu" class="hover:text-white transition">منوی رستوران</Link></li>
                        <li><Link href="/about" class="hover:text-white transition">درباره ما</Link></li>
                        <li><Link href="/gallery" class="hover:text-white transition">گالری تصاویر</Link></li>
                        <li><Link href="/reservation" class="hover:text-white transition">رزرو میز</Link></li>
                        <li><Link href="/contact" class="hover:text-white transition">تماس با ما</Link></li>
                    </ul>
                </div>

                <!-- اطلاعات تماس -->
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white">اطلاعات تماس</h3>
                    <ul class="space-y-3 text-sm text-white/80">
                        <li v-if="settings?.phone" class="flex items-start gap-2.5">
                            <Phone class="w-4 h-4 shrink-0 mt-0.5 text-terracotta" />
                            <a :href="`tel:${settings.phone}`" class="ltr-content hover:text-white transition">
                                {{ toPersianDigits(settings.phone) }}
                            </a>
                        </li>
                        <li v-if="settings?.address" class="flex items-start gap-2.5">
                            <MapPin class="w-4 h-4 shrink-0 mt-0.5 text-terracotta" />
                            <span class="leading-relaxed">{{ settings.address }}</span>
                        </li>
                    </ul>
                </div>

                <!-- ساعات کاری و شبکه‌ها -->
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white">ساعات کاری و ارتباط</h3>
                    <div v-if="settings?.opening_hours" class="flex items-start gap-2.5 text-sm text-white/80 mb-5">
                        <Clock class="w-4 h-4 shrink-0 mt-0.5 text-terracotta" />
                        <span class="leading-relaxed">{{ toPersianDigits(settings.opening_hours) }}</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <a
                            v-if="settings?.social_links?.instagram"
                            :href="settings.social_links.instagram"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="اینستاگرام"
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-terracotta flex items-center justify-center transition"
                        >
                            <Instagram class="w-4 h-4" />
                        </a>
                        <a
                            v-if="settings?.social_links?.telegram"
                            :href="settings.social_links.telegram"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="تلگرام"
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-terracotta flex items-center justify-center transition"
                        >
                            <Send class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/75">
                <p>تمامی حقوق این وب‌سایت متعلق به {{ restaurantName }} است.</p>
                <p>قدرت‌گرفته از زیتون | محصولی از Nuvrix</p>
            </div>
        </div>
    </footer>
</template>