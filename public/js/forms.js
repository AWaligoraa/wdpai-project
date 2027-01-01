function t(key, replace = {}) {
    const messages = window.GRAN_I18N || {};
    let message = messages[key] || key;

    Object.entries(replace).forEach(([name, value]) => {
        message = message.replaceAll('{' + name + '}', String(value));
    });

    return message;
}

function fieldValue(form, name) {
    const field = form.elements.namedItem(name);
    if (!field || typeof field.value !== 'string') {
        return '';
    }

    return field.value.trim();
}

function showFormErrors(form, errors) {
    let box = form.querySelector('.js-form-errors');

    if (!box) {
        box = document.createElement('div');
        box.className = 'auth-form__errors js-form-errors';
        box.setAttribute('role', 'alert');
        form.prepend(box);
    }

    box.replaceChildren();

    if (errors.length === 0) {
        box.hidden = true;
        return;
    }

    const list = document.createElement('ul');
    errors.forEach((error) => {
        const item = document.createElement('li');
        item.textContent = error;
        list.append(item);
    });
    box.append(list);
    box.hidden = false;
}

function validateEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

function validateLoginForm(form) {
    const errors = [];
    const email = fieldValue(form, 'email');
    const password = fieldValue(form, 'password');

    if (!validateEmail(email)) {
        errors.push(t('js.email'));
    }

    if (password.length < 8 || password.length > 72) {
        errors.push(t('js.password_length'));
    }

    return errors;
}

function validateRegisterForm(form) {
    const errors = [];
    const name = fieldValue(form, 'name');
    const email = fieldValue(form, 'email');
    const password = fieldValue(form, 'password');
    const confirmation = fieldValue(form, 'passwordConfirmation');

    if (name === '' || name.length > 120) {
        errors.push(t('js.name'));
    }

    if (!validateEmail(email)) {
        errors.push(t('js.email'));
    }

    if (password.length < 8 || password.length > 72) {
        errors.push(t('js.password_length'));
    }

    if (password !== confirmation) {
        errors.push(t('js.password_mismatch'));
    }

    return errors;
}

function validateTrailForm(form) {
    const errors = [];
    const name = fieldValue(form, 'name');
    const length = Number(fieldValue(form, 'length'));
    const elevation = Number(fieldValue(form, 'elevation'));
    const technical = Number(fieldValue(form, 'difficulty'));
    const fitness = Number(fieldValue(form, 'fitness'));

    if (name === '' || name.length > 150) {
        errors.push(t('js.trail_name'));
    }

    if (!Number.isFinite(length) || length < 0 || length > 100) {
        errors.push(t('js.trail_length'));
    }

    if (!Number.isInteger(elevation) || elevation < 0 || elevation > 5000) {
        errors.push(t('js.trail_elevation'));
    }

    if (!Number.isInteger(technical) || technical < 1 || technical > 5) {
        errors.push(t('js.trail_technical'));
    }

    if (!Number.isInteger(fitness) || fitness < 1 || fitness > 5) {
        errors.push(t('js.trail_fitness'));
    }

    const gpxField = form.elements.namedItem('gpx');
    if (gpxField && gpxField.files && gpxField.files.length > 0) {
        const fileName = gpxField.files[0].name.toLowerCase();
        if (!fileName.endsWith('.gpx')) {
            errors.push(t('js.gpx_extension'));
        }
    }

    return errors;
}

function parseYoutubeId(url) {
    try {
        const parsed = new URL(url);
        const host = parsed.hostname.replace(/^www\./, '');
        let videoId = '';

        if (host === 'youtu.be') {
            videoId = parsed.pathname.replace(/^\//, '');
        } else if (host === 'youtube.com' || host === 'm.youtube.com' || host === 'youtube-nocookie.com') {
            videoId = parsed.searchParams.get('v') || '';
            const pathMatch = parsed.pathname.match(/^\/(?:embed|shorts|live)\/([A-Za-z0-9_-]{11})/);
            if (!videoId && pathMatch) {
                videoId = pathMatch[1];
            }
        }

        return /^[A-Za-z0-9_-]{11}$/.test(videoId) ? videoId : null;
    } catch (error) {
        return null;
    }
}

function parseTimestamp(value) {
    if (value === '') {
        return null;
    }

    if (/^\d+$/.test(value)) {
        return Number(value);
    }

    const minutes = value.match(/^(\d+):([0-5]?\d)$/);
    if (minutes) {
        return (Number(minutes[1]) * 60) + Number(minutes[2]);
    }

    const hours = value.match(/^(\d+):([0-5]?\d):([0-5]?\d)$/);
    if (hours) {
        return (Number(hours[1]) * 3600) + (Number(hours[2]) * 60) + Number(hours[3]);
    }

    return false;
}

function validateCruxForm(form) {
    const errors = [];
    const name = fieldValue(form, 'name');
    const sortOrder = Number(fieldValue(form, 'sortOrder'));
    const youtubeUrl = fieldValue(form, 'youtubeUrl');
    const videoStart = fieldValue(form, 'videoStart');
    const videoEnd = fieldValue(form, 'videoEnd');

    if (name === '' || name.length > 150) {
        errors.push(t('js.crux_name'));
    }

    if (!Number.isInteger(sortOrder) || sortOrder < 1) {
        errors.push(t('js.crux_order'));
    }

    if (youtubeUrl === '') {
        if (videoStart !== '' || videoEnd !== '') {
            errors.push(t('js.youtube_required'));
        }

        return errors;
    }

    if (!parseYoutubeId(youtubeUrl)) {
        errors.push(t('js.youtube_invalid'));
    }

    const start = parseTimestamp(videoStart);
    const end = parseTimestamp(videoEnd);

    if (start === false) {
        errors.push(t('js.time_start'));
    }

    if (end === false) {
        errors.push(t('js.time_end'));
    }

    if (typeof start === 'number' && typeof end === 'number' && end <= start) {
        errors.push(t('js.time_order'));
    }

    return errors;
}

function optionalNumber(form, name) {
    const value = fieldValue(form, name);
    return value === '' ? null : Number(value);
}

function validateFilterForm(form) {
    const errors = [];
    const pairs = [
        ['technical_min', 'technical_max', 'js.filter_technical'],
        ['fitness_min', 'fitness_max', 'js.filter_fitness'],
        ['km_min', 'km_max', 'js.filter_length'],
        ['elevation_min', 'elevation_max', 'js.filter_elevation'],
    ];

    pairs.forEach(([minName, maxName, labelKey]) => {
        const min = optionalNumber(form, minName);
        const max = optionalNumber(form, maxName);

        if (min !== null && max !== null && min > max) {
            errors.push(t('js.filter_range', { label: t(labelKey) }));
        }
    });

    return errors;
}

function validatorFor(form) {
    const type = form.dataset.validate;

    if (type === 'login') {
        return validateLoginForm;
    }

    if (type === 'register') {
        return validateRegisterForm;
    }

    if (type === 'trail') {
        return validateTrailForm;
    }

    if (type === 'crux') {
        return validateCruxForm;
    }

    if (type === 'filters') {
        return validateFilterForm;
    }

    return null;
}

function bindFormValidation(form) {
    const validate = validatorFor(form);
    if (!validate) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const errors = validate(form);
        showFormErrors(form, errors);

        if (errors.length > 0) {
            event.preventDefault();
            const firstInvalid = form.querySelector('input, select, textarea');
            firstInvalid?.focus();
        }
    });
}

document.querySelectorAll('form[data-validate]').forEach(bindFormValidation);
