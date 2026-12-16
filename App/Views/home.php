<?php
$title = 'Главная страница';
require __DIR__ . '/layout-start.php';
?>
<?php if ($user !== null): ?>
    <p>Вы вошли как <strong><?= $escape($user['full_name']) ?></strong>.</p>
    <a class="btn btn-primary mb-3" href="<?= $escape(\App\Core\Auth::destination($user)) ?>">В свой раздел</a>
    <?php require __DIR__ . '/logout-form.php'; ?>
<?php else: ?>
    <p>Сервис подачи заявок на стажировки и обучающие программы.</p>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="/login">Войти</a>
        <a class="btn btn-outline-secondary" href="/register">Зарегистрироваться</a>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/layout-end.php'; ?>
