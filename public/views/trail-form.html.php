<?php
require __DIR__ . '/i18n.html.php';
$isEdit = isset($trail) && $trail !== null;
$action = $isEdit ? '/trails/' . (int) $trail->getId() . '/edit' : '/trails/new';
$cancelHref = $isEdit ? '/trails/' . (int) $trail->getId() : '/trails';
$currentImage = $isEdit ? (string) ($trail->getImagePath() ?? '') : '';
$currentGpx = $isEdit ? (string) ($trail->getGpxPath() ?? '') : '';
$userSuffix = !empty($currentUserName)
    ? ' (' . (string) $currentUserName . ')'
    : '';
?>
<main class="page form-layout">
        <section class="page-intro">
            <p class="eyebrow"><?= $e('admin.eyebrow') ?></p>
            <h1><?= $isEdit ? $e('form.trail_edit_title') : $e('form.trail_new_title') ?></h1>
            <p>
                <?= $isEdit
                    ? $e('form.trail_edit_lead', ['user' => $userSuffix])
                    : $e('form.trail_new_lead', ['user' => $userSuffix]) ?>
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
                        <label for="name"><?= $e('form.trail_name') ?></label>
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
                        <label for="region"><?= $e('form.region') ?></label>
                        <input
                            id="region"
                            name="region"
                            type="text"
                            maxlength="100"
                            value="<?= htmlspecialchars((string) ($form['region'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="description"><?= $e('form.description') ?></label>
                        <textarea id="description" name="description" rows="4"><?= htmlspecialchars((string) ($form['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </p>
                    <p class="field field-wide">
                        <label for="descriptionEn"><?= $e('form.description_en') ?></label>
                        <textarea id="descriptionEn" name="descriptionEn" rows="4"><?= htmlspecialchars((string) ($form['descriptionEn'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </p>
                    <p class="field">
                        <label for="length"><?= $e('form.length') ?></label>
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
                        <label for="elevation"><?= $e('form.elevation') ?></label>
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
                        <label for="duration"><?= $e('form.duration') ?></label>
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
                        <label for="exposure"><?= $e('form.exposure') ?></label>
                        <select id="exposure" name="exposure">
                            <?php foreach (['niska', 'srednia', 'wysoka', 'skrajna'] as $value): ?>
                                <option
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= (($form['exposure'] ?? 'niska') === $value) ? 'selected' : '' ?>
                                >
                                    <?= $e('exposure.option.' . $value) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p class="field">
                        <label for="difficulty"><?= $e('form.technical') ?></label>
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
                        <label for="fitness"><?= $e('form.fitness') ?></label>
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
                            <?= $e('form.hut') ?>
                        </label>
                    </p>
                    <p class="field field-wide">
                        <label for="photo"><?= $e('form.photo') ?></label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                    </p>
                    <?php if ($currentImage !== ''): ?>
                        <div class="field field-wide media-preview">
                            <img
                                src="<?= htmlspecialchars($currentImage, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($trail->getImageAlt() ?? $trail->getName()), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <p class="meta"><?= $e('form.keep_photo') ?></p>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="gpx"><?= $e('form.gpx') ?></label>
                        <input id="gpx" name="gpx" type="file" accept=".gpx,application/gpx+xml,application/xml,text/xml">
                        <span class="meta"><?= $e('form.gpx_help') ?></span>
                    </p>
                    <?php if ($currentGpx !== ''): ?>
                        <p class="field field-wide meta">
                            <?= $e('form.current_gpx') ?>
                            <a href="<?= htmlspecialchars($currentGpx, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($currentGpx, ENT_QUOTES, 'UTF-8') ?>
                            </a>.
                            <?= $e('form.keep_gpx') ?>
                        </p>
                    <?php endif; ?>
                </div>
                <p class="form-actions">
                    <button type="submit"><?= $isEdit ? $e('form.save_changes') : $e('form.trail_save') ?></button>
                    <a href="<?= htmlspecialchars($cancelHref, ENT_QUOTES, 'UTF-8') ?>"><?= $e('form.cancel') ?></a>
                </p>
            </form>
        </section>
    </main>
