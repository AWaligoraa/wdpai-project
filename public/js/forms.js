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
        errors.push('Podaj poprawny adres e-mail.');
    }

    if (password.length < 8 || password.length > 72) {
        errors.push('Hasło musi mieć od 8 do 72 znaków.');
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
        errors.push('Podaj imię i nazwisko (maksymalnie 120 znaków).');
    }

    if (!validateEmail(email)) {
        errors.push('Podaj poprawny adres e-mail.');
    }

    if (password.length < 8 || password.length > 72) {
        errors.push('Hasło musi mieć od 8 do 72 znaków.');
    }

    if (password !== confirmation) {
        errors.push('Hasła nie są takie same.');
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
        errors.push('Podaj nazwę szlaku (maksymalnie 150 znaków).');
    }

    if (!Number.isFinite(length) || length < 0 || length > 100) {
        errors.push('Podaj długość szlaku w kilometrach.');
    }

    if (!Number.isInteger(elevation) || elevation < 0 || elevation > 5000) {
        errors.push('Podaj przewyższenie w metrach.');
    }

    if (!Number.isInteger(technical) || technical < 1 || technical > 5) {
        errors.push('Trudność techniczna musi być w zakresie 1–5.');
    }

    if (!Number.isInteger(fitness) || fitness < 1 || fitness > 5) {
        errors.push('Wymagana kondycja musi być w zakresie 1–5.');
    }

    const gpxField = form.elements.namedItem('gpx');
    if (gpxField && gpxField.files && gpxField.files.length > 0) {
        const fileName = gpxField.files[0].name.toLowerCase();
        if (!fileName.endsWith('.gpx')) {
            errors.push('Wgraj trasę jako plik .gpx.');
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
        errors.push('Podaj nazwę cruxu (maksymalnie 150 znaków).');
    }

    if (!Number.isInteger(sortOrder) || sortOrder < 1) {
        errors.push('Kolejność cruxu musi być liczbą większą od zera.');
    }

    if (youtubeUrl === '') {
        if (videoStart !== '' || videoEnd !== '') {
            errors.push('Podaj link do filmu na YouTube, jeśli ustawiasz czas od albo do.');
        }

        return errors;
    }

    if (!parseYoutubeId(youtubeUrl)) {
        errors.push('Podaj poprawny link do filmu na YouTube.');
    }

    const start = parseTimestamp(videoStart);
    const end = parseTimestamp(videoEnd);

    if (start === false) {
        errors.push('Czas „od” podaj w sekundach albo jako minuty:sekundy, np. 1:23.');
    }

    if (end === false) {
        errors.push('Czas „do” podaj w sekundach albo jako minuty:sekundy, np. 2:10.');
    }

    if (typeof start === 'number' && typeof end === 'number' && end <= start) {
        errors.push('Czas „do” musi być późniejszy niż czas „od”.');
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
        ['technical_min', 'technical_max', 'trudności technicznej'],
        ['fitness_min', 'fitness_max', 'kondycji'],
        ['km_min', 'km_max', 'długości'],
        ['elevation_min', 'elevation_max', 'przewyższenia'],
    ];

    pairs.forEach(([minName, maxName, label]) => {
        const min = optionalNumber(form, minName);
        const max = optionalNumber(form, maxName);

        if (min !== null && max !== null && min > max) {
            errors.push('Minimalna wartość ' + label + ' nie może być większa od maksymalnej.');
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
