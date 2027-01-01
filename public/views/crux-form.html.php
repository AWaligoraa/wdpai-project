<?php
require __DIR__ . '/i18n.html.php';
$isEdit = $crux !== null && $crux->getId() !== null;
$action = $isEdit
    ? '/trails/' . (int) $trail->getId() . '/cruxes/' . (int) $crux->getId() . '/edit'
    : '/trails/' . (int) $trail->getId() . '/cruxes/new';
?>
<main class="page form-layout">
        <section class="page-intro">
            <p class="eyebrow"><?= $e('admin.eyebrow') ?></p>
            <h1><?= $isEdit ? $e('form.crux_edit_title') : $e('form.crux_new_title') ?></h1>
            <p><?= $e('form.crux_lead', ['name' => $trail->getName()]) ?></p>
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

            <form class="trail-form" method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" data-validate="crux" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="name"><?= $e('form.crux_name') ?></label>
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
                        <label for="sortOrder"><?= $e('form.sort_order') ?></label>
                        <input
                            id="sortOrder"
                            name="sortOrder"
                            type="number"
                            min="1"
                            required
                            value="<?= (int) ($form['sortOrder'] ?? 1) ?>"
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
                    <p class="field field-wide">
                        <label for="mainImage"><?= $e('form.main_image') ?></label>
                        <input id="mainImage" name="mainImage" type="file" accept="image/jpeg,image/png,image/webp">
                    </p>
                    <?php if ($mainImage !== null): ?>
                        <div class="field field-wide media-preview">
                            <img
                                src="<?= htmlspecialchars($mainImage->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($mainImage->getAlt() ?? $translator->get('form.main_alt')), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <label>
                                <input type="checkbox" name="deleteMedia[]" value="<?= (int) $mainImage->getId() ?>">
                                <?= $e('form.delete_main') ?>
                            </label>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="gallery"><?= $e('form.gallery') ?></label>
                        <input id="gallery" name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                    </p>
                    <?php if (($gallery ?? []) !== []): ?>
                        <div class="field field-wide media-grid">
                            <?php foreach ($gallery as $item): ?>
                                <figure class="media-preview">
                                    <img
                                        src="<?= htmlspecialchars($item->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars((string) ($item->getAlt() ?? $translator->get('form.gallery_alt')), ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                    <label>
                                        <input type="checkbox" name="deleteMedia[]" value="<?= (int) $item->getId() ?>">
                                        <?= $e('form.delete') ?>
                                    </label>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="youtubeUrl"><?= $e('form.youtube') ?></label>
                        <input
                            id="youtubeUrl"
                            name="youtubeUrl"
                            type="url"
                            maxlength="255"
                            placeholder="https://www.youtube.com/watch?v=..."
                            value="<?= htmlspecialchars((string) ($form['youtubeUrl'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="videoStart"><?= $e('form.video_start') ?></label>
                        <input
                            id="videoStart"
                            name="videoStart"
                            type="text"
                            inputmode="numeric"
                            maxlength="8"
                            placeholder="<?= $e('form.time_placeholder_start') ?>"
                            value="<?= htmlspecialchars((string) ($form['videoStart'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field">
                        <label for="videoEnd"><?= $e('form.video_end') ?></label>
                        <input
                            id="videoEnd"
                            name="videoEnd"
                            type="text"
                            inputmode="numeric"
                            maxlength="8"
                            placeholder="<?= $e('form.time_placeholder_end') ?>"
                            value="<?= htmlspecialchars((string) ($form['videoEnd'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide meta"><?= $e('form.video_help') ?></p>
                </div>
                <p class="form-actions">
                    <button type="submit"><?= $isEdit ? $e('form.save_changes') : $e('form.crux_save') ?></button>
                    <a href="/trails/<?= (int) $trail->getId() ?>"><?= $e('form.cancel') ?></a>
                </p>
            </form>
        </section>
    </main>
