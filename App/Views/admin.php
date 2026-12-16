<?php
$title = 'Панель администратора';
$wideLayout = true;
require __DIR__ . '/layout-start.php';
?>
<p class="mb-4"><strong><?= $escape($user['full_name']) ?></strong> · Администратор</p>
<h2 class="h5 mb-3">Все заявки</h2>

<?php if (!$applications): ?>
    <p class="text-secondary">Заявок пока нет.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th scope="col">Заявитель</th>
                    <th scope="col">Программа</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Оплата</th>
                    <th scope="col">Дата подачи</th>
                    <th scope="col">Статус</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($applications as $application): ?>
                <?php $id = (int) $application['id']; ?>
                <tr>
                    <td class="text-break">
                        <strong><?= $escape($application['full_name']) ?></strong><br>
                        <small class="text-secondary"><?= $escape($application['login']) ?></small><br>
                        <small><?= $escape($application['phone']) ?><br><?= $escape($application['email']) ?></small>
                    </td>
                    <td class="text-break"><?= $escape($application['program_name']) ?></td>
                    <td class="text-nowrap"><?= $escape((new DateTimeImmutable($application['desired_start_date']))->format('d.m.Y')) ?></td>
                    <td><?= $escape($application['payment_method'] ?? 'Не требуется') ?></td>
                    <td class="text-nowrap"><?= $escape((new DateTimeImmutable($application['created_at']))->format('d.m.Y')) ?></td>
                    <td>
                        <strong><?= $escape($application['status']) ?></strong>
                        <?php if ($application['review_id'] !== null): ?>
                            <div class="small text-secondary mt-1">Отзыв оставлен</div>
                        <?php else: ?>
                            <form action="/admin/applications/status" method="post" class="mt-2">
                                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="application_id" value="<?= $id ?>">
                                <label class="visually-hidden" for="status-<?= $id ?>">Новый статус</label>
                                <select id="status-<?= $id ?>" name="status_id" class="form-select form-select-sm mb-2" style="min-width: 11.75rem" required>
                                    <option value="" disabled <?= $application['status'] === 'Новая' ? 'selected' : '' ?>>Выберите статус</option>
                                    <?php foreach ($statuses as $status): ?>
                                        <option value="<?= (int) $status['id'] ?>"
                                            <?= (int) $status['id'] === (int) $application['status_id'] ? 'selected' : '' ?>>
                                            <?= $escape($status['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm" type="submit">Сохранить</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 mt-4">
    <a class="btn btn-outline-secondary" href="/applications">Мои заявки</a>
    <?php require __DIR__ . '/logout-form.php'; ?>
</div>
<?php require __DIR__ . '/layout-end.php'; ?>
