<?php
// Тот же список сообщений, но текст проходит
// htmlspecialchars() перед выводом -- безопасная
// версия из урока 6.

require __DIR__ . '/db.php';

$rows = dbConnect()
    ->query('SELECT author, text, created_at FROM messages
             ORDER BY id DESC')
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Гостевая книга (безопасный вывод)</title>
</head>
<body>
  <h1>Гостевая книга — безопасный вывод</h1>

<?php foreach ($rows as $row): ?>
  <p><b><?= htmlspecialchars($row['author']) ?></b>
    (<?= htmlspecialchars($row['created_at']) ?>)<br>
    <?= htmlspecialchars($row['text']) ?></p>
<?php endforeach ?>

  <hr>
  <p><a href="index.php">К уязвимой версии</a></p>
  <p><small>В базе хранится исходный текст --
    экранирование выполняется только при выводе.</small></p>
</body>
</html>
