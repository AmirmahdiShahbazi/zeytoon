import { toPersianDigits } from './usePersian';

export const JALALI_MONTHS = [
    'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
    'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
];

export const JALALI_WEEKDAYS_SHORT = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

export function toJalali(gy, gm, gd) {
    const gdm = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    const gy2 = gm > 2 ? gy + 1 : gy;
    let days =
        355666 +
        365 * gy +
        Math.floor((gy2 + 3) / 4) -
        Math.floor((gy2 + 99) / 100) +
        Math.floor((gy2 + 399) / 400) +
        gd +
        gdm[gm - 1];

    let jy = -1595 + 33 * Math.floor(days / 12053);
    days %= 12053;
    jy += 4 * Math.floor(days / 1461);
    days %= 1461;
    if (days > 365) {
        jy += Math.floor((days - 1) / 365);
        days = (days - 1) % 365;
    }

    const jm = days < 186 ? 1 + Math.floor(days / 31) : 7 + Math.floor((days - 186) / 30);
    const jd = 1 + (days < 186 ? days % 31 : (days - 186) % 30);
    return { jy, jm, jd };
}

export function toGregorian(jy, jm, jd) {
    jy += 1595;
    let days =
        -355668 +
        365 * jy +
        Math.floor(jy / 33) * 8 +
        Math.floor(((jy % 33) + 3) / 4) +
        jd +
        (jm < 7 ? (jm - 1) * 31 : (jm - 7) * 30 + 186);

    let gy = 400 * Math.floor(days / 146097);
    days %= 146097;
    if (days > 36524) {
        gy += 100 * Math.floor(--days / 36524);
        days %= 36524;
        if (days >= 365) days++;
    }
    gy += 4 * Math.floor(days / 1461);
    days %= 1461;
    if (days > 365) {
        gy += Math.floor((days - 1) / 365);
        days = (days - 1) % 365;
    }

    let gd = days + 1;
    const isLeap = (gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0;
    const salA = [0, 31, isLeap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    let gm = 0;
    for (gm = 0; gm < 13 && gd > salA[gm]; gm++) {
        gd -= salA[gm];
    }
    return { gy, gm, gd };
}

export function jalaliMonthDays(jy, jm) {
    if (jm <= 6) return 31;
    if (jm <= 11) return 30;
    const g = toGregorian(jy, 12, 30);
    const check = toJalali(g.gy, g.gm, g.gd);
    return check.jy === jy && check.jm === 12 && check.jd === 30 ? 30 : 29;
}

export function isoToJalaliObj(isoDate) {
    if (!isoDate) return null;
    const [y, m, d] = isoDate.split('T')[0].split('-').map(Number);
    if (!y || !m || !d) return null;
    return toJalali(y, m, d);
}

export function jalaliToIso(jy, jm, jd) {
    const { gy, gm, gd } = toGregorian(jy, jm, jd);
    const pad = (n) => String(n).padStart(2, '0');
    return `${gy}-${pad(gm)}-${pad(gd)}`;
}

export function formatJalali(isoDate) {
    const j = isoToJalaliObj(isoDate);
    if (!j) return '';
    const pad = (n) => String(n).padStart(2, '0');
    return toPersianDigits(`${j.jy}/${pad(j.jm)}/${pad(j.jd)}`);
}