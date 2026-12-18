<script setup>
import { Head, useForm } from '@inertiajs/vue3';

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