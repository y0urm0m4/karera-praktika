<?php
$title = 'Мои заявки';
$wideLayout = true;
require __DIR__ . '/layout-start.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <p class="mb-0"><strong><?= $escape($user['full_name']) ?></strong></p>
    <a class="btn btn-primary" href="/applications/create">Подать заявку</a>
</div>
<?php if (!$applications): ?>
    <p class="text-secondary">У вас пока нет заявок.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th scope="col">Программа</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Оплата</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Дата подачи</th>
                    <th scope="col">Отзыв</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($applications as $application): ?>
                <tr>
                    <td class="text-break"><?= $escape($application['program_name']) ?></td>
                    <td class="text-nowrap"><?= $escape((new DateTimeImmutable($application['desired_start_date']))->format('d.m.Y')) ?></td>
                    <td><?= $escape($application['payment_method'] ?? 'Не требуется') ?></td>
                    <td><?= $escape($application['status']) ?></td>
                    <td class="text-nowrap"><?= $escape((new DateTimeImmutable($application['created_at']))->format('d.m.Y')) ?></td>
                    <td>
                        <?php if ($application['review'] !== null): ?>
                            <span class="text-break"><?= $escape($application['review']) ?></span>
                        <?php elseif ($application['status'] === 'Завершена'): ?>
                            <details>
                                <summary>Оставить отзыв</summary>
                                <form action="/applications/review" method="post" class="mt-2">
                                    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="application_id" value="<?= (int) $application['id'] ?>">
                                    <label class="form-label" for="review-<?= (int) $application['id'] ?>">Текст отзыва</label>
                                    <textarea id="review-<?= (int) $application['id'] ?>" class="form-control mb-2"
                                              name="body" rows="3" maxlength="1000" required></textarea>
                                    <button class="btn btn-primary btn-sm" type="submit">Сохранить</button>
                                </form>
                            </details>
                        <?php else: ?>
                            <span class="text-secondary">После завершения</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<div class="d-flex flex-wrap gap-2 mt-4">
    <?php if ($user['is_admin']): ?>
        <a class="btn btn-outline-secondary" href="/admin">Панель администратора</a>
    <?php endif; ?>
    <?php require __DIR__ . '/logout-form.php'; ?>
</div>
<?php require __DIR__ . '/layout-end.php'; ?>
