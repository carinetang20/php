(function () {
    const validators = {
        'person-name': validatePersonName,
        text: validateText,
        textarea: validateTextarea,
        email: validateEmail,
        phone: validatePhone,
        integer: validateInteger,
        decimal: validateDecimal,
        date: validateDate,
        time: validateTime,
        password: validatePassword,
        gender: validateGender,
    };

    function trim(value) {
        return (value || '').trim();
    }

    function getBounds(field) {
        return {
            min: field.dataset.min ? parseInt(field.dataset.min, 10) : null,
            max: field.dataset.max ? parseInt(field.dataset.max, 10) : null,
        };
    }

    function isRequired(field) {
        return field.required || field.dataset.required === 'true';
    }

    function validatePersonName(field) {
        const value = trim(field.value);
        const min = getBounds(field).min || 2;
        const max = getBounds(field).max || 50;
        const pattern = new RegExp("^[A-Za-z][A-Za-z\\s'.-]{" + (min - 1) + ',' + (max - 1) + "}$");

        if (value === '') {
            return isRequired(field) ? 'This field is required.' : '';
        }
        if (!pattern.test(value)) {
            return 'Enter a valid name (' + min + '-' + max + ' letters).';
        }
        return '';
    }

    function validateText(field) {
        const value = trim(field.value);
        const min = getBounds(field).min || 2;
        const max = getBounds(field).max || 255;
        const pattern = /^[\p{L}\p{N}\s.,!?'"()\-\/&#@:+]+$/u;

        if (value === '') {
            return isRequired(field) ? 'This field is required.' : '';
        }
        if (value.length < min || value.length > max) {
            return 'Enter between ' + min + ' and ' + max + ' characters.';
        }
        if (!pattern.test(value)) {
            return 'Contains invalid characters.';
        }
        return '';
    }

    function validateTextarea(field) {
        const value = trim(field.value);
        const min = getBounds(field).min || 10;
        const max = getBounds(field).max || 5000;

        if (value === '') {
            return isRequired(field) ? 'This field is required.' : '';
        }
        if (value.length < min || value.length > max) {
            return 'Enter between ' + min + ' and ' + max + ' characters.';
        }
        return '';
    }

    function validateEmail(field) {
        const value = trim(field.value);

        if (value === '') {
            return isRequired(field) ? 'Email is required.' : '';
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Enter a valid email address.';
        }
        return '';
    }

    function validatePhone(field) {
        const value = trim(field.value);
        const digits = value.replace(/\D/g, '');

        if (value === '') {
            return isRequired(field) ? 'Phone number is required.' : '';
        }
        if (digits.length < 8 || digits.length > 15) {
            return 'Enter a valid phone number (8-15 digits).';
        }
        if (!/^\+?[0-9\s\-()]{8,20}$/.test(value)) {
            return 'Phone may only contain digits, spaces, +, -, and ().';
        }
        return '';
    }

    function validateInteger(field) {
        const value = trim(field.value);
        const min = getBounds(field).min ?? Number.MIN_SAFE_INTEGER;
        const max = getBounds(field).max ?? Number.MAX_SAFE_INTEGER;
        const customMessage = field.dataset.errorMessage || 'Enter a valid number.';

        if (value === '') {
            return isRequired(field) ? customMessage : '';
        }
        if (!/^-?\d+$/.test(value)) {
            return customMessage;
        }

        const number = parseInt(value, 10);
        if (number < min || number > max) {
            return customMessage;
        }
        return '';
    }

    function validateDecimal(field) {
        const value = trim(field.value);
        const min = field.dataset.min ? parseFloat(field.dataset.min) : 0;
        const max = field.dataset.max ? parseFloat(field.dataset.max) : Number.MAX_SAFE_INTEGER;

        if (value === '') {
            return isRequired(field) ? 'This field is required.' : '';
        }
        if (!/^\d+(\.\d+)?$/.test(value)) {
            return 'Enter a valid number.';
        }

        const number = parseFloat(value);
        if (Number.isNaN(number) || number < min || number > max) {
            return 'Enter a valid amount.';
        }
        return '';
    }

    function validateDate(field) {
        const value = trim(field.value);

        if (value === '') {
            return isRequired(field) ? 'Date is required.' : '';
        }
        if (!/^\d{4}-\d{2}-\d{2}$/.test(value) || Number.isNaN(Date.parse(value))) {
            return 'Enter a valid date.';
        }
        return '';
    }

    function validateTime(field) {
        const value = trim(field.value);

        if (value === '') {
            return isRequired(field) ? 'Time is required.' : '';
        }
        if (!/^([01]\d|2[0-3]):[0-5]\d$/.test(value)) {
            return 'Enter a valid time.';
        }
        return '';
    }

    function validatePassword(field) {
        const value = field.value;
        const min = getBounds(field).min || 6;

        if (value === '') {
            return isRequired(field) ? 'Password is required.' : '';
        }
        if (value.length < min) {
            return 'Password must be at least ' + min + ' characters.';
        }
        return '';
    }

    function validateGender(field) {
        const value = trim(field.value);
        if (value === '') {
            return isRequired(field) ? 'Please select a gender.' : '';
        }
        if (value !== 'Male' && value !== 'Female') {
            return 'Please select a valid gender.';
        }
        return '';
    }

    function getErrorElement(field) {
        const wrap = field.closest('.cc-field-wrap');
        if (wrap) {
            let error = wrap.querySelector('.cc-field-error');
            if (!error) {
                error = document.createElement('div');
                error.className = 'cc-field-error';
                error.setAttribute('role', 'alert');
                wrap.appendChild(error);
            }
            return error;
        }

        let sibling = field.nextElementSibling;
        if (sibling && sibling.classList.contains('cc-field-error')) {
            return sibling;
        }

        const error = document.createElement('div');
        error.className = 'cc-field-error';
        error.setAttribute('role', 'alert');
        field.insertAdjacentElement('afterend', error);
        return error;
    }

    function setFieldState(field, message) {
        const errorEl = getErrorElement(field);
        const invalid = message !== '';

        field.classList.toggle('cc-invalid', invalid);
        field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        errorEl.textContent = message;
        errorEl.classList.toggle('is-visible', invalid);
    }

    function validateField(field) {
        const type = field.dataset.validate;
        if (!type || !validators[type]) {
            return '';
        }

        const message = validators[type](field);
        setFieldState(field, message);
        return message;
    }

    function validateRadioGroup(form, name, message) {
        const checked = form.querySelector('input[name="' + name + '"]:checked');
        const first = form.querySelector('input[name="' + name + '"]');
        if (!first) {
            return '';
        }

        const group = first.closest('.gender-wrapper, .topic-grid, .type-grid, .purpose-grid, .payment-options') || first.closest('.mb-3, .form-group');
        const invalid = !checked;

        if (group) {
            group.classList.toggle('cc-invalid', invalid);
        }

        if (invalid) {
            let error = group ? group.querySelector('.cc-group-error') : null;
            if (!error && group) {
                error = document.createElement('div');
                error.className = 'cc-field-error cc-group-error';
                error.setAttribute('role', 'alert');
                group.insertAdjacentElement('afterend', error);
            }
            if (error) {
                error.textContent = message;
                error.classList.add('is-visible');
            }
            return message;
        }

        if (group) {
            group.classList.remove('cc-invalid');
            const error = group.nextElementSibling;
            if (error && error.classList.contains('cc-group-error')) {
                error.classList.remove('is-visible');
                error.textContent = '';
            }
        }

        return '';
    }

    function validateFormFields(form) {
        let hasError = false;

        form.querySelectorAll('[data-validate]').forEach(function (field) {
            if (validateField(field) !== '') {
                hasError = true;
            }
        });

        ['gender', 'topic', 'type', 'purpose', 'payment'].forEach(function (name) {
            const field = form.querySelector('input[name="' + name + '"]');
            if (!field) {
                return;
            }

            const required = field.required || form.querySelector('input[name="' + name + '"][required]');
            if (!required) {
                return;
            }

            if (validateRadioGroup(form, name, 'Please make a selection.') !== '') {
                hasError = true;
            }
        });

        if (hasError) {
            const firstInvalid = form.querySelector('.cc-invalid, .cc-field-error.is-visible');
            if (firstInvalid) {
                const focusTarget = firstInvalid.matches('input, textarea, select')
                    ? firstInvalid
                    : form.querySelector('.cc-invalid input, [data-validate].cc-invalid');
                if (focusTarget) {
                    focusTarget.focus();
                }
            }
        }

        return !hasError;
    }

    window.ccValidateForm = function (form) {
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-cc-validate')) {
            return true;
        }

        return validateFormFields(form);
    };

    function initForm(form) {
        let submitted = false;

        form.querySelectorAll('[data-validate]').forEach(function (field) {
            field.addEventListener('blur', function () {
                if (submitted || trim(field.value) !== '') {
                    validateField(field);
                }
            });

            field.addEventListener('input', function () {
                if (submitted || field.classList.contains('cc-invalid')) {
                    validateField(field);
                }
            });

            field.addEventListener('change', function () {
                if (submitted || field.classList.contains('cc-invalid') || trim(field.value) !== '') {
                    validateField(field);
                }
            });
        });

        form.addEventListener('submit', function (event) {
            submitted = true;

            if (!validateFormFields(form)) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    }

    function bootValidation() {
        document.querySelectorAll('form[data-cc-validate]').forEach(function (form) {
            if (form.dataset.ccValidationInit === '1') {
                return;
            }

            form.dataset.ccValidationInit = '1';
            initForm(form);
        });
    }

    bootValidation();
    document.addEventListener('DOMContentLoaded', bootValidation);
})();
