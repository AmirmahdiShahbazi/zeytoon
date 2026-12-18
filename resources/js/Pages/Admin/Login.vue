<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const demoMode = computed(() => Boolean(page.props.demo_mode));

const fillDemoCredentials = () => {
    form.username = 'admin';
    form.password = 'Zeytoon@1405';
};
const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="ورود به پنل مدیریت" />
    <div dir="rtl" class="min-h-screen bg-cream flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-olive">ورود به پنل زیتون</h1>
                <p class="text-sm text-muted mt-1">لطفاً نام کاربری و رمز عبور خود را وارد کنید</p>
            </div>

            <form @submit.prevent="submit" novalidate  class="space-y-4">
                <div
                    v-if="demoMode"
                    class="mt-5 p-4 rounded-xl bg-cream border border-line text-xs space-y-2"
                >
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-olive">اطلاعات ورود نسخه دمو:</span>
                        <button
                            type="button"
                            @click="fillDemoCredentials"
                            class="px-2.5 py-1 rounded-lg bg-terracotta text-white font-medium hover:opacity-95 cursor-pointer"
                        >
                            پر کردن خودکار
                        </button>
                    </div>
                    <p class="text-muted">نام کاربری: <span class="ltr-content font-semibold text-ink">admin</span></p>
                    <p class="text-muted">رمز عبور: <span class="ltr-content font-semibold text-ink">Zeytoon@1405</span></p>
                </div>

                <div class="mt-4 text-center">
                    <Link href="/" class="text-xs text-muted hover:text-olive transition">
                        بازگشت به وب‌سایت عمومی
                    </Link>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">نام کاربری</label>
                    <input
                        v-model="form.username"
                        type="text"
                        dir="ltr"
                        autocomplete="username"
                        required
                        class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        placeholder="admin"
                    />
                    <p v-if="form.errors.username" class="text-xs text-status-danger mt-1">
                        {{ form.errors.username }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">رمز عبور</label>
                    <input
                        v-model="form.password"
                        type="password"
                        dir="ltr"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                    />
                    <p v-if="form.errors.password" class="text-xs text-status-danger mt-1">
                        {{ form.errors.password }}
                    </p>
                </div>

                <label class="flex items-center gap-2 text-sm text-muted cursor-pointer">
                    <input v-model="form.remember" type="checkbox" class="rounded border-line text-olive" />
                    <span>مرا به خاطر بسپار</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-2.5 rounded-xl bg-olive text-white font-medium text-sm hover:opacity-95 disabled:opacity-60 transition cursor-pointer"
                >
                    {{ form.processing ? 'در حال ورود...' : 'ورود به پنل' }}
                </button>
            </form>
        </div>
    </div>
</template>