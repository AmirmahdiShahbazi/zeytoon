<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { CalendarCheck, CheckCircle2, AlertCircle, Phone } from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { toPersianDigits } from '@/Composables/usePersian';
import PersianDatePicker from '@/Components/Common/PersianDatePicker.vue';
import { formatJalali } from '@/Composables/useJalali';

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
});

const page = usePage();
const flash = computed(() => page.props.flash || {});
const summary = computed(() => flash.value.reservation_summary || null);
const today = new Date().toISOString().split('T')[0];

const form = useForm({
    customer_name: '',
    phone: '',
    guest_count: 2,
    reservation_date: today,
    reservation_time: '20:00',
    message: '',
});

const submit = () => {
    form.post('/reservation', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('customer_name', 'phone', 'message');
            form.guest_count = 2;
        },
    });
};
</script>

<template>
    <Head title="رزرو میز" />
    <PublicLayout :settings="settings">
        <section class="py-12 md:py-16">
            <div class="max-w-2xl mx-auto px-4 sm:px-6">
                <div class="text-center mb-8 space-y-2">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-ink">درخواست رزرو میز</h1>
                    <p class="text-sm md:text-base text-muted">
                        اطلاعات خود را وارد کنید تا همکاران ما در {{ settings.restaurant_name }} برای هماهنگی نهایی با شما تماس بگیرند.
                    </p>
                </div>

                <!-- پیام خطای محدودیت یا سرور -->
                <div
                    v-if="flash.error"
                    class="mb-6 rounded-2xl bg-status-danger/10 border border-status-danger/30 text-status-danger px-4 py-3.5 text-sm flex items-center gap-2.5"
                >
                    <AlertCircle class="w-5 h-5 shrink-0" />
                    <span>{{ flash.error }}</span>
                </div>

                <!-- کارت تایید ثبت درخواست -->
                <div
                    v-if="flash.success && summary"
                    class="bg-surface border border-status-success/40 rounded-2xl p-6 md:p-8 text-center space-y-5 shadow-xs"
                >
                    <CheckCircle2 class="w-14 h-14 text-status-success mx-auto" />
                    <div class="space-y-2">
                        <h2 class="text-xl font-bold text-ink">درخواست شما ثبت شد</h2>
                        <p class="text-sm text-muted leading-relaxed">{{ flash.success }}</p>
                    </div>

                    <div class="bg-cream border border-line rounded-xl p-4 text-sm space-y-2 text-right max-w-md mx-auto">
                        <div class="flex justify-between">
                            <span class="text-muted">کد پیگیری:</span>
                            <span class="font-bold text-ink">#{{ toPersianDigits(summary.id) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted">نام:</span>
                            <span class="font-semibold text-ink">{{ summary.customer_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted">تعداد نفرات:</span>
                            <span class="text-ink">{{ toPersianDigits(summary.guest_count) }} نفر</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted">تاریخ و ساعت:</span>
                            <span class="text-ink">
                                {{ formatJalali(summary.reservation_date) }} - {{ toPersianDigits(summary.reservation_time) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted">وضعیت:</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-status-warning/15 text-status-warning">
                                در انتظار بررسی
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                        <Link
                            href="/menu"
                            class="px-5 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 transition"
                        >
                            مشاهده منوی رستوران
                        </Link>
                        <Link
                            href="/"
                            class="px-5 py-2.5 rounded-xl border border-line text-sm font-medium text-ink hover:border-olive transition"
                        >
                            بازگشت به صفحه اصلی
                        </Link>
                    </div>
                </div>

                <!-- فرم ثبت رزرو -->
                <form novalidate 
                    v-else
                    @submit.prevent="submit"
                    class="bg-surface border border-line rounded-2xl p-6 md:p-8 space-y-5 shadow-xs"
                >
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1.5">نام و نام خانوادگی</label>
                            <input
                                v-model="form.customer_name"
                                type="text"
                                required
                                placeholder="مثلاً علی رضایی"
                                class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                            />
                            <p v-if="form.errors.customer_name" class="text-xs text-status-danger mt-1">
                                {{ form.errors.customer_name }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-ink mb-1.5">شماره تماس</label>
                            <input
                                v-model="form.phone"
                                type="tel"
                                dir="ltr"
                                required
                                placeholder="09123456789"
                                class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                            />
                            <p v-if="form.errors.phone" class="text-xs text-status-danger mt-1">
                                {{ form.errors.phone }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1.5">تعداد نفرات</label>
                            <input
                                v-model.number="form.guest_count"
                                type="number"
                                min="1"
                                max="30"
                                required
                                class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                            />
                            <p v-if="form.errors.guest_count" class="text-xs text-status-danger mt-1">
                                {{ form.errors.guest_count }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-ink mb-1.5">تاریخ رزرو</label>
                            <PersianDatePicker
                                v-model="form.reservation_date"
                                :min-today="true"
                                placeholder="انتخاب تاریخ رزرو"
                            />
                            <p v-if="form.errors.reservation_date" class="text-xs text-status-danger mt-1">
                                {{ form.errors.reservation_date }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-ink mb-1.5">ساعت موردنظر</label>
                            <input
                                v-model="form.reservation_time"
                                type="time"
                                dir="ltr"
                                required
                                class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                            />
                            <p v-if="form.errors.reservation_time" class="text-xs text-status-danger mt-1">
                                {{ form.errors.reservation_time }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">توضیحات اختیاری</label>
                        <textarea
                            v-model="form.message"
                            rows="3"
                            placeholder="مثلاً میز کنار پنجره یا مناسبت تولد..."
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        ></textarea>
                        <p v-if="form.errors.message" class="text-xs text-status-danger mt-1">
                            {{ form.errors.message }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-olive text-white font-semibold text-sm hover:opacity-95 disabled:opacity-60 transition cursor-pointer"
                    >
                        <CalendarCheck class="w-4 h-4" />
                        <span>{{ form.processing ? 'در حال ثبت درخواست...' : 'ثبت درخواست رزرو' }}</span>
                    </button>

                    <p v-if="settings.phone" class="text-xs text-muted text-center flex items-center justify-center gap-1.5 pt-1">
                        <Phone class="w-3.5 h-3.5 text-terracotta" />
                        <span>برای رزروهای فوری با شماره</span>
                        <a :href="`tel:${settings.phone}`" class="ltr-content font-semibold text-olive">
                            {{ toPersianDigits(settings.phone) }}
                        </a>
                        <span>تماس بگیرید.</span>
                    </p>
                </form>
            </div>
        </section>
    </PublicLayout>
</template>