<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once __DIR__ . '/../src/functions.php';

$employees = loadEmployees(__DIR__ . '/../data/employees.csv');
$formCases = loadFormCases(__DIR__ . '/../data/form_cases.json');
$departments = array_unique(array_column($employees, 'department'));
$filter = trim($_GET['department'] ?? '');
if ($filter !== '') {
    $employees = array_filter($employees, fn($employee) => $employee['department'] === $filter);
}

$values = ['name' => '', 'email' => '', 'department' => '', 'experience' => ''];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = validateInput($_POST);
    $errors = $values['errors'];
    unset($values['errors']);
    if (!$errors) {
        $success = 'Данные успешно проверены. Заявка принята.';
    }
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Практическая работа 4</title>
<style>
body{font:16px Arial;max-width:950px;margin:35px auto;padding:0 18px;background:#f5f6fa;color:#222}
section{background:white;padding:20px;margin:18px 0;border-radius:10px}
input,select{padding:9px;margin:5px 0;width:100%;box-sizing:border-box}
button{padding:10px 18px;background:#2459a6;color:white;border:0;border-radius:5px}
table{width:100%;border-collapse:collapse}td,th{padding:9px;border-bottom:1px solid #ddd;text-align:left}
.error{color:#b00020}.ok{color:green}
</style></head><body>
<h1>Список сотрудников и форма заявки</h1>
<p>Учебное приложение PHP. Дата: <?= date('d.m.Y') ?></p>
<section><h2>Добавить заявку сотрудника</h2>
<?php if ($success): ?><p class="ok"><?= e($success) ?></p><?php endif; ?>
<?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
<form method="post">
<label>Имя<input name="name" value="<?= e($values['name']) ?>"></label>
<label>Email<input name="email" value="<?= e($values['email']) ?>"></label>
<label>Отдел<input name="department" value="<?= e($values['department']) ?>"></label>
<label>Стаж (лет)<input type="number" name="experience" value="<?= e($values['experience']) ?>"></label>
<button type="submit">Отправить</button>
</form></section>
<section><h2>Сотрудники</h2>
<form method="get"><label>Фильтр по отделу<select name="department">
<option value="">Все отделы</option>
<?php foreach ($departments as $department): ?>
<option value="<?= e($department) ?>" <?= $filter===$department?'selected':'' ?>><?= e($department) ?></option>
<?php endforeach; ?></select></label><button>Показать</button></form>
<table><tr><th>ID</th><th>Имя</th><th>Отдел</th><th>Стаж</th><th>Email</th></tr>
<?php foreach ($employees as $employee): ?><tr>
<td><?= e($employee['id']) ?></td><td><?= e($employee['name']) ?></td>
<td><?= e($employee['department']) ?></td><td><?= e($employee['experience']) ?></td><td><?= e($employee['email']) ?></td>
</tr><?php endforeach; ?></table></section>
<section><h2>Контрольные случаи из form_cases.json</h2>
<ul><?php foreach ($formCases as $case): ?>
<li><?= e($case['case']) ?> — <?= $case['valid'] ? 'корректные данные' : 'ожидается ошибка' ?></li>
<?php endforeach; ?></ul></section>
</body></html>