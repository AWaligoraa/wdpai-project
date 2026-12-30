<main class="page auth-layout">
        <section class="page-intro">
            <p class="eyebrow">Konto</p>
            <h1>Rejestracja</h1>
            <p>Utwórz konto, aby zapisywać swoje decyzje i korzystać z aplikacji.</p>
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

            <form class="trail-form" method="post" action="/register" data-validate="register" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="name">Imię i nazwisko</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            maxlength="120"
                            autocomplete="name"
                            value="<?= htmlspecialchars((string) ($form['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="email">E-mail</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            maxlength="255"
                            autocomplete="email"
                            value="<?= htmlspecialchars((string) ($form['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="password">Hasło</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="passwordConfirmation">Powtórz hasło</label>
                        <input
                            id="passwordConfirmation"
                            name="passwordConfirmation"
                            type="password"
                            required
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                        >
                    </p>
                </div>
                <p class="form-actions">
                    <button type="submit">Zarejestruj</button>
                    <a href="/login">Mam już konto</a>
                </p>
            </form>
        </section>
    </main>
