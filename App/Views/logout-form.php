<form action="/logout" method="post">
    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
    <button type="submit" class="btn btn-outline-secondary">Выйти</button>
</form>
