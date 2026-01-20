import { EventManager } from './EventManager.js';

export class FormValidator extends EventManager {
    static validationRules = {
        required: (value) => value.trim() !== '',
        email: (value) => EventManager.validateEmail(value),
        minLength: (value, min) => value.length >= min,
        maxLength: (value, max) => value.length <= max
    };

    constructor(formSelector) {
        super();
        this.form = document.querySelector(formSelector);
        this.errors = new Map();
    }

    init() {
        if (this.form) {
            this.setupValidation();
        }
    }

    setupValidation() {
        const requiredFields = this.form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            this.addEventListener(field, 'blur', () => this.validateField(field));
            this.addEventListener(field, 'input', () => this.clearFieldError(field));
        });

        this.addEventListener(this.form, 'submit', (event) => this.handleFormSubmit(event));
    }

    validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name || field.id;
        const errors = [];

        // Verplicht veld validatie
        if (field.hasAttribute('required') && !this.validationRules.required(value)) {
            errors.push('Dit veld is verplicht');
        }

        // Email validatie
        if (field.type === 'email' && value && !this.validationRules.email(value)) {
            errors.push('Voer een geldig e-mailadres in');
        }

        // Min length validatie
        const minLength = field.getAttribute('minlength');
        if (minLength && value && !this.validationRules.minLength(value, parseInt(minLength))) {
            errors.push(`Minimum ${minLength} karakters vereist`);
        }

        // Max length validatie
        const maxLength = field.getAttribute('maxlength');
        if (maxLength && value && !this.validationRules.maxLength(value, parseInt(maxLength))) {
            errors.push(`Maximum ${maxLength} karakters toegestaan`);
        }

        if (errors.length > 0) {
            this.showFieldError(field, errors[0]);
            return false;
        } else {
            this.clearFieldError(field);
            return true;
        }
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        errorDiv.style.cssText = `
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 5px;
        `;
        
        field.parentNode.appendChild(errorDiv);
        field.style.borderColor = '#e74c3c';
        
        this.errors.set(field, errorDiv);
    }

    clearFieldError(field) {
        if (this.errors.has(field)) {
            const errorDiv = this.errors.get(field);
            errorDiv.remove();
            this.errors.delete(field);
        }
        field.style.borderColor = '';
    }

    handleFormSubmit(event) {
        const requiredFields = this.form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            event.preventDefault();
            EventManager.createNotification('Corrigeer de fouten in het formulier', 'error');
        }
    }

    static addCustomRule(name, validator) {
        this.validationRules[name] = validator;
    }
}
