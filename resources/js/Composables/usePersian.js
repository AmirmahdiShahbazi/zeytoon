const persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

export function toPersianDigits(value) {
    if (value === null || value === undefined) return '';
    return String(value).replace(/\d/g, (d) => persianDigits[Number(d)]);
}

export function formatPrice(amount) {
    if (amount === null || amount === undefined || amount === '') return '';
    const formatted = Number(amount).toLocaleString('en-US');
    return `${toPersianDigits(formatted)} تومان`;
}