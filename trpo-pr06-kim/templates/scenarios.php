<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Сценарии сессии</title></head>
<body style="font:16px Arial;max-width:800px;margin:35px auto"><h1>Проверка сессии</h1>
<p>Текущее имя: <?= e($name) ?></p><h2>Сценарии из dataset</h2><ul>
<?php foreach ($scenarios as $scenario): ?>
<li><?= e($scenario['scenario']) ?> — ожидаемый результат: <?= e($scenario['expected']) ?></li>
<?php endforeach; ?></ul><a href="index.php">Назад к заметкам</a></body></html>