<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    UtensilsCrossed,
    FolderTree,
    CalendarCheck,
    Images,
    Settings,
    LogOut,
    ExternalLink,
    Menu,
    X,
} from 'lucide-vue-next';
import BackButton from '@/Components/Common/BackButton.vue';


onMounted(() => {
    const root = document.documentElement;
    root.style.setProperty('--color-primary', '#293D2F');
    root.style.setProperty('--color-secondary', '#C87955');
    root.style.setProperty('--color-background', '#F7F5EF');
});

const page = usePage();
const mobileOpen = ref(false);

const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash || {});
const restaurantName = computed(() => page.props.branding?.restaurant_name || 'رستوران');
const demoMode = computed(() => Boolean(page.props.demo_mode));

const navItems = [
    { label: 'داشبورد', href: '/admin', icon: LayoutDashboard, exact: true },
    { label: 'مدیریت منو', href: '/admin/menu', icon: UtensilsCrossed },
    { label: 'دسته‌بندی‌ها', href: '/admin/categories', icon: FolderTree },
    { label: 'مدیریت رزروها', href: '/admin/reservations', icon: CalendarCheck },
    { label: 'مدیریت گالری', href: '/admin/gallery', icon: Images },
    { label: 'تنظیمات رستوران', href: '/admin/settings', icon: Settings },
];

const isActive = (item) => {
    const cleanUrl = page.url.split('?')[0];
    return item.exact ? cleanUrl === item.href : cleanUrl.startsWith(item.href);
};
</script>

<template>
    <div dir="rtl" class="min-h-screen bg-cream text-ink flex flex-col lg:flex-row">
        <!-- نوار بالای موبایل -->
        <header class="lg:hidden bg-olive text-white px-4 py-3.5 flex items-center justify-between sticky top-0 z-30">
            <div>
                <h1 class="font-bold text-base">پنل مدیریت زیتون</h1>
                <p class="text-xs text-white/75">{{ restaurantName }}</p>
            </div>
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="p-2 rounded-xl bg-white/10 hover:bg-white/20 cursor-pointer"
                aria-label="منوی مدیریت"
            >
                <X v-if="mobileOpen" class="w-5 h-5" />
                <Menu v-else class="w-5 h-5" />
            </button>
        </header>

        <!-- سایدبار دسکتاپ و منوی موبایل -->
        <aside
            :class="[
                'w-full lg:w-68 bg-olive text-white p-5 flex flex-col justify-between shrink-0',
                mobileOpen ? 'block' : 'hidden lg:flex',
            ]"
        >
            <div>
                <div class="hidden lg:block pb-5 mb-5 border-b border-white/15">
                    <h1 class="text-xl font-bold">پنل مدیریت زیتون</h1>
                    <p class="text-xs text-white/75 mt-1">{{ restaurantName }}</p>
                    <p v-if="user" class="text-xs text-terracotta mt-2 font-medium">
                        کاربر: {{ user.name }}
                    </p>
                </div>

                <nav class="space-y-1.5 text-sm">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        @click="mobileOpen = false"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition',
                            isActive(item)
                                ? 'bg-white text-olive font-semibold shadow-xs'
                                : 'text-white/85 hover:bg-white/10',
                        ]"
                    >
                        <component :is="item.icon" class="w-4 h-4 shrink-0" />
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>
            </div>

            <div class="mt-8 pt-4 border-t border-white/15 space-y-2 text-sm">
                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 transition"
                >
                    <ExternalLink class="w-4 h-4" />
                    <span>مشاهده وب‌سایت</span>
                </a>

                <Link
                    href="/admin/logout"
                    method="post"
                    as="button"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-status-danger/80 transition w-full text-right cursor-pointer"
                >
                    <LogOut class="w-4 h-4" />
                    <span>خروج از حساب</span>
                </Link>
            </div>
        </aside>

        <!-- محتوای اصلی -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
            <div v-if="page.url.split('?')[0] !== '/admin'" class="mb-4">
                <BackButton fallback="/admin" />
            </div>
            <div
                v-if="demoMode"
                class="mb-5 rounded-xl bg-status-info/10 border border-status-info/30 text-status-info px-4 py-3 text-xs sm:text-sm font-medium"
            >
                شما در حال مشاهده <strong>نسخه دمو زیتون</strong> هستید. تمام بخش‌ها برای بررسی فعال‌اند، اما امکان ثبت، ویرایش یا حذف اطلاعات در پایگاه داده غیرفعال شده است.
            </div>
            <div
                v-if="flash.success"
                class="mb-5 rounded-xl bg-status-success/10 border border-status-success/30 text-status-success px-4 py-3 text-sm font-medium"
            >
                {{ flash.success }}
            </div>
            <div
                v-if="flash.error"
                class="mb-5 rounded-xl bg-status-danger/10 border border-status-danger/30 text-status-danger px-4 py-3 text-sm font-medium"
            >
                {{ flash.error }}
            </div>

            <slot />
        </main>
    </div>
</template>