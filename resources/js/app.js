import './bootstrap';
import 'bootstrap';
document.addEventListener('submit', event => { if (event.target.matches('[data-confirm]') && !window.confirm(event.target.dataset.confirm)) event.preventDefault(); });

document.querySelectorAll('[data-booking-form]').forEach(form => {
    const quantity = form.querySelector('[data-booking-quantity]');
    const total = form.querySelector('[data-booking-total]');

    if (!quantity || !total) return;

    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    const updateEstimate = () => {
        const count = Math.max(1, Number.parseInt(quantity.value || '1', 10));
        const unitPrice = Number.parseFloat(quantity.dataset.unitPrice || '0');
        total.textContent = formatter.format(count * unitPrice);
    };

    quantity.addEventListener('input', updateEstimate);
    updateEstimate();
});
