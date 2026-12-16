<?php
$title = '403 — доступ запрещён';
require __DIR__ . '/layout-start.php';
?>
<p>У вашей учётной записи нет доступа к этому разделу.</p>
<a class="btn btn-primary" href="<?= $escape(\App\Core\Auth::destination($user)) ?>">В свой раздел</a>
<?php require __DIR__ . '/layout-end.php'; ?>
