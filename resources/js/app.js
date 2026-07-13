import 'bootstrap-icons/font/bootstrap-icons.css';
import './bootstrap';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;

const yearElement = document.querySelector('[data-current-year]');
if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
}

for (const button of document.querySelectorAll('[data-password-toggle]')) {
    button.addEventListener('click', () => {
        const selector = button.getAttribute('data-password-toggle');
        const input = selector ? document.querySelector(selector) : null;

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const shouldShow = input.type === 'password';
        input.type = shouldShow ? 'text' : 'password';
        button.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');

        const icon = button.querySelector('i');
        if (icon) {
            icon.className = shouldShow ? 'bi bi-eye-slash' : 'bi bi-eye';
        }
    });
}
