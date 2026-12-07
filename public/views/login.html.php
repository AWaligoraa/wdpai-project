<main class="page">
        <section class="page-intro">
            <p class="eyebrow">Konto</p>
            <h1>Logowanie</h1>
            <p>Zaloguj się, aby zarządzać szlakami i cruxami.</p>
        </section>

        <section class="card">
            <?php if (!empty($error)): ?>
                <p class="meta"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <p class="meta"><?= htmlspecialchars((string) $success, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (isset($user)): ?>
                <p class="meta">
                    Entity User:
                    <?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?>)
                </p>
            <?php endif; ?>

            <form class="trail-form" method="post" action="/login">
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" required autocomplete="email">
                    </p>
                    <p class="field field-wide">
                        <label for="password">Hasło</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password">
                    </p>
                </div>
                <p class="form-actions">
                    <button type="submit">Zaloguj</button>
                    <a href="/register">Załóż konto</a>
                </p>
            </form>
        </section>
    </main>
