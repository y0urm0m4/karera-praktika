<?php
$title = 'Регистрация';
require __DIR__ . '/layout-start.php';
?>
<form action="/register" method="post">
    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
    <div class="mb-3">
        <label for="login" class="form-label">Логин</label>
        <input id="login" name="login" class="form-control" autocomplete="username"
               value="<?= $escape($old['login'] ?? '') ?>" minlength="3" maxlength="50" required>
    </div>
    <div class="mb-3">
        <label for="full_name" class="form-label">ФИО</label>
        <input id="full_name" name="full_name" class="form-control" autocomplete="name"
               value="<?= $escape($old['full_name'] ?? '') ?>" maxlength="150" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Телефон</label>
        <input id="phone" name="phone" type="tel" class="form-control" autocomplete="tel"
               value="<?= $escape($old['phone'] ?? '') ?>" maxlength="30" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Электронная почта</label>
        <input id="email" name="email" type="email" class="form-control" autocomplete="email"
               value="<?= $escape($old['email'] ?? '') ?>" maxlength="254" required>
    </div>
    <div class="mb-4">
        <label for="password" class="form-label">Пароль</label>
        <input id="password" name="password" type="password" class="form-control"
               autocomplete="new-password" minlength="6" aria-describedby="password-hint" required>
        <div id="password-hint" class="form-text">Не менее 6 символов.</div>
    </div>
    <button class="btn btn-primary w-100" type="submit">Создать пользователя</button>
</form>
<p class="mt-4 mb-0">Уже есть аккаунт? <a href="/login">Войти</a></p>
<?php require __DIR__ . '/layout-end.php'; ?>
