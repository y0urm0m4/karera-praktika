<?php
$title = 'Вход';
require __DIR__ . '/layout-start.php';
?>
<form action="/login" method="post">
    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
    <div class="mb-3">
        <label for="login" class="form-label">Логин</label>
        <input id="login" name="login" class="form-control" autocomplete="username"
               value="<?= $escape($old['login'] ?? '') ?>" maxlength="50" required>
    </div>
    <div class="mb-4">
        <label for="password" class="form-label">Пароль</label>
        <input id="password" name="password" type="password" class="form-control"
               autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary w-100" type="submit">Войти</button>
</form>
<p class="mt-4 mb-0">Нет аккаунта? <a href="/register">Зарегистрироваться</a></p>
<?php require __DIR__ . '/layout-end.php'; ?>
