<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Calendar, ChevronRight, ChevronLeft, X } from 'lucide-vue-next';
import { toPersianDigits } from '@/Composables/usePersian';
import {
    JALALI_MONTHS,
    JALALI_WEEKDAYS_SHORT,
    toJalali,
    toGregorian,
    jalaliMonthDays,
    isoToJalaliObj,
    jalaliToIso,
    formatJalali,
} from '@/Composables/useJalali';

const props = defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'انتخاب تاریخ' },
    minToday: { type: Boolean, default: false },
    clearable: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const rootRef = ref(null);
const isOpen = ref(false);

const now = new Date();
const todayIso = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
const todayJ = toJalali(now.getFullYear(), now.getMonth() + 1, now.getDate());

const initialJ = isoToJalaliObj(props.modelValue) || todayJ;
const viewYear = ref(initialJ.jy);
const viewMonth = ref(initialJ.jm);

watch(() => props.modelValue, (val) => {
    const parsed = isoToJalaliObj(val);
    if (parsed) {
        viewYear.value = parsed.jy;
        viewMonth.value = parsed.jm;
    }
});

const selectedJ = computed(() => isoToJalaliObj(props.modelValue));
const displayValue = computed(() => formatJalali(props.modelValue));

// روز هفته اول ماه (شنبه = ۰ ... جمعه = ۶)
const firstDayOffset = computed(() => {
    const { gy, gm, gd } = toGregorian(viewYear.value, viewMonth.value, 1);
    const jsDay = new Date(gy, gm - 1, gd).getDay(); // 0=Sun ... 6=Sat
    return (jsDay + 1) % 7;
});

const daysInMonth = computed(() => jalaliMonthDays(viewYear.value, viewMonth.value));

const isDisabled = (day) => {
    if (!props.minToday) return false;
    return jalaliToIso(viewYear.value, viewMonth.value, day) < todayIso;
};

const isSelected = (day) => {
    return (
        selectedJ.value &&
        selectedJ.value.jy === viewYear.value &&
        selectedJ.value.jm === viewMonth.value &&
        selectedJ.value.jd === day
    );
};

const isToday = (day) => {
    return todayJ.jy === viewYear.value && todayJ.jm === viewMonth.value && todayJ.jd === day;
};

const prevMonth = () => {
    if (viewMonth.value === 1) {
        viewMonth.value = 12;
        viewYear.value -= 1;
    } else {
        viewMonth.value -= 1;
    }
};

const nextMonth = () => {
    if (viewMonth.value === 12) {
        viewMonth.value = 1;
        viewYear.value += 1;
    } else {
        viewMonth.value += 1;
    }
};

const selectDay = (day) => {
    if (isDisabled(day)) return;
    emit('update:modelValue', jalaliToIso(viewYear.value, viewMonth.value, day));
    isOpen.value = false;
};

const selectToday = () => {
    viewYear.value = todayJ.jy;
    viewMonth.value = todayJ.jm;
    emit('update:modelValue', todayIso);
    isOpen.value = false;
};

const clearValue = () => {
    emit('update:modelValue', '');
    isOpen.value = false;
};

const onClickOutside = (e) => {
    if (rootRef.value && !rootRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

onMounted(() => document.addEventListener('click', onClickOutside));
onUnmounted(() => document.removeEventListener('click', onClickOutside));
</script>

<template>
    <div ref="rootRef" class="relative">
        <button
            type="button"
            @click="isOpen = !isOpen"
            class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm flex items-center justify-between gap-2 focus:outline-none focus:border-olive cursor-pointer text-right"
        >
            <span :class="displayValue ? 'text-ink font-medium' : 'text-muted'">
                {{ displayValue || placeholder }}
            </span>
            <span class="flex items-center gap-1.5 shrink-0">
                <X
                    v-if="clearable && modelValue"
                    @click.stop="clearValue"
                    class="w-4 h-4 text-muted hover:text-status-danger"
                />
                <Calendar class="w-4 h-4 text-olive" />
            </span>
        </button>

        <div
            v-if="isOpen"
            class="absolute z-50 mt-2 w-72 bg-surface border border-line rounded-2xl shadow-lg p-4 start-0"
        >
            <!-- هدر ماه و سال -->
            <div class="flex items-center justify-between mb-3">
                <button
                    type="button"
                    @click="prevMonth"
                    class="p-1.5 rounded-lg hover:bg-cream text-ink cursor-pointer"
                    aria-label="ماه قبل"
                >
                    <ChevronRight class="w-4 h-4" />
                </button>
                <span class="text-sm font-bold text-ink">
                    {{ JALALI_MONTHS[viewMonth - 1] }} {{ toPersianDigits(viewYear) }}
                </span>
                <button
                    type="button"
                    @click="nextMonth"
                    class="p-1.5 rounded-lg hover:bg-cream text-ink cursor-pointer"
                    aria-label="ماه بعد"
                >
                    <ChevronLeft class="w-4 h-4" />
                </button>
            </div>

            <!-- روزهای هفته -->
            <div class="grid grid-cols-7 gap-1 text-center text-xs text-muted font-medium mb-1.5">
                <span v-for="w in JALALI_WEEKDAYS_SHORT" :key="w" class="py-1">{{ w }}</span>
            </div>

            <!-- شبکه روزهای ماه -->
            <div class="grid grid-cols-7 gap-1 text-center text-xs">
                <span v-for="n in firstDayOffset" :key="`empty-${n}`"></span>

                <button
                    v-for="day in daysInMonth"
                    :key="day"
                    type="button"
                    :disabled="isDisabled(day)"
                    @click="selectDay(day)"
                    :class="[
                        'h-8 rounded-lg font-medium transition',
                        isDisabled(day)
                            ? 'text-muted/40 cursor-not-allowed'
                            : isSelected(day)
                                ? 'bg-olive text-white font-bold cursor-pointer'
                                : isToday(day)
                                    ? 'border border-terracotta text-terracotta hover:bg-cream cursor-pointer'
                                    : 'text-ink hover:bg-cream cursor-pointer',
                    ]"
                >
                    {{ toPersianDigits(day) }}
                </button>
            </div>

            <div class="mt-3 pt-2.5 border-t border-line flex items-center justify-between text-xs">
                <button type="button" @click="selectToday" class="text-olive font-semibold hover:underline cursor-pointer">
                    امروز
                </button>
                <button type="button" @click="isOpen = false" class="text-muted hover:text-ink cursor-pointer">
                    بستن
                </button>
            </div>
        </div>
    </div>
</template>