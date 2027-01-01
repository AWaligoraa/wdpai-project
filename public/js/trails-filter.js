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

function collectFilters(form) {
    const payload = {
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
        exposure: fieldValue(form, 'exposure'),
        technical_min: fieldValue(form, 'technical_min'),
        technical_max: fieldValue(form, 'technical_max'),
        fitness_min: fieldValue(form, 'fitness_min'),
        fitness_max: fieldValue(form, 'fitness_max'),
        km_min: fieldValue(form, 'km_min'),
        km_max: fieldValue(form, 'km_max'),
        elevation_min: fieldValue(form, 'elevation_min'),
        elevation_max: fieldValue(form, 'elevation_max'),
    };

    const huts = form.elements.namedItem('huts');
    if (huts && huts.checked) {
        payload.huts = '1';
    }

    return payload;
}

function queryFromFilters(payload) {
    const params = new URLSearchParams();

    Object.entries(payload).forEach(([name, value]) => {
        if (name === 'csrfToken' || value === '') {
            return;
        }

        params.set(name, value);
    });

    const query = params.toString();
    return query === '' ? '/trails' : '/trails?' + query;
}

function apiQueryFromFilters(payload) {
    const params = new URLSearchParams();

    Object.entries(payload).forEach(([name, value]) => {
        if (name === 'csrfToken' || value === '') {
            return;
        }

        params.set(name, value);
    });

    const query = params.toString();
    return query === '' ? '/api/trails' : '/api/trails?' + query;
}

function setStatus(message, isError = false) {
    const status = document.querySelector('[data-filter-status]');
    if (!status) {
        return;
    }

    if (!message) {
        status.hidden = true;
        status.textContent = '';
        status.classList.remove('is-error');
        return;
    }

    status.hidden = false;
    status.textContent = message;
    status.classList.toggle('is-error', isError);
}

function renderTrailCard(trail) {
    const item = document.createElement('li');
    item.className = 'card trail-result-card';

    const media = document.createElement('div');
    media.className = 'trail-card-media';

    if (trail.imagePath) {
        const image = document.createElement('img');
        image.src = trail.imagePath;
        image.alt = trail.imageAlt || trail.name;
        image.width = 800;
        image.height = 520;
        media.append(image);
    }

    const badges = document.createElement('div');
    badges.className = 'badge-row';

    const exposure = document.createElement('span');
    exposure.className = 'badge';
    exposure.textContent = trail.exposureBadge;
    badges.append(exposure);

    if (trail.hasHut) {
        const hut = document.createElement('span');
        hut.className = 'badge badge-accent';
        hut.textContent = trail.hutBadge;
        badges.append(hut);
    }

    media.append(badges);

    const body = document.createElement('div');
    body.className = 'trail-result-body';

    const heading = document.createElement('h3');
    const titleLink = document.createElement('a');
    titleLink.href = trail.href;
    titleLink.textContent = trail.name;
    heading.append(titleLink);

    const params = document.createElement('p');
    params.className = 'param-row';
    [trail.lengthLabel, trail.elevationLabel, trail.durationLabel, trail.technicalLabel, trail.cruxLabel].forEach((label, index) => {
        const span = document.createElement('span');
        if (index === 0) {
            const strong = document.createElement('strong');
            strong.textContent = label;
            span.append(strong);
        } else {
            span.textContent = label;
        }
        params.append(span);
    });

    const description = document.createElement('p');
    description.textContent = trail.shortDescription;

    const details = document.createElement('a');
    details.className = 'button';
    details.href = trail.href;
    details.textContent = trail.detailsLabel;

    body.append(heading, params, description, details);
    item.append(media, body);

    return item;
}

function renderResults(payload) {
    const count = document.querySelector('[data-results-count]');
    const empty = document.querySelector('[data-results-empty]');
    const list = document.querySelector('[data-results-list]');

    if (count) {
        count.textContent = payload.countLabel || '';
    }

    if (!list || !empty) {
        return;
    }

    list.replaceChildren();

    if (!payload.trails || payload.trails.length === 0) {
        empty.hidden = false;
        empty.textContent = payload.emptyMessage || t('js.filter_empty');
        list.hidden = true;
        return;
    }

    empty.hidden = true;
    list.hidden = false;
    payload.trails.forEach((trail) => {
        list.append(renderTrailCard(trail));
    });
}

async function readJsonResponse(response) {
    const data = await response.json().catch(() => null);

    if (!response.ok) {
        const errors = data && Array.isArray(data.errors) ? data.errors : [t('js.filter_error')];
        const error = new Error(errors.join(' '));
        error.status = response.status;
        error.errors = errors;
        throw error;
    }

    if (!data || data.ok !== true) {
        throw new Error(t('js.filter_error'));
    }

    return data;
}

async function loadTrails(method, payload, updateHistory) {
    const form = document.querySelector('form[data-filter-api]');
    const submit = form?.querySelector('button[type="submit"]');

    setStatus(t('js.filter_loading'));
    if (submit) {
        submit.disabled = true;
    }

    try {
        const response = method === 'POST'
            ? await fetch('/api/trails', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify(payload),
            })
            : await fetch(apiQueryFromFilters(payload), {
                method: 'GET',
                headers: {
                    Accept: 'application/json',
                },
            });

        const data = await readJsonResponse(response);
        renderResults(data);
        setStatus('');

        if (updateHistory) {
            history.pushState({ filters: payload }, '', queryFromFilters(payload));
        }
    } catch (error) {
        const message = Array.isArray(error.errors) && error.errors.length > 0
            ? error.errors.join(' ')
            : t('js.filter_error');
        setStatus(message, true);
    } finally {
        if (submit) {
            submit.disabled = false;
        }
    }
}

function applyFiltersFromLocation() {
    const form = document.querySelector('form[data-filter-api]');
    if (!form) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    ['exposure', 'technical_min', 'technical_max', 'fitness_min', 'fitness_max', 'km_min', 'km_max', 'elevation_min', 'elevation_max'].forEach((name) => {
        const field = form.elements.namedItem(name);
        if (field && typeof field.value === 'string') {
            field.value = params.get(name) || '';
        }
    });

    const huts = form.elements.namedItem('huts');
    if (huts) {
        huts.checked = params.get('huts') === '1';
    }

    loadTrails('GET', collectFilters(form), false);
}

const filterForm = document.querySelector('form[data-filter-api]');

filterForm?.addEventListener('submit', (event) => {
    event.preventDefault();

    if (filterForm.querySelector('.js-form-errors:not([hidden])')) {
        return;
    }

    loadTrails('POST', collectFilters(filterForm), true);
});

document.querySelector('[data-filter-clear]')?.addEventListener('click', (event) => {
    if (!filterForm) {
        return;
    }

    event.preventDefault();
    filterForm.reset();
    const exposure = filterForm.elements.namedItem('exposure');
    if (exposure) {
        exposure.value = '';
    }
    loadTrails('GET', collectFilters(filterForm), true);
});

window.addEventListener('popstate', () => {
    applyFiltersFromLocation();
});
