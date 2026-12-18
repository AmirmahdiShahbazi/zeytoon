<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Sparkles, UtensilsCrossed, X } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EmptyState from '@/Components/Common/EmptyState.vue';
import { formatPrice, toPersianDigits } from '@/Composables/usePersian';

const props = defineProps({
    items: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
});

const editingId = ref(null);
const previewUrl = ref(null);
const filterCategory = ref('all');

const form = useForm({
    category_id: props.categories[0]?.id ?? '',
    name: '',
    description: '',
    price: '',
    image: null,
    is_available: true,
    is_featured: false,
    sort_order: 0,
});

const filteredItems = computed(() => {
    if (filterCategory.value === 'all') return props.items;
    return props.items.filter((i) => i.category_id === filterCategory.value);
});

const onFileChange = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    form.image = file;
    previewUrl.value = URL.createObjectURL(file);
};

const startEdit = (item) => {
    editingId.value = item.id;
    form.category_id = item.category_id;
    form.name = item.name;
    form.description = item.description || '';
    form.price = item.price;
    form.image = null;
    form.is_available = Boolean(item.is_available);
    form.is_featured = Boolean(item.is_featured);
    form.sort_order = item.sort_order ?? 0;
    previewUrl.value = item.image_url || null;
};

const resetForm = () => {
    editingId.value = null;
    previewUrl.value = null;
    form.reset();
    form.category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/menu/${editingId.value}`, {
                forceFormData: true,
                onSuccess: () => resetForm(),
            });
    } else {
        form.post('/admin/menu', {
            forceFormData: true,
            onSuccess: () => resetForm(),
        });
    }
};

const toggleAvailability = (item) => {
    router.patch(`/admin/menu/${item.id}/availability`, {}, { preserveScroll: true });
};

const toggleFeatured = (item) => {
    router.patch(`/admin/menu/${item.id}/featured`, {}, { preserveScroll: true });
};

const deleteItem = (item) => {
    if (confirm(`آیا از حذف «${item.name}» اطمینان دارید؟`)) {
        router.delete(`/admin/menu/${item.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="مدیریت منو" />
    <AdminLayout>
        <div class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-ink">مدیریت غذاهای منو</h2>
                <p class="text-sm text-muted mt-1">افزودن غذا، تغییر قیمت، آپلود تصویر و مدیریت موجودی</p>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                <!-- فرم غذا -->
                <form novalidate
                    @submit.prevent="submit"
                    class="xl:col-span-4 bg-surface border border-line rounded-2xl p-5 space-y-4"
                >
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-ink">
                            {{ editingId ? 'ویرایش غذا' : 'افزودن غذای جدید' }}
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
                        <label class="block text-sm font-medium text-ink mb-1">دسته‌بندی</label>
                        <select
                            v-model="form.category_id"
                            required
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm bg-surface focus:outline-none focus:border-olive"
                        >
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.category_id" class="text-xs text-status-danger mt-1">{{ form.errors.category_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">نام غذا</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="مثلاً چلوکباب بختیاری"
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        />
                        <p v-if="form.errors.name" class="text-xs text-status-danger mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">توضیحات</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            placeholder="مواد تشکیل‌دهنده یا توضیح کوتاه..."
                            class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1">قیمت (تومان)</label>
                            <input
                                v-model.number="form.price"
                                type="number"
                                min="0"
                                required
                                class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm focus:outline-none focus:border-olive"
                            />
                            <p v-if="form.errors.price" class="text-xs text-status-danger mt-1">{{ form.errors.price }}</p>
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
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5">تصویر غذا (حداکثر ۲ مگابایت)</label>
                        <div v-if="previewUrl" class="mb-2 aspect-[16/9] rounded-xl overflow-hidden border border-line">
                            <img :src="previewUrl" alt="پیش‌نمایش" class="w-full h-full object-cover" />
                        </div>
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="onFileChange"
                            class="block w-full text-xs text-muted file:me-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-olive/10 file:text-olive file:font-medium cursor-pointer"
                        />
                        <p v-if="form.errors.image" class="text-xs text-status-danger mt-1">{{ form.errors.image }}</p>
                    </div>

                    <div class="space-y-2 pt-1">
                        <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input v-model="form.is_available" type="checkbox" class="rounded border-line text-olive" />
                            <span>موجود در رستوران</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input v-model="form.is_featured" type="checkbox" class="rounded border-line text-olive" />
                            <span>نمایش در بخش محبوب‌ترین‌های صفحه اصلی</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-olive text-white text-sm font-medium hover:opacity-95 disabled:opacity-60 cursor-pointer"
                    >
                        <Plus v-if="!editingId" class="w-4 h-4" />
                        <span>{{ form.processing ? 'در حال ذخیره...' : (editingId ? 'ذخیره تغییرات' : 'افزودن به منو') }}</span>
                    </button>
                </form>

                <!-- لیست غذاها -->
                <div class="xl:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="filterCategory = 'all'"
                            :class="[
                                'px-3.5 py-2 rounded-xl text-xs font-medium border cursor-pointer',
                                filterCategory === 'all' ? 'bg-olive text-white border-olive' : 'bg-surface border-line text-ink',
                            ]"
                        >
                            همه ({{ toPersianDigits(items.length) }})
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="filterCategory = cat.id"
                            :class="[
                                'px-3.5 py-2 rounded-xl text-xs font-medium border cursor-pointer',
                                filterCategory === cat.id ? 'bg-olive text-white border-olive' : 'bg-surface border-line text-ink',
                            ]"
                        >
                            {{ cat.name }}
                        </button>
                    </div>

                    <div v-if="filteredItems.length" class="space-y-3">
                        <div
                            v-for="item in filteredItems"
                            :key="item.id"
                            class="bg-surface border border-line rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        >
                            <div class="flex items-center gap-4">
                                <div class="w-18 h-18 rounded-xl bg-cream border border-line overflow-hidden shrink-0 flex items-center justify-center">
                                    <img v-if="item.image_url" :src="item.image_url" :alt="item.name" class="w-full h-full object-cover" />
                                    <UtensilsCrossed v-else class="w-6 h-6 text-olive/40" />
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-bold text-ink">{{ item.name }}</h4>
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-cream text-muted">
                                            {{ item.category?.name }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-bold text-olive mt-1">{{ formatPrice(item.price) }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    @click="toggleAvailability(item)"
                                    :class="[
                                        'px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer',
                                        item.is_available ? 'bg-status-success/15 text-status-success' : 'bg-status-danger/15 text-status-danger',
                                    ]"
                                >
                                    {{ item.is_available ? 'موجود' : 'ناموجود' }}
                                </button>
                                <button
                                    type="button"
                                    @click="toggleFeatured(item)"
                                    :class="[
                                        'inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer',
                                        item.is_featured ? 'bg-terracotta/15 text-terracotta' : 'bg-cream text-muted',
                                    ]"
                                >
                                    <Sparkles class="w-3.5 h-3.5" />
                                    <span>محبوب</span>
                                </button>
                                <button
                                    type="button"
                                    @click="startEdit(item)"
                                    class="p-2 rounded-lg border border-line text-ink hover:border-olive cursor-pointer"
                                    aria-label="ویرایش"
                                >
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button
                                    type="button"
                                    @click="deleteItem(item)"
                                    class="p-2 rounded-lg border border-line text-status-danger hover:bg-status-danger/10 cursor-pointer"
                                    aria-label="حذف"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                    <EmptyState v-else title="غذایی در این بخش ثبت نشده است" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>