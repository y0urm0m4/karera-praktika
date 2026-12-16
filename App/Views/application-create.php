<?php
$title = 'Новая заявка';
require __DIR__ . '/layout-start.php';
?>
<form action="/applications/create" method="post">
    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
    <div class="mb-3">
        <label for="program_name" class="form-label">Название стажировки или программы</label>
        <input id="program_name" name="program_name" class="form-control" maxlength="200" required
               value="<?= $escape($old['program_name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label for="desired_start_date" class="form-label">Желаемая дата начала</label>
        <input id="desired_start_date" name="desired_start_date" type="date" class="form-control" required
               min="<?= $escape($today->format('Y-m-d')) ?>" value="<?= $escape($old['desired_start_date'] ?? '') ?>">
    </div>
    <div class="mb-4">
        <label for="payment_method_id" class="form-label">Способ оплаты</label>
        <select id="payment_method_id" name="payment_method_id" class="form-select">
            <option value="">Не требуется</option>
            <?php foreach ($paymentMethods as $method): ?>
                <option value="<?= (int) $method['id'] ?>"
                    <?= ($old['payment_method_id'] ?? '') === (string) $method['id'] ? 'selected' : '' ?>>
                    <?= $escape($method['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Отправить</button>
    <a class="btn btn-outline-secondary" href="/applications">Мои заявки</a>
</form>
<?php require __DIR__ . '/layout-end.php'; ?>
