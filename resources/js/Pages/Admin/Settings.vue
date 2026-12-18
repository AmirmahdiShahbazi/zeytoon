<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Save, Palette, RotateCcw, Trash2, UtensilsCrossed } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    settings: { type: Object, required: true },
});

const colorPresets = [
    { name: 'زیتون اصیل (پیش‌فرض)', primary: '#293D2F', secondary: '#C87955', background: '#F7F5EF' },
    { name: 'زعفرانی گرم', primary: '#5A2A27', secondary: '#D49B38', background: '#FAF6F0' },
    { name: 'کافه ذغالی مدرن', primary: '#1F2937', secondary: '#C26D4A', background: '#F6F6F4' },
    { name: 'فیروزه‌ای سنتی', primary: '#1E4D4B', secondary: '#C9824B', background: '#F4F7F6' },
];

const previews = ref({
    logo: props.settings.logo_url || null,
    hero_image: props.settings.hero_image_url || null,
    about_image: props.settings.about_image_url || null,
});

const form = useForm({
    restaurant_name: props.settings.restaurant_name || '',
    tagline: props.settings.tagline || '',
    phone: props.settings.phone || '',
    email: props.settings.email || '',
    address: props.settings.address || '',
    opening_hours: props.settings.opening_hours || '',
    map_url: props.settings.map_url || '',
    social_links: {
        instagram: props.settings.social_links?.instagram || '',
        telegram: props.settings.social_links?.telegram || '',
    },
    primary_color: props.settings.primary_color || '#293D2F',
    secondary_color: props.settings.secondary_color || '#C87955',
    background_color: props.settings.background_color || '#F7F5EF',
    hero_title: props.settings.hero_title || '',
    hero_description: props.settings.hero_description || '',
    about_title: props.settings.about_title || '',
    about_description: props.settings.about_description || '',
    logo: null,
    hero_image: null,
    about_image: null,
    remove_logo: false,
    remove_hero_image: false,
    remove_about_image: false,
});

const applyPreset = (preset) => {
    form.primary_color = preset.primary;
    form.secondary_color = preset.secondary;
    form.background_color = preset.background;
};

const resetDefaultColors = () => {
    applyPreset(colorPresets[0]);
};

const onFileChange = (field, event) => {
    const file = event.target.files?.[0];
    if (!file) return;
    form[field] = file;
    form[`remove_${field}`] = false;
    previews.value[field] = URL.createObjectURL(file);
};

const removeImage = (field) => {
    form[field] = null;
    form[`remove_${field}`] = true;
    previews.value[field] = null;
};

const submit = () => {
    form.post('/admin/settings', {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="تنظیمات و ظاهر وب‌سایت" />
    <AdminLayout>
        <form @submit.prevent="submit" novalidate class="space-y-6 max-w-5xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-ink">تنظیمات و ظاهر وب‌سایت</h2>
                    <p class="text-sm text-muted mt-1">شخصی‌سازی برند، رنگ‌ها، اطلاعات تماس و محتوای صفحات</p>
                </div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 disabled:opacity-60 cursor-pointer"
                >
                    <Save class="w-4 h-4" />
                    <span>{{ form.processing ? 'در حال ذخیره...' : 'ذخیره تغییرات' }}</span>
                </button>
            </div>

            <!-- ۱. تنظیمات ظاهر و رنگ‌های برند -->
            <div class="bg-surface border border-line rounded-2xl p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
                    <div class="flex items-center gap-2">
                        <Palette class="w-5 h-5 text-olive" />
                        <h3 class="font-bold text-ink">ظاهر و رنگ‌های برند رستوران</h3>
                    </div>
                    <button
                        type="button"
                        @click="resetDefaultColors"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-muted hover:text-olive cursor-pointer"
                    >
                        <RotateCcw class="w-3.5 h-3.5" />
                        <span>بازگردانی رنگ‌های پیش‌فرض</span>
                    </button>
                </div>

                <!-- پالت‌های آماده پیشنهادی -->
                <div>
                    <p class="text-xs font-medium text-muted mb-2.5">پالت‌های آماده پیشنهادی:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <button
                            v-for="preset in colorPresets"
                            :key="preset.name"
                            type="button"
                            @click="applyPreset(preset)"
                            :class="[
                                'p-3 rounded-xl border text-right transition cursor-pointer',
                                form.primary_color === preset.primary && form.secondary_color === preset.secondary
                                    ? 'border-olive bg-olive/5'
                                    : 'border-line hover:border-olive/40',
                            ]"
                        >
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-5 h-5 rounded-full border border-black/10" :style="{ backgroundColor: preset.primary }"></span>
                                <span class="w-5 h-5 rounded-full border border-black/10" :style="{ backgroundColor: preset.secondary }"></span>
                                <span class="w-5 h-5 rounded-full border border-black/10" :style="{ backgroundColor: preset.background }"></span>
                            </div>
                            <span class="text-xs font-semibold text-ink">{{ preset.name }}</span>
                        </button>
                    </div>
                </div>

                <!-- انتخاب رنگ دستی + پیش‌نمایش زنده -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center pt-2">
                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">رنگ اصلی (هدر و دکمه‌ها)</label>
                            <div class="flex items-center gap-2 border border-line rounded-xl p-2">
                                <input v-model="form.primary_color" type="color" class="w-8 h-8 rounded cursor-pointer border-0" />
                                <input v-model="form.primary_color" type="text" dir="ltr" class="w-full text-xs focus:outline-none" />
                            </div>
                            <p v-if="form.errors.primary_color" class="text-xs text-status-danger mt-1">{{ form.errors.primary_color }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">رنگ مکمل (تأکید بصری)</label>
                            <div class="flex items-center gap-2 border border-line rounded-xl p-2">
                                <input v-model="form.secondary_color" type="color" class="w-8 h-8 rounded cursor-pointer border-0" />
                                <input v-model="form.secondary_color" type="text" dir="ltr" class="w-full text-xs focus:outline-none" />
                            </div>
                            <p v-if="form.errors.secondary_color" class="text-xs text-status-danger mt-1">{{ form.errors.secondary_color }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">رنگ پس‌زمینه سایت</label>
                            <div class="flex items-center gap-2 border border-line rounded-xl p-2">
                                <input v-model="form.background_color" type="color" class="w-8 h-8 rounded cursor-pointer border-0" />
                                <input v-model="form.background_color" type="text" dir="ltr" class="w-full text-xs focus:outline-none" />
                            </div>
                            <p v-if="form.errors.background_color" class="text-xs text-status-danger mt-1">{{ form.errors.background_color }}</p>
                        </div>
                    </div>

                    <!-- کارت پیش‌نمایش زنده -->
                    <div class="lg:col-span-6">
                        <p class="text-xs font-medium text-muted mb-2">پیش‌نمایش زنده وب‌سایت عمومی:</p>
                        <div
                            class="rounded-2xl border border-line p-4 space-y-3 transition-colors"
                            :style="{ backgroundColor: form.background_color }"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img v-if="previews.logo" :src="previews.logo" alt="لوگو" class="w-8 h-8 rounded-lg object-cover" />
                                    <div v-else class="w-8 h-8 rounded-lg text-white flex items-center justify-center" :style="{ backgroundColor: form.primary_color }">
                                        <UtensilsCrossed class="w-4 h-4" />
                                    </div>
                                    <span class="font-bold text-sm text-ink">{{ form.restaurant_name || 'نام رستوران' }}</span>
                                </div>
                                <span
                                    class="px-3 py-1 rounded-lg text-white text-xs font-medium"
                                    :style="{ backgroundColor: form.primary_color }"
                                >
                                    رزرو میز
                                </span>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-line flex items-center justify-between">
                                <span class="text-xs font-bold text-ink">{{ form.hero_title || 'تیتر صفحه اصلی' }}</span>
                                <span
                                    class="px-2.5 py-1 rounded-lg text-white text-[11px] font-medium"
                                    :style="{ backgroundColor: form.secondary_color }"
                                >
                                    پیشنهاد ویژه
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ۲. اطلاعات پایه و تماس -->
            <div class="bg-surface border border-line rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-ink border-b border-line pb-3">اطلاعات پایه و تماس</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">نام رستوران</label>
                        <input v-model="form.restaurant_name" type="text" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                        <p v-if="form.errors.restaurant_name" class="text-xs text-status-danger mt-1">{{ form.errors.restaurant_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">شعار کوتاه</label>
                        <input v-model="form.tagline" type="text" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">شماره تماس</label>
                        <input v-model="form.phone" type="text" dir="ltr" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">ایمیل</label>
                        <input v-model="form.email" type="email" dir="ltr" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                        <p v-if="form.errors.email" class="text-xs text-status-danger mt-1">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">ساعات کاری</label>
                        <input v-model="form.opening_hours" type="text" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">لینک نقشه (اختیاری)</label>
                        <input v-model="form.map_url" type="url" dir="ltr" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                        <p v-if="form.errors.map_url" class="text-xs text-status-danger mt-1">{{ form.errors.map_url }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">آدرس کامل</label>
                    <textarea v-model="form.address" rows="2" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">لینک اینستاگرام</label>
                        <input v-model="form.social_links.instagram" type="url" dir="ltr" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                        <p v-if="form.errors['social_links.instagram']" class="text-xs text-status-danger mt-1">{{ form.errors['social_links.instagram'] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">لینک تلگرام</label>
                        <input v-model="form.social_links.telegram" type="url" dir="ltr" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                        <p v-if="form.errors['social_links.telegram']" class="text-xs text-status-danger mt-1">{{ form.errors['social_links.telegram'] }}</p>
                    </div>
                </div>
            </div>

            <!-- ۳. محتوای صفحه اصلی و درباره ما -->
            <div class="bg-surface border border-line rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-ink border-b border-line pb-3">محتوای بخش معرفی و درباره ما</h3>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">تیتر اصلی صفحه اول (Hero)</label>
                    <input v-model="form.hero_title" type="text" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">توضیحات بخش اصلی</label>
                    <textarea v-model="form.hero_description" rows="2" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">عنوان بخش درباره ما</label>
                    <input v-model="form.about_title" type="text" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">متن درباره ما</label>
                    <textarea v-model="form.about_description" rows="4" class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"></textarea>
                </div>
            </div>

            <!-- ۴. لوگو و تصاویر اصلی -->
            <div class="bg-surface border border-line rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-ink border-b border-line pb-3">لوگو و تصاویر اصلی</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-ink">لوگو رستوران</label>
                            <button
                                v-if="previews.logo"
                                type="button"
                                @click="removeImage('logo')"
                                class="text-xs text-status-danger inline-flex items-center gap-1 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                                <span>حذف</span>
                            </button>
                        </div>
                        <img v-if="previews.logo" :src="previews.logo" alt="لوگو" class="h-20 w-20 rounded-xl object-cover border border-line" />
                        <input type="file" accept="image/*" @change="onFileChange('logo', $event)" class="block w-full text-xs text-muted file:me-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-olive/10 file:text-olive cursor-pointer" />
                        <p v-if="form.errors.logo" class="text-xs text-status-danger">{{ form.errors.logo }}</p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-ink">تصویر بخش Hero</label>
                            <button
                                v-if="previews.hero_image"
                                type="button"
                                @click="removeImage('hero_image')"
                                class="text-xs text-status-danger inline-flex items-center gap-1 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                                <span>حذف</span>
                            </button>
                        </div>
                        <img v-if="previews.hero_image" :src="previews.hero_image" alt="Hero" class="h-24 w-full rounded-xl object-cover border border-line" />
                        <input type="file" accept="image/*" @change="onFileChange('hero_image', $event)" class="block w-full text-xs text-muted file:me-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-olive/10 file:text-olive cursor-pointer" />
                        <p v-if="form.errors.hero_image" class="text-xs text-status-danger">{{ form.errors.hero_image }}</p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-ink">تصویر بخش درباره ما</label>
                            <button
                                v-if="previews.about_image"
                                type="button"
                                @click="removeImage('about_image')"
                                class="text-xs text-status-danger inline-flex items-center gap-1 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                                <span>حذف</span>
                            </button>
                        </div>
                        <img v-if="previews.about_image" :src="previews.about_image" alt="درباره ما" class="h-24 w-full rounded-xl object-cover border border-line" />
                        <input type="file" accept="image/*" @change="onFileChange('about_image', $event)" class="block w-full text-xs text-muted file:me-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-olive/10 file:text-olive cursor-pointer" />
                        <p v-if="form.errors.about_image" class="text-xs text-status-danger">{{ form.errors.about_image }}</p>
                    </div>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>