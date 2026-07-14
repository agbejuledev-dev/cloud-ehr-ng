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

const ageSource = document.querySelector('[data-age-source]');
const ageOutput = document.querySelector('[data-age-output]');

const updatePatientAge = () => {
    if (!(ageSource instanceof HTMLInputElement) || !(ageOutput instanceof HTMLElement)) {
        return;
    }

    if (!ageSource.value) {
        ageOutput.textContent = 'Select date of birth';
        return;
    }

    const birthDate = new Date(`${ageSource.value}T00:00:00`);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDifference = today.getMonth() - birthDate.getMonth();

    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
        age -= 1;
    }

    ageOutput.textContent = Number.isFinite(age) && age >= 0 ? `${age} years` : 'Invalid date';
};

if (ageSource instanceof HTMLInputElement) {
    ageSource.addEventListener('change', updatePatientAge);
    updatePatientAge();
}

const passportInput = document.querySelector('[data-passport-input]');
const passportPreview = document.querySelector('[data-passport-preview]');

if (passportInput instanceof HTMLInputElement && passportPreview instanceof HTMLElement) {
    passportInput.addEventListener('change', () => {
        const [file] = passportInput.files ?? [];

        if (!file) {
            return;
        }

        const imageUrl = URL.createObjectURL(file);
        passportPreview.replaceChildren();

        const image = document.createElement('img');
        image.src = imageUrl;
        image.alt = 'Selected passport photograph preview';
        image.addEventListener('load', () => URL.revokeObjectURL(imageUrl), { once: true });
        passportPreview.append(image);
    });
}
