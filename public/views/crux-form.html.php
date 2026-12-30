<?php
$isEdit = $crux !== null && $crux->getId() !== null;
$action = $isEdit
    ? '/trails/' . (int) $trail->getId() . '/cruxes/' . (int) $crux->getId() . '/edit'
    : '/trails/' . (int) $trail->getId() . '/cruxes/new';
?>
<main class="page form-layout">
        <section class="page-intro">
            <p class="eyebrow">Panel administracyjny</p>
            <h1><?= $isEdit ? 'Edytuj crux' : 'Dodaj crux' ?></h1>
            <p>
                Szlak:
                <?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?>.
                Możesz dodać zdjęcie główne, zdjęcia z przejścia i filmy.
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

            <form class="trail-form" method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" data-validate="crux" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="name">Nazwa cruxu</label>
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
                        <label for="sortOrder">Kolejność</label>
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
                        <label for="description">Opis</label>
                        <textarea id="description" name="description" rows="4"><?= htmlspecialchars((string) ($form['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </p>
                    <p class="field field-wide">
                        <label for="mainImage">Zdjęcie główne</label>
                        <input id="mainImage" name="mainImage" type="file" accept="image/jpeg,image/png,image/webp">
                    </p>
                    <?php if ($mainImage !== null): ?>
                        <div class="field field-wide media-preview">
                            <img
                                src="<?= htmlspecialchars($mainImage->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($mainImage->getAlt() ?? 'Zdjęcie główne cruxu'), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <label>
                                <input type="checkbox" name="deleteMedia[]" value="<?= (int) $mainImage->getId() ?>">
                                Usuń zdjęcie główne
                            </label>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="gallery">Zdjęcia z przejścia</label>
                        <input id="gallery" name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                    </p>
                    <?php if (($gallery ?? []) !== []): ?>
                        <div class="field field-wide media-grid">
                            <?php foreach ($gallery as $item): ?>
                                <figure class="media-preview">
                                    <img
                                        src="<?= htmlspecialchars($item->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars((string) ($item->getAlt() ?? 'Zdjęcie z przejścia'), ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                    <label>
                                        <input type="checkbox" name="deleteMedia[]" value="<?= (int) $item->getId() ?>">
                                        Usuń
                                    </label>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <p class="field field-wide">
                        <label for="videos">Filmy z przejścia</label>
                        <input id="videos" name="videos[]" type="file" accept="video/mp4,video/webm" multiple>
                    </p>
                    <?php if (($videos ?? []) !== []): ?>
                        <div class="field field-wide media-grid">
                            <?php foreach ($videos as $item): ?>
                                <figure class="media-preview">
                                    <video controls src="<?= htmlspecialchars($item->getPath(), ENT_QUOTES, 'UTF-8') ?>"></video>
                                    <label>
                                        <input type="checkbox" name="deleteMedia[]" value="<?= (int) $item->getId() ?>">
                                        Usuń
                                    </label>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="form-actions">
                    <button type="submit"><?= $isEdit ? 'Zapisz zmiany' : 'Zapisz crux' ?></button>
                    <a href="/trails/<?= (int) $trail->getId() ?>">Anuluj</a>
                </p>
            </form>
        </section>
    </main>
