<?php
// Гостевая книга с УЯЗВИМЫМ выводом: текст из базы
// печатается в HTML без экранирования -- вёрстка
// ломается, а HTML из сообщения исполняется (урок 6).
//
// При этом SQL-инъекций здесь нет: запись идёт
// подготовленным запросом (урок 4).

require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = trim($_POST['author'] ?? '');
    $text = trim($_POST['text'] ?? '');

    if ($author !== '' && $text !== '') {
        $stmt = dbConnect()->prepare(
            'INSERT INTO messages (author, text)
             VALUES (:author, :text)'
        );
        // сохраняем "как есть" -- в базе лежит сырой текст
        $stmt->execute(['author' => $author, 'text' => $text]);
    }

    header('Location: index.php');
    exit;
}

$rows = dbConnect()
    ->query('SELECT author, text, created_at FROM messages
             ORDER BY id DESC')
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Гостевая книга (уязвимый вывод)</title>
</head>
<body>
  <h1>Гостевая книга</h1>

  <form method="post">
    <p><input name="author" placeholder="Ваше имя"></p>
    <p><textarea name="text" placeholder="Сообщение"></textarea></p>
    <p><button type="submit">Отправить</button></p>
  </form>

  <hr>

<?php foreach ($rows as $row): ?>
  <p><b><?= $row['author'] ?></b> (<?= $row['created_at'] ?>)<br>
    <?= $row['text'] ?></p>
<?php endforeach ?>

  <hr>
  <p><a href="safe.php">Тот же список, но с экранированием</a></p>
</body>
</html>
