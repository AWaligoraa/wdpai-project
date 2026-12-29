<main>
        <section class="hero">
            <div class="hero-copy">
                <p class="hero-badge">Świadoma turystyka wysokogórska</p>
                <h1>Znajdź szlak, który naprawdę dasz radę przejść</h1>
                <p>
                    Filtruj szlaki w Tatrach po ekspozycji, trudnościach
                    technicznych, kondycji, długości, przewyższeniu i schroniskach.
                    Przy cruxie zobaczysz zdjęcia i opis przejścia.
                </p>
                <p class="hero-actions">
                    <a class="button button-accent" href="/trails">Przeglądaj szlaki</a>
                    <a class="button button-ghost" href="/trails">Dobierz trasę do siebie</a>
                </p>
                <ul class="stats">
                    <li>
                        <strong><?= (int) ($trailCount ?? 0) ?></strong>
                        <span>szlaki w bazie</span>
                    </li>
                    <li>
                        <strong><?= (int) ($cruxCount ?? 0) ?></strong>
                        <span>opisane cruxy</span>
                    </li>
                    <li>
                        <strong><?= (int) ($hutCount ?? 0) ?></strong>
                        <span>trasy ze schroniskiem</span>
                    </li>
                </ul>
            </div>
            <figure class="hero-media">
                <img
                    src="/images/hero-gran.jpg"
                    alt="Górska grań i szlak wśród zielonych stoków"
                    width="1600"
                    height="1067"
                >
                <div class="hero-media-tag">
                    <span class="hero-media-tag-label">Rejon główny</span>
                    <strong>Grań Tatr Wysokich</strong>
                </div>
                <figcaption class="hero-media-bar">
                    <div>
                        <span class="hero-media-bar-label">Punkt kluczowy</span>
                        <strong>Kozia Przełęcz · 2137 m n.p.m.</strong>
                    </div>
                    <span class="hero-warning">Drabinka i łańcuchy</span>
                </figcaption>
            </figure>
        </section>

        <section id="o-aplikacji">
            <div class="section-heading">
                <h2>Trzy warstwy weryfikacji przed wejściem na szlak</h2>
            </div>
            <ul class="card-grid">
                <li class="card feature-card">
                    <h3>Ekspozycja i cruxy</h3>
                    <p>Widzisz trudne miejsca, zanim wyjdziesz na szlak, razem z opisem przejścia.</p>
                </li>
                <li class="card feature-card">
                    <h3>Schroniska po drodze</h3>
                    <p>Sprawdzasz, czy po drodze jest gdzie odpocząć albo przenocować.</p>
                </li>
                <li class="card feature-card">
                    <h3>Zdjęcia i film z trudnego miejsca</h3>
                    <p>Oglądasz crux przed decyzją, czy iść dalej, czy zawrócić.</p>
                </li>
            </ul>
        </section>

        <section>
            <div class="section-heading">
                <h2>Popularne trasy tatrzańskie</h2>
                <a href="/trails">Zobacz wszystkie</a>
            </div>
            <p class="chip-row">
                <a class="chip" href="/trails?exposure=wysoka">Wysoka ekspozycja</a>
                <a class="chip" href="/trails?huts=1">Ze schroniskiem</a>
                <a class="chip" href="/trails?technical_max=3">Łatwiejsze technicznie</a>
            </p>
            <?php if (($featuredTrails ?? []) === []): ?>
                <p class="meta">Brak szlaków do wyświetlenia.</p>
            <?php else: ?>
                <ul class="card-grid">
                    <?php foreach ($featuredTrails as $trail): ?>
                        <?php
                        $lengthLabel = str_replace('.', ',', (string) $trail->getLengthKm());
                        $durationHours = $trail->getDurationHours();
                        $durationLabel = $durationHours === null
                            ? '-'
                            : str_replace('.', ',', (string) $durationHours);
                        $imagePath = $trail->getImagePath() ?? '';
                        $imageAlt = $trail->getImageAlt() ?? $trail->getName();
                        ?>
                        <li class="card trail-card">
                            <div class="trail-card-media">
                                <?php if ($imagePath !== ''): ?>
                                    <img
                                        src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>"
                                        width="800"
                                        height="520"
                                    >
                                <?php endif; ?>
                                <div class="badge-row">
                                    <span class="badge">Ekspozycja <?= htmlspecialchars($trail->getExposureLabel(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php if ($trail->hasHut()): ?>
                                        <span class="badge badge-accent">Schronisko</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="trail-card-body">
                                <h3><a href="/trails/<?= (int) $trail->getId() ?>"><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></a></h3>
                                <p class="param-row">
                                    <span><strong><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?> km</strong></span>
                                    <span>+<?= (int) $trail->getElevationM() ?> m</span>
                                    <span>ok. <?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8') ?> h</span>
                                </p>
                                <p><?= htmlspecialchars($trail->getShortDescription(110), ENT_QUOTES, 'UTF-8') ?></p>
                                <a class="button" href="/trails/<?= (int) $trail->getId() ?>">Szczegóły</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="card elevation-card">
            <h2>Profil wysokościowy trasy</h2>
            <p>Szkic przewyższenia pomaga ocenić, gdzie na grani zaczyna się najtrudniejszy odcinek.</p>
            <svg class="ridge-line" viewBox="0 0 640 120" role="img" aria-label="Szkic profilu grani">
                <path d="M0 90 L80 78 L140 95 L220 40 L300 55 L360 18 L440 48 L520 30 L640 70" fill="none" stroke="currentColor" stroke-width="3"></path>
                <circle cx="220" cy="40" r="4"></circle>
                <circle cx="360" cy="18" r="4"></circle>
                <circle cx="520" cy="30" r="4"></circle>
            </svg>
        </section>

        <section class="banner">
            <div>
                <h2>Zawrócenie ze szlaku to nie porażka</h2>
                <p>Lepiej zejść wcześniej niż iść w niebezpieczeństwo.</p>
            </div>
            <a class="button button-accent" href="/trails">Przeglądaj szlaki</a>
        </section>
    </main>
