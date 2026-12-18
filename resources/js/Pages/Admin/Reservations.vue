<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Search, Trash2, Eye, X, Check, Ban, RotateCcw, Phone } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';
import PersianDatePicker from '@/Components/Common/PersianDatePicker.vue';
import { toPersianDigits } from '@/Composables/usePersian';
import { formatJalali } from '@/Composables/useJalali';

const props = defineProps({
    reservations: { type: Object, required: true },
    statuses: { type: Object, required: true },
    counts: { type: Object, default: () => ({}) },
    filters: { type: Object, default: () => ({}) },
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const dateFilter = ref(props.filters.date || '');
const selectedReservation = ref(null);

const applyFilters = () => {
    router.get('/admin/reservations', {
        search: search.value || undefined,
        status: statusFilter.value || undefined,
        date: dateFilter.value || undefined,
    }, { preserveState: true, replace: true });
};

const filterByStatus = (status) => {
    statusFilter.value = status;
    applyFilters();
};

const clearFilters = () => {
    search.value = '';
    statusFilter.value = '';
    dateFilter.value = '';
    applyFilters();
};

const updateStatus = (id, status) => {
    router.patch(`/admin/reservations/${id}/status`, { status }, {
        preserveScroll: true,
        onSuccess: () => {
            if (selectedReservation.value?.id === id) {
                selectedReservation.value = {
                    ...selectedReservation.value,
                    status,
                    status_label: props.statuses[status],
                };
            }
        },
    });
};

const deleteReservation = (res) => {
    if (confirm(`آیا از حذف درخواست رزرو «${res.customer_name}» مطمئن هستید؟`)) {
        router.delete(`/admin/reservations/${res.id}`, { preserveScroll: true });
    }
};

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
    <Head title="مدیریت رزروها" />
    <AdminLayout>
        <div class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-ink">مدیریت درخواست‌های رزرو</h2>
                <p class="text-sm text-muted mt-1">بررسی، تأیید یا رد درخواست‌های رزرو میز</p>
            </div>

            <!-- تب‌های وضعیت -->
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="filterByStatus('')"
                    :class="[
                        'px-3.5 py-2 rounded-xl text-xs font-medium border cursor-pointer',
                        !statusFilter ? 'bg-olive text-white border-olive' : 'bg-surface border-line text-ink',
                    ]"
                >
                    همه ({{ toPersianDigits(counts.all ?? 0) }})
                </button>
                <button
                    v-for="(label, key) in statuses"
                    :key="key"
                    type="button"
                    @click="filterByStatus(key)"
                    :class="[
                        'px-3.5 py-2 rounded-xl text-xs font-medium border cursor-pointer',
                        statusFilter === key ? 'bg-olive text-white border-olive' : 'bg-surface border-line text-ink',
                    ]"
                >
                    {{ label }} ({{ toPersianDigits(counts[key] ?? 0) }})
                </button>
            </div>

            <!-- جست‌وجو و فیلتر تاریخ شمسی -->
            <form
                @submit.prevent="applyFilters"
                novalidate
                class="bg-surface border border-line rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3"
            >
                <div class="relative">
                    <Search class="w-4 h-4 text-muted absolute top-1/2 -translate-y-1/2 start-3" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="نام مشتری یا شماره تماس..."
                        class="w-full rounded-xl border border-line ps-9 pe-3 py-2.5 text-sm focus:outline-none focus:border-olive"
                    />
                </div>

                <PersianDatePicker
                    v-model="dateFilter"
                    :clearable="true"
                    placeholder="فیلتر بر اساس تاریخ"
                />

                <button
                    type="submit"
                    class="py-2.5 px-4 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 cursor-pointer"
                >
                    جست‌وجو
                </button>

                <button
                    type="button"
                    @click="clearFilters"
                    class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl border border-line text-sm text-muted hover:text-ink cursor-pointer"
                >
                    <RotateCcw class="w-3.5 h-3.5" />
                    <span>پاک کردن فیلترها</span>
                </button>
            </form>

            <!-- جدول رزروها -->
            <div class="bg-surface border border-line rounded-2xl overflow-hidden">
                <div v-if="reservations.data.length" class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-cream text-muted text-xs">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">نام مشتری</th>
                                <th class="px-5 py-3.5 font-medium">تماس</th>
                                <th class="px-5 py-3.5 font-medium">نفرات</th>
                                <th class="px-5 py-3.5 font-medium">تاریخ و ساعت</th>
                                <th class="px-5 py-3.5 font-medium">وضعیت</th>
                                <th class="px-5 py-3.5 font-medium">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="res in reservations.data" :key="res.id" class="hover:bg-cream/40">
                                <td class="px-5 py-3.5 font-semibold text-ink">{{ res.customer_name }}</td>
                                <td class="px-5 py-3.5 text-muted">
                                    <a :href="`tel:${res.phone}`" class="ltr-content hover:text-olive">
                                        {{ toPersianDigits(res.phone) }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5">{{ toPersianDigits(res.guest_count) }} نفر</td>
                                <td class="px-5 py-3.5 text-muted">
                                    {{ formatJalali(res.reservation_date) }} | {{ toPersianDigits(res.reservation_time) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <select
                                        :value="res.status"
                                        @change="updateStatus(res.id, $event.target.value)"
                                        :class="['rounded-lg px-2.5 py-1 text-xs font-semibold cursor-pointer', statusBadge(res.status)]"
                                    >
                                        <option v-for="(label, key) in statuses" :key="key" :value="key">
                                            {{ label }}
                                        </option>
                                    </select>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <button
                                            v-if="res.status === 'pending'"
                                            type="button"
                                            @click="updateStatus(res.id, 'approved')"
                                            class="p-1.5 rounded-lg bg-status-success/15 text-status-success hover:bg-status-success hover:text-white cursor-pointer transition"
                                            title="تأیید رزرو"
                                        >
                                            <Check class="w-4 h-4" />
                                        </button>
                                        <button
                                            v-if="res.status === 'pending'"
                                            type="button"
                                            @click="updateStatus(res.id, 'rejected')"
                                            class="p-1.5 rounded-lg bg-status-danger/15 text-status-danger hover:bg-status-danger hover:text-white cursor-pointer transition"
                                            title="رد درخواست"
                                        >
                                            <Ban class="w-4 h-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="selectedReservation = res"
                                            class="p-1.5 rounded-lg border border-line text-ink hover:border-olive cursor-pointer"
                                            title="جزئیات"
                                        >
                                            <Eye class="w-4 h-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteReservation(res)"
                                            class="p-1.5 rounded-lg border border-line text-status-danger hover:bg-status-danger/10 cursor-pointer"
                                            title="حذف"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="p-6">
                    <EmptyState title="درخواست رزروی یافت نشد" />
                </div>

                <!-- صفحه‌بندی -->
                <div
                    v-if="reservations.prev_page_url || reservations.next_page_url"
                    class="px-5 py-3 border-t border-line flex items-center justify-between text-xs"
                >
                    <Link
                        v-if="reservations.prev_page_url"
                        :href="reservations.prev_page_url"
                        class="px-3 py-1.5 rounded-lg border border-line hover:border-olive"
                    >
                        صفحه قبل
                    </Link>
                    <span v-else></span>

                    <span class="text-muted">
                        صفحه {{ toPersianDigits(reservations.current_page) }} از {{ toPersianDigits(reservations.last_page) }}
                    </span>

                    <Link
                        v-if="reservations.next_page_url"
                        :href="reservations.next_page_url"
                        class="px-3 py-1.5 rounded-lg border border-line hover:border-olive"
                    >
                        صفحه بعد
                    </Link>
                    <span v-else></span>
                </div>
            </div>
        </div>

        <!-- مودال جزئیات رزرو -->
        <div
            v-if="selectedReservation"
            @click.self="selectedReservation = null"
            class="fixed inset-0 z-50 bg-ink/60 flex items-center justify-center p-4"
        >
            <div class="bg-surface border border-line rounded-2xl w-full max-w-md p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-line pb-3">
                    <h3 class="font-bold text-ink">جزئیات درخواست #{{ toPersianDigits(selectedReservation.id) }}</h3>
                    <button type="button" @click="selectedReservation = null" class="text-muted hover:text-ink cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">نام مشتری:</dt><dd class="font-semibold">{{ selectedReservation.customer_name }}</dd></div>
                    <div class="flex justify-between items-center">
                        <dt class="text-muted">شماره تماس:</dt>
                        <dd>
                            <a :href="`tel:${selectedReservation.phone}`" class="inline-flex items-center gap-1.5 text-olive font-semibold ltr-content">
                                <Phone class="w-3.5 h-3.5" />
                                <span>{{ toPersianDigits(selectedReservation.phone) }}</span>
                            </a>
                        </dd>
                    </div>
                    <div class="flex justify-between"><dt class="text-muted">تعداد نفرات:</dt><dd>{{ toPersianDigits(selectedReservation.guest_count) }} نفر</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">تاریخ و ساعت:</dt><dd>{{ formatJalali(selectedReservation.reservation_date) }} | {{ toPersianDigits(selectedReservation.reservation_time) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">وضعیت فعلی:</dt><dd class="font-semibold">{{ selectedReservation.status_label }}</dd></div>
                    <div v-if="selectedReservation.message" class="pt-2 border-t border-line">
                        <dt class="text-muted mb-1">توضیحات مشتری:</dt>
                        <dd class="text-ink bg-cream rounded-xl p-3 leading-relaxed">{{ selectedReservation.message }}</dd>
                    </div>
                </dl>

                <div class="pt-3 border-t border-line flex flex-wrap gap-2">
                    <button
                        type="button"
                        @click="updateStatus(selectedReservation.id, 'approved')"
                        class="flex-1 py-2 rounded-xl bg-status-success text-white text-xs font-semibold cursor-pointer"
                    >
                        تأیید رزرو
                    </button>
                    <button
                        type="button"
                        @click="updateStatus(selectedReservation.id, 'rejected')"
                        class="flex-1 py-2 rounded-xl bg-status-danger text-white text-xs font-semibold cursor-pointer"
                    >
                        رد درخواست
                    </button>
                    <button
                        type="button"
                        @click="updateStatus(selectedReservation.id, 'completed')"
                        class="flex-1 py-2 rounded-xl bg-status-info text-white text-xs font-semibold cursor-pointer"
                    >
                        انجام شد
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>