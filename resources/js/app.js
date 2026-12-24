

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get') return;
    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }
    form.dataset.submitting = 'true';
    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
        button.disabled = true;
        button.classList.add('opacity-60', 'cursor-not-allowed');
    });
});
const moneyNames = ['estimated_cost', 'service_fee', 'sparepart_cost', 'amount_paid'];
const formatMoney = (value) => { const raw = String(value).trim(); const whole = /^\d+\.\d{1,2}$/.test(raw) ? raw.split('.')[0] : raw.replace(/\D/g, ''); const digits = whole.replace(/^0+(?=\d)/, ''); return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); };
document.querySelectorAll(moneyNames.map((name) => `input[name="${name}"]`).join(',')).forEach((input) => {
    input.type = 'text';
    input.inputMode = 'numeric';
    input.autocomplete = 'off';
    input.placeholder = 'Contoh: 300.000';
    input.value = formatMoney(input.value);
    input.addEventListener('input', () => { input.value = formatMoney(input.value); });
});
document.querySelectorAll('input[name="paid_at"]').forEach((input) => {
    input.lang = 'id-ID';
    input.title = 'Pilih tanggal dan waktu pembayaran';
});
document.addEventListener('submit', (event) => {
    event.target.querySelectorAll?.(moneyNames.map((name) => `input[name="${name}"]`).join(','))
        .forEach((input) => { input.value = input.value.replace(/\D/g, ''); });
}, true);
