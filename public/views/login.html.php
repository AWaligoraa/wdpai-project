<?php require __DIR__ . '/i18n.html.php'; ?>
<main class="page auth-layout">
        <section class="page-intro">
            <p class="eyebrow"><?= $e('auth.eyebrow') ?></p>
            <h1><?= $e('auth.login_title') ?></h1>
            <p><?= $e('auth.login_lead') ?></p>
        </section>

        <section class="card">
            <?php if (!empty($registered)): ?>
                <p class="message message--success" role="status"><?= $e('auth.registered') ?></p>
            <?php endif; ?>

            <?php if (($mailStatus ?? '') === 'failed'): ?>
                <p class="message message--warning" role="status"><?= $e('auth.mail_failed') ?></p>
            <?php endif; ?>

            <?php if (($errors ?? []) !== []): ?>
                <div class="auth-form__errors" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="trail-form" method="post" action="/login" data-validate="login" novalidate>
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="form-grid">
                    <p class="field field-wide">
                        <label for="email"><?= $e('auth.email') ?></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            maxlength="255"
                            autocomplete="email"
                            value="<?= htmlspecialchars((string) ($email ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </p>
                    <p class="field field-wide">
                        <label for="password"><?= $e('auth.password') ?></label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            minlength="8"
                            maxlength="72"
                            autocomplete="current-password"
                        >
                    </p>
                </div>
                <p class="form-actions">
                    <button type="submit"><?= $e('auth.login_submit') ?></button>
                    <a href="/register"><?= $e('nav.register') ?></a>
                </p>
            </form>
        </section>
    </main>
