<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Check, X } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';
import { toPersianDigits } from '@/Composables/usePersian';

defineProps({
    categories: { type: Array, default: () => [] },
});

const editingId = ref(null);

const form = useForm({
    name: '',
    description: '',
    sort_order: 0,
    is_active: true,
});

const startEdit = (cat) => {
    editingId.value = cat.id;
    form.name = cat.name;
    form.description = cat.description || '';
    form.sort_order = cat.sort_order ?? 0;
    form.is_active = Boolean(cat.is_active);
};

const cancelEdit = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/categories/${editingId.value}`, {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post('/admin/categories', {
            onSuccess: () => form.reset(),
        });
    }
};

const toggleActive = (cat) => {
    router.patch(`/admin/categories/${cat.id}/toggle`, {}, { preserveScroll: true });
};

const removeCategory = (cat) => {
    if (confirm(`آیا از حذف دسته‌بندی «${cat.name}» مطمئن هستید؟`)) {
        router.delete(`/admin/categories/${cat.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="مدیریت دسته‌بندی‌ها" />
    <AdminLayout>
        <div class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-ink">مدیریت دسته‌بندی‌های منو</h2>
                <p class="text-sm text-muted mt-1">ایجاد، ویرایش، مرتب‌سازی و فعال‌سازی دسته‌های غذا</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- فرم افزودن / ویرایش -->
                <form novalidate
                    @submit.prevent="submit"
                    class="lg:col-span-4 bg-surface border border-line rounded-2xl p-5 space-y-4"
                >
                    <h3 class="font-bold text-ink text-base">
                        {{ editingId ? 'ویرایش دسته‌بندی' : 'افزودن دسته‌بندی جدید' }}
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">عنوان دسته‌بندی</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="مثلاً غذای اصلی"
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        />
                        <p v-if="form.errors.name" class="text-xs text-status-danger mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">توضیحات کوتاه</label>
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

                    <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-line text-olive" />
                        <span>نمایش در وب‌سایت عمومی (فعال)</span>
                    </label>

                    <div class="flex items-center gap-2 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 disabled:opacity-60 cursor-pointer"
                        >
                            <Check v-if="editingId" class="w-4 h-4" />
                            <Plus v-else class="w-4 h-4" />
                            <span>{{ editingId ? 'ذخیره تغییرات' : 'افزودن دسته' }}</span>
                        </button>
                        <button
                            v-if="editingId"
                            type="button"
                            @click="cancelEdit"
                            class="px-3.5 py-2.5 rounded-xl border border-line text-sm text-muted hover:text-ink cursor-pointer"
                        >
                            <X class="w-4 h-4" />
                        </button>
                    </div>
                </form>

                <!-- لیست دسته‌بندی‌ها -->
                <div class="lg:col-span-8 bg-surface border border-line rounded-2xl overflow-hidden">
                    <div v-if="categories.length" class="divide-y divide-line">
                        <div
                            v-for="cat in categories"
                            :key="cat.id"
                            class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        >
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5">
                                    <h4 class="font-bold text-ink">{{ cat.name }}</h4>
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-cream border border-line text-muted">
                                        {{ toPersianDigits(cat.items_count) }} غذا
                                    </span>
                                    <span class="text-xs text-muted">
                                        ترتیب: {{ toPersianDigits(cat.sort_order) }}
                                    </span>
                                </div>
                                <p v-if="cat.description" class="text-xs text-muted">{{ cat.description }}</p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click="toggleActive(cat)"
                                    :class="[
                                        'px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition',
                                        cat.is_active
                                            ? 'bg-status-success/15 text-status-success'
                                            : 'bg-status-danger/15 text-status-danger',
                                    ]"
                                >
                                    {{ cat.is_active ? 'فعال' : 'غیرفعال' }}
                                </button>
                                <button
                                    type="button"
                                    @click="startEdit(cat)"
                                    aria-label="ویرایش"
                                    class="p-2 rounded-lg border border-line text-ink hover:border-olive hover:text-olive cursor-pointer"
                                >
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button
                                    type="button"
                                    @click="removeCategory(cat)"
                                    aria-label="حذف"
                                    class="p-2 rounded-lg border border-line text-status-danger hover:bg-status-danger/10 cursor-pointer"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6">
                        <EmptyState title="دسته‌بندی‌ای ثبت نشده است" />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>