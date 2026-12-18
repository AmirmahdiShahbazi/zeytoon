<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, X, CalendarCheck, Utensils, ShieldCheck } from 'lucide-vue-next';
const props = defineProps({
    settings: { type: Object, default: () => ({}) },
});

const page = usePage();
const mobileOpen = ref(false);
const isScrolled = ref(false);
const demoMode = computed(() => Boolean(page.props.demo_mode));

const restaurantName = computed(() => props.settings?.restaurant_name || page.props.branding?.restaurant_name || 'رستوران زیتون');

const navLinks = [
    { label: 'خانه', href: '/' },
    { label: 'منو', href: '/menu' },
    { label: 'درباره ما', href: '/about' },
    { label: 'گالری', href: '/gallery' },
    { label: 'تماس با ما', href: '/contact' },
];

const isActive = (href) => {
    if (href === '/') return page.url === '/';
    return page.url.startsWith(href);
};

const handleScroll = () => {
    isScrolled.value = window.scrollY > 16;
};

onMounted(() => window.addEventListener('scroll', handleScroll, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));
</script>

<template>
    <header
        :class="[
            'sticky top-0 z-40 transition-all duration-200 border-b',
            isScrolled
                ? 'bg-surface/95 backdrop-blur-md border-line shadow-sm'
                : 'bg-cream/90 backdrop-blur-sm border-transparent',
        ]"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4">
            <!-- لوگو و نام رستوران -->
            <Link href="/" class="flex items-center gap-3 shrink-0 group">
                <img
                    v-if="settings?.logo"
                    :src="settings.logo"
                    :alt="restaurantName"
                    class="w-10 h-10 rounded-xl object-cover border border-line"
                />
                <div
                    v-else
                    class="w-10 h-10 rounded-xl bg-olive text-white flex items-center justify-center shadow-xs group-hover:opacity-95 transition"
                >
                    <Utensils class="w-5 h-5" />
                </div>
                <div class="leading-tight">
                    <span class="block text-lg font-bold text-ink">{{ restaurantName }}</span>
                    <span class="hidden sm:block text-xs text-muted">طعم اصیل ایرانی</span>
                </div>
            </Link>

            <!-- منوی دسکتاپ -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <Link
                    v-for="item in navLinks"
                    :key="item.href"
                    :href="item.href"
                    :class="[
                        'px-3.5 py-2 rounded-xl text-sm font-medium transition',
                        isActive(item.href)
                            ? 'bg-olive/10 text-olive font-semibold'
                            : 'text-ink/80 hover:text-olive hover:bg-olive/5',
                    ]"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <!-- دکمه رزرو و منوی موبایل -->
            <div class="flex items-center gap-2.5">
                <Link
                    href="/reservation"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 transition shadow-xs"
                >
                    <CalendarCheck class="w-4 h-4" />
                    <span>رزرو میز</span>
                </Link>

                <Link
                    v-if="demoMode"
                    href="/admin"
                    class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-terracotta text-terracotta text-sm font-medium hover:bg-terracotta hover:text-white transition"
                >
                    <ShieldCheck class="w-4 h-4" />
                    <span>پنل مدیریت (دمو)</span>
                </Link>

                <button
                    type="button"
                    aria-label="باز کردن منو"
                    @click="mobileOpen = !mobileOpen"
                    class="md:hidden p-2.5 rounded-xl border border-line bg-surface text-ink hover:bg-cream transition cursor-pointer"
                >
                    <X v-if="mobileOpen" class="w-5 h-5" />
                    <Menu v-else class="w-5 h-5" />
                </button>
            </div>
        </div>

        <!-- منوی کشویی موبایل -->
        <div
            v-if="mobileOpen"
            class="md:hidden bg-surface border-t border-line px-4 py-4 space-y-1.5 shadow-md"
        >
            <Link
                v-for="item in navLinks"
                :key="item.href"
                :href="item.href"
                @click="mobileOpen = false"
                :class="[
                    'block px-4 py-2.5 rounded-xl text-sm font-medium transition',
                    isActive(item.href)
                        ? 'bg-olive text-white'
                        : 'text-ink hover:bg-cream',
                ]"
            >
                {{ item.label }}
            </Link>
            <Link
                v-if="demoMode"
                href="/admin"
                @click="mobileOpen = false"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-terracotta bg-terracotta/10"
            >
                <ShieldCheck class="w-4 h-4" />
                <span>ورود به پنل مدیریت (دمو)</span>
            </Link>
        </div>
    </header>
</template>