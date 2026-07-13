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

