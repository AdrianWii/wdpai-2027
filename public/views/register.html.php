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

    <form id="register" method="post" action="/register">
        <h1>Rejestracja</h1>

                <label for="email"><span aria-hidden="true"></span> Username:</label>

        <input type="text" name="username" maxlength="50" required>
                <label for="email"><span aria-hidden="true"></span>Fullname:</label>

        <input type="text" name="full_name" maxlength="100">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="email"><span aria-hidden="true">@</span> Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password"><span aria-hidden="true">◆</span> Hasło:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password"><span aria-hidden="true">◆</span> Potwierdź hasło:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Zarejestruj się</button>
    </form>
</main>
