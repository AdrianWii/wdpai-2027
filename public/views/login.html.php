<?php $stylesheets = ['/css/login.css']; ?>

<main>
    <?php if (($errors ?? []) !== []): ?>
    <div role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

    <form id="login" method="post" action="/login">
        <h1>Logowanie</h1>

        <label for="email"><span aria-hidden="true">@</span> Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password"><span aria-hidden="true">◆</span> Hasło:</label>
        <input type="password" id="password" name="password" required>

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Zaloguj się</button>
    </form>
</main>
