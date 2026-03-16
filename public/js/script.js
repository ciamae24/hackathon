// Global helpers for UI enhancements

function debounce(fn, delay) {
    let timer;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

function clamp(num, min, max) {
    return Math.min(Math.max(num, min), max);
}

f// ... existing functions (debounce, clamp, etc.) ...

function setupFacultyIdMasking() {
    const fields = document.querySelectorAll('input[data-format="faculty-id"]');
    if (!fields.length) return;

    fields.forEach(field => {
        field.addEventListener('input', () => {
            validateFacultyIdField(field);
        });
    });
}



function getFieldValue(field) {
    if (field.type === 'checkbox' || field.type === 'radio') {
        return field.checked ? field.value : '';
    }
    return field.value || '';
}

function calculateFormProgress(form) {
    const fields = Array.from(form.querySelectorAll('input, select, textarea')).filter(f => f.required);
    if (!fields.length) return 0;

    const filled = fields.reduce((count, field) => {
        const value = getFieldValue(field);
        return count + (value.toString().trim() !== '' ? 1 : 0);
    }, 0);

    return Math.round((filled / fields.length) * 100);
}

function updateProgressUI(form) {
    const percent = calculateFormProgress(form);
    const label = form.querySelector('#progressPercent');
    const fill = form.querySelector('#progressFill');

    if (label) label.textContent = `${percent}%`;
    if (fill) fill.style.width = `${clamp(percent, 0, 100)}%`;
}

function loadAutoSave(form) {
    const key = form.dataset.autosaveId;
    if (!key) return;
    const stored = localStorage.getItem(`autosave:${key}`);
    if (!stored) return;

    try {
        const data = JSON.parse(stored);
        Object.entries(data).forEach(([name, value]) => {
            const field = form.querySelector(`[name="${name}"]`);
            if (!field) return;
            if (field.type === 'checkbox' || field.type === 'radio') {
                field.checked = value === field.value || value === true;
            } else {
                field.value = value;
            }
        });
    } catch (err) {
        console.warn('Failed to parse autosave data', err);
    }
}

function saveAutoSave(form) {
    const key = form.dataset.autosaveId;
    if (!key) return;

    const fields = Array.from(form.querySelectorAll('input[name], select[name], textarea[name]'));
    const data = {};
    fields.forEach(field => {
        const name = field.getAttribute('name');
        if (!name) return;

        if (field.type === 'checkbox' || field.type === 'radio') {
            data[name] = field.checked ? field.value : '';
        } else {
            data[name] = field.value;
        }
    });

    localStorage.setItem(`autosave:${key}`, JSON.stringify(data));
}

function clearAutoSave(form) {
    const key = form.dataset.autosaveId;
    if (!key) return;
    localStorage.removeItem(`autosave:${key}`);
}

function setupAutoSaveAndProgress() {
    const forms = document.querySelectorAll('form[data-autosave-id]');
    if (!forms.length) return;

    forms.forEach(form => {
        loadAutoSave(form);
        updateProgressUI(form);

        const update = () => {
            saveAutoSave(form);
            updateProgressUI(form);
        };

        form.addEventListener('input', debounce(update, 200));
        form.addEventListener('change', update);

        form.addEventListener('submit', () => {
            clearAutoSave(form);
        });
    });
}

function formatFacultyId(value) {
    // Normalize digits only
    const digits = value.replace(/\D/g, '');
    const parts = [];

    if (digits.length > 0) parts.push(digits.substring(0, 4));
    if (digits.length > 4) parts.push(digits.substring(4, 6));
    if (digits.length > 6) parts.push(digits.substring(6, 11));

    return parts.join('-');
}


function setupFacultyIdMasking() {
    const fields = document.querySelectorAll('input[data-format="faculty-id"]');
    if (!fields.length) return;

    fields.forEach(field => {
        field.addEventListener('input', () => {
            const cursor = field.selectionStart;
            field.value = formatFacultyId(field.value);
            validateFacultyIdField(field);

            field.setSelectionRange(cursor, cursor);
        });
    });
}


function validateFacultyIdField(field) {
    const value = field.value.trim();
    const isValid = /^\d{4}-\d{2}-\d{5}$/.test(value);
    const errorEl = field.parentElement.querySelector('.field-error');

    if (!errorEl) return isValid;
    if (!isValid) {
        errorEl.textContent = 'Faculty ID must be in the format 0000-00-00000.';
        field.classList.add('input-error');
    } else {
        errorEl.textContent = '';
        field.classList.remove('input-error');
    }
    return isValid;
}

function setupConfirmSubmits() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const idFields = form.querySelectorAll('input[data-format="faculty-id"]');
            let valid = true;
            idFields.forEach(field => {
                if (!validateFacultyIdField(field)) valid = false;
            });

            if (!valid) {
                e.preventDefault();
                return;
            }

            if (!confirm('Are you sure you want to submit this form?')) {
                e.preventDefault();
            }
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    setupFacultySearch();
    setupFacultyIdMasking();
    setupAutoSaveAndProgress();
    setupConfirmSubmits();
});
