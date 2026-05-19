/**
 * Client-side Form Validation
 * 
 * Provides real-time validation for forms with data-validate attributes
 */

class FormValidator {
    constructor(form) {
        this.form = form;
        this.errors = {};
        this.init();
    }

    init() {
        // Add validation on input
        this.form.querySelectorAll('[data-validate]').forEach(field => {
            field.addEventListener('blur', () => this.validateField(field));
            field.addEventListener('input', () => this.clearFieldError(field));
        });

        // Validate on form submit
        this.form.addEventListener('submit', (e) => {
            if (!this.validateAll()) {
                e.preventDefault();
            }
        });
    }

    validateField(field) {
        const rules = field.dataset.validate.split(',');
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';

        for (const rule of rules) {
            const [ruleName, ruleParam] = rule.split(':');
            const result = this.applyRule(field, ruleName, value, ruleParam);

            if (!result.valid) {
                isValid = false;
                errorMessage = result.message;
                break;
            }
        }

        if (!isValid) {
            this.showFieldError(field, errorMessage);
        } else {
            this.clearFieldError(field);
        }

        return isValid;
    }

    applyRule(field, ruleName, value, param) {
        const fieldName = this.getFieldLabel(field);

        switch (ruleName) {
            case 'required':
                if (!value) {
                    return { valid: false, message: `${fieldName} is required.` };
                }
                break;

            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (value && !emailRegex.test(value)) {
                    return { valid: false, message: 'Please enter a valid email address.' };
                }
                break;

            case 'min':
                if (value.length < param) {
                    return { valid: false, message: `${fieldName} must be at least ${param} characters.` };
                }
                break;

            case 'max':
                if (value.length > param) {
                    return { valid: false, message: `${fieldName} must not exceed ${param} characters.` };
                }
                break;

            case 'numeric':
                if (value && isNaN(value)) {
                    return { valid: false, message: `${fieldName} must be a number.` };
                }
                break;

            case 'integer':
                if (value && !Number.isInteger(Number(value))) {
                    return { valid: false, message: `${fieldName} must be an integer.` };
                }
                break;

            case 'positive':
                if (value && Number(value) <= 0) {
                    return { valid: false, message: `${fieldName} must be a positive number.` };
                }
                break;

            case 'nonnegative':
                if (value && Number(value) < 0) {
                    return { valid: false, message: `${fieldName} must be non-negative.` };
                }
                break;

            case 'match':
                const matchField = document.getElementById(param);
                if (matchField && value !== matchField.value) {
                    return { valid: false, message: 'Passwords do not match.' };
                }
                break;
        }

        return { valid: true };
    }

    getFieldLabel(field) {
        const label = this.form.querySelector(`label[for="${field.id}"]`);
        return label ? label.textContent.replace(' *', '') : field.name;
    }

    showFieldError(field, message) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');

        let feedback = field.parentElement.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            field.parentElement.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
    }

    validateAll() {
        let isValid = true;
        this.form.querySelectorAll('[data-validate]').forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });
        return isValid;
    }
}

// Initialize validation on all forms
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[data-validate], #productForm, #registerForm, #purchaseForm');
    forms.forEach(form => {
        new FormValidator(form);
    });

    // Bootstrap native form validation fallback
    const bsForms = document.querySelectorAll('form[novalidate]');
    bsForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
