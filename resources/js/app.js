import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import Alpine from 'alpinejs';
import { Html5Qrcode } from 'html5-qrcode';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Html5Qrcode = Html5Qrcode;
window.Chart = Chart;

Alpine.start();

window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);

            if (! input) {
                return;
            }

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    document.querySelectorAll('[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[type="submit"]');

            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
            }
        });
    });
});
