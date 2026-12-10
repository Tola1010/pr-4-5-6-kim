<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Учебные заметки</title>
<style>body{font:16px Arial;max-width:850px;margin:35px auto;background:#f5f6fa;padding:0 18px}
section{background:white;padding:20px;margin:15px 0;border-radius:10px}input,select,button{padding:9px;margin:4px}</style>
</head><body><h1>Практическая работа 6 — заметки</h1>
<section><b>Пользователь: <?= e($name) ?></b>
<form method="post"><input type="hidden" name="action" value="set_name">
<select name="name"><?php foreach ($users as $user): ?><option><?= e($user['name']) ?></option><?php endforeach; ?></select>
<button>Выбрать пользователя</button></form>
<form method="post"><input type="hidden" name="action" value="clear_name"><button>Очистить имя</button></form></section>
<section><h2>Список заметок</h2>
<?php if (!$notesFileOk): ?><p style="color:#b00020">Файл notes.json отсутствует или содержит ошибку. Пока показываем пустой список.</p><?php endif; ?>
<?php if (!$notes): ?><p>Заметок пока нет.</p><?php endif; ?>
<ul><?php foreach ($notes as $note): ?><li><?= e($note['title']) ?> — <?= $note['done']?'готово':'в работе' ?></li><?php endforeach; ?></ul>
<form method="post"><input type="hidden" name="action" value="add">
<input name="title" placeholder="Новая заметка" required><button>Добавить</button></form></section>
<p><a href="index.php?page=scenarios">Сценарии сессии</a></p></body></html>