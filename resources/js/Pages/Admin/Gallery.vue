<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';

defineProps({
    images: { type: Array, default: () => [] },
});

const editingId = ref(null);
const previewUrl = ref(null);

const form = useForm({
    title: '',
    description: '',
    image: null,
    sort_order: 0,
    is_active: true,
    show_on_home: true,
});

const onFileChange = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    form.image = file;
    previewUrl.value = URL.createObjectURL(file);
};

const startEdit = (img) => {
    editingId.value = img.id;
    form.title = img.title;
    form.description = img.description || '';
    form.image = null;
    form.sort_order = img.sort_order ?? 0;
    form.is_active = Boolean(img.is_active);
    form.show_on_home = Boolean(img.show_on_home);
    previewUrl.value = img.image_url;
};

const resetForm = () => {
    editingId.value = null;
    previewUrl.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/gallery/${editingId.value}`, {
                forceFormData: true,
                onSuccess: () => resetForm(),
            });
    } else {
        form.post('/admin/gallery', {
            forceFormData: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteImage = (img) => {
    if (confirm(`آیا از حذف تصویر «${img.title}» مطمئن هستید؟`)) {
        router.delete(`/admin/gallery/${img.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="مدیریت گالری" />
    <AdminLayout>
        <div class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-ink">مدیریت گالری تصاویر</h2>
                <p class="text-sm text-muted mt-1">آپلود و مرتب‌سازی تصاویر غذاها و فضای رستوران</p>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                <form novalidate
                    @submit.prevent="submit"
                    class="xl:col-span-4 bg-surface border border-line rounded-2xl p-5 space-y-4"
                >
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-ink">
                            {{ editingId ? 'ویرایش تصویر' : 'افزودن تصویر جدید' }}
                        </h3>
                        <button
                            v-if="editingId"
                            type="button"
                            @click="resetForm"
                            class="text-xs text-muted hover:text-ink inline-flex items-center gap-1 cursor-pointer"
                        >
                            <X class="w-3.5 h-3.5" />
                            <span>انصراف</span>
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">عنوان تصویر</label>
                        <input
                            v-model="form.title"
                            type="text"
                            required
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        />
                        <p v-if="form.errors.title" class="text-xs text-status-danger mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">توضیحات</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">ترتیب نمایش</label>
                        <input
                            v-model.number="form.sort_order"
                            type="number"
                            min="0"
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">فایل تصویر (حداکثر ۳ مگابایت)</label>
                        <div v-if="previewUrl" class="mb-2 aspect-[16/10] rounded-xl overflow-hidden border border-line">
                            <img :src="previewUrl" alt="پیش‌نمایش" class="w-full h-full object-cover" />
                        </div>
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            :required="!editingId"
                            @change="onFileChange"
                            class="block w-full text-xs text-muted file:me-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-olive/10 file:text-olive file:font-medium cursor-pointer"
                        />
                        <p v-if="form.errors.image" class="text-xs text-status-danger mt-1">{{ form.errors.image }}</p>
                    </div>

                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-line text-olive" />
                            <span>فعال در گالری</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input v-model="form.show_on_home" type="checkbox" class="rounded border-line text-olive" />
                            <span>نمایش در صفحه اصلی</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 disabled:opacity-60 cursor-pointer"
                    >
                        <Plus v-if="!editingId" class="w-4 h-4" />
                        <span>{{ form.processing ? 'در حال آپلود...' : (editingId ? 'ذخیره تغییرات' : 'آپلود در گالری') }}</span>
                    </button>
                </form>

                <div class="xl:col-span-8">
                    <div v-if="images.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div
                            v-for="img in images"
                            :key="img.id"
                            class="bg-surface border border-line rounded-2xl overflow-hidden flex flex-col"
                        >
                            <div class="aspect-[4/3] bg-cream relative">
                                <img :src="img.image_url" :alt="img.title" class="w-full h-full object-cover" />
                                <span
                                    v-if="!img.is_active"
                                    class="absolute top-2 start-2 px-2 py-0.5 rounded-full text-xs bg-ink/80 text-white"
                                >
                                    غیرفعال
                                </span>
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <h4 class="font-bold text-sm text-ink">{{ img.title }}</h4>
                                    <p v-if="img.description" class="text-xs text-muted mt-1 line-clamp-2">{{ img.description }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-line">
                                    <span class="text-xs text-muted">
                                        {{ img.show_on_home ? 'نمایش در صفحه اصلی' : 'فقط صفحه گالری' }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="startEdit(img)"
                                            class="p-1.5 rounded-lg border border-line text-ink hover:border-olive cursor-pointer"
                                        >
                                            <Pencil class="w-3.5 h-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteImage(img)"
                                            class="p-1.5 rounded-lg border border-line text-status-danger hover:bg-status-danger/10 cursor-pointer"
                                        >
                                            <Trash2 class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <EmptyState v-else title="هنوز تصویری در گالری آپلود نشده است" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>