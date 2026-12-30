<?php
$isEdit = isset($trail) && $trail !== null;
$action = $isEdit ? '/trails/' . (int) $trail->getId() . '/edit' : '/trails/new';
$cancelHref = $isEdit ? '/trails/' . (int) $trail->getId() : '/trails';
$currentImage = $isEdit ? (string) ($trail->getImagePath() ?? '') : '';
$currentGpx = $isEdit ? (string) ($trail->getGpxPath() ?? '') : '';
?>
<main class="page form-layout">
        <section class="page-intro">
            <p class="eyebrow">Panel administracyjny</p>
            <h1><?= $isEdit ? 'Edytuj szlak' : 'Dodaj szlak' ?></h1>
            <p>
                <?= $isEdit ? 'Formularz edycji szlaku.' : 'Formularz nowego szlaku.' ?>
                Dostępny tylko dla administratora
                <?php if (!empty($currentUserName)): ?>
                    (<?= htmlspecialchars((string) $currentUserName, ENT_QUOTES, 'UTF-8') ?>)
                <?php endif; ?>.
            </p>
        </section>

        <section class="card">
            <?php if (($errors ?? []) !== []): ?>
                <div class="auth-form__errors" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="trail-form" method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" data-validate="trail" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="name">Nazwa szlaku</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            maxlength="150"
                            value="<?= htmlspecialchars((string) ($form['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="region">Region</label>
                        <input
                            id="region"
                            name="region"
                            type="text"
                            maxlength="100"
                            value="<?= htmlspecialchars((string) ($form['region'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="description">Opis</label>
                        <textarea id="description" name="description" rows="4"><?= htmlspecialchars((string) ($form['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </p>
                    <p class="field">
                        <label for="length">Długość (km)</label>
                        <input
                            id="length"
                            name="length"
                            type="number"
                            min="0"
                            max="100"
                            step="0.1"
                            required
                            value="<?= htmlspecialchars((string) ($form['length'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="elevation">Przewyższenie (m)</label>
                        <input
                            id="elevation"
                            name="elevation"
                            type="number"
                            min="0"
                            max="5000"
                            required
                            value="<?= htmlspecialchars((string) ($form['elevation'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="duration">Czas przejścia (h)</label>
                        <input
                            id="duration"
                            name="duration"
                            type="number"
                            min="0"
                            max="99"
                            step="0.1"
                            value="<?= htmlspecialchars((string) ($form['duration'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="exposure">Ekspozycja</label>
                        <select id="exposure" name="exposure">
                            <?php foreach (['niska' => 'Niska', 'srednia' => 'Średnia', 'wysoka' => 'Wysoka', 'skrajna' => 'Skrajna'] as $value => $label): ?>
                                <option
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= (($form['exposure'] ?? 'niska') === $value) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p class="field">
                        <label for="difficulty">Trudność techniczna</label>
                        <input
                            id="difficulty"
                            name="difficulty"
                            type="number"
                            min="1"
                            max="5"
                            required
                            value="<?= htmlspecialchars((string) ($form['technical'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="fitness">Wymagana kondycja</label>
                        <input
                            id="fitness"
                            name="fitness"
                            type="number"
                            min="1"
                            max="5"
                            required
                            value="<?= htmlspecialchars((string) ($form['fitness'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-checkbox">
                        <label for="hut">
                            <input
                                id="hut"
                                name="hut"
                                type="checkbox"
                                value="1"
                                <?= !empty($form['hut']) ? 'checked' : '' ?>
                            >
                            Schronisko po drodze
                        </label>
                    </p>
                    <p class="field field-wide">
                        <label for="photo">Zdjęcie główne</label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                    </p>
                    <?php if ($currentImage !== ''): ?>
                        <div class="field field-wide media-preview">
                            <img
                                src="<?= htmlspecialchars($currentImage, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($trail->getImageAlt() ?? $trail->getName()), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <p class="meta">Zostaw pole puste, aby zachować obecne zdjęcie.</p>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="gpx">Plik GPX trasy</label>
                        <input id="gpx" name="gpx" type="file" accept=".gpx,application/gpx+xml,application/xml,text/xml">
                        <span class="meta">
                            Wgraj pętlę albo trasę w dwie strony z mapa-turystyczna.pl.
                            Na mapie pojawią się punkty pośrednie z planera, a start będzie też metą.
                        </span>
                    </p>
                    <?php if ($currentGpx !== ''): ?>
                        <p class="field field-wide meta">
                            Obecny plik:
                            <a href="<?= htmlspecialchars($currentGpx, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($currentGpx, ENT_QUOTES, 'UTF-8') ?>
                            </a>.
                            Zostaw pole puste, aby go zachować.
                        </p>
                    <?php endif; ?>
                </div>
                <p class="form-actions">
                    <button type="submit"><?= $isEdit ? 'Zapisz zmiany' : 'Zapisz szlak' ?></button>
                    <a href="<?= htmlspecialchars($cancelHref, ENT_QUOTES, 'UTF-8') ?>">Anuluj</a>
                </p>
            </form>
        </section>
    </main>
