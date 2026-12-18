<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { UtensilsCrossed, FolderTree, Clock, CheckCircle2, Images, ArrowLeft } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';
import { toPersianDigits } from '@/Composables/usePersian';

const props = defineProps({
    stats: { type: Object, required: true },
    recentReservations: { type: Array, default: () => [] },
});

const statCards = [
    { label: 'کل غذاهای منو', value: props.stats.menu_items, icon: UtensilsCrossed, href: '/admin/menu' },
    { label: 'دسته‌بندی‌ها', value: props.stats.categories, icon: FolderTree, href: '/admin/categories' },
    { label: 'رزروهای در انتظار', value: props.stats.pending_reservations, icon: Clock, href: '/admin/reservations?status=pending' },
    { label: 'رزروهای تأییدشده', value: props.stats.approved_reservations, icon: CheckCircle2, href: '/admin/reservations?status=approved' },
    { label: 'تصاویر گالری', value: props.stats.gallery_images, icon: Images, href: '/admin/gallery' },
];

const statusBadge = (status) => {
    const map = {
        pending: 'bg-status-warning/15 text-status-warning',
        approved: 'bg-status-success/15 text-status-success',
        rejected: 'bg-status-danger/15 text-status-danger',
        completed: 'bg-status-info/15 text-status-info',
        cancelled: 'bg-status-danger/15 text-status-danger',
    };
    return map[status] || 'bg-cream text-muted';
};
</script>

<template>
    <Head title="داشبورد مدیریت" />
    <AdminLayout>
        <div class="space-y-8">
            <div>
                <h2 class="text-2xl font-bold text-ink">داشبورد مدیریت</h2>
                <p class="text-sm text-muted mt-1">خلاصه‌ای از وضعیت منو، گالری و درخواست‌های رزرو</p>
            </div>

            <!-- کارت‌های آماری -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
                <Link
                    v-for="card in statCards"
                    :key="card.label"
                    :href="card.href"
                    class="bg-surface border border-line rounded-2xl p-5 hover:border-olive/50 transition flex items-center justify-between"
                >
                    <div>
                        <p class="text-xs text-muted">{{ card.label }}</p>
                        <p class="text-2xl font-extrabold text-ink mt-1.5">{{ toPersianDigits(card.value) }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-olive/10 text-olive flex items-center justify-center shrink-0">
                        <component :is="card.icon" class="w-5 h-5" />
                    </div>
                </Link>
            </div>

            <!-- آخرین درخواست‌های رزرو -->
            <div class="bg-surface border border-line rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                    <h3 class="font-bold text-ink">آخرین درخواست‌های رزرو</h3>
                    <Link
                        href="/admin/reservations"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-olive hover:text-terracotta"
                    >
                        <span>مشاهده همه</span>
                        <ArrowLeft class="w-3.5 h-3.5" />
                    </Link>
                </div>

                <div v-if="recentReservations.length" class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-cream text-muted text-xs">
                            <tr>
                                <th class="px-6 py-3 font-medium">نام مشتری</th>
                                <th class="px-6 py-3 font-medium">شماره تماس</th>
                                <th class="px-6 py-3 font-medium">نفرات</th>
                                <th class="px-6 py-3 font-medium">تاریخ و ساعت</th>
                                <th class="px-6 py-3 font-medium">وضعیت</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="res in recentReservations" :key="res.id" class="hover:bg-cream/50">
                                <td class="px-6 py-3.5 font-medium text-ink">{{ res.customer_name }}</td>
                                <td class="px-6 py-3.5 text-muted ltr-content text-right">{{ toPersianDigits(res.phone) }}</td>
                                <td class="px-6 py-3.5 text-ink">{{ toPersianDigits(res.guest_count) }} نفر</td>
                                <td class="px-6 py-3.5 text-muted">
                                    {{ toPersianDigits(res.reservation_date) }} - {{ toPersianDigits(res.reservation_time) }}
                                </td>
                                <td class="px-6 py-3.5">
                                    <span :class="['px-2.5 py-1 rounded-full text-xs font-semibold', statusBadge(res.status)]">
                                        {{ res.status_label }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="p-6">
                    <EmptyState title="هنوز درخواست رزروی ثبت نشده است" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>