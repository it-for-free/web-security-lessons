<?php
// Страница «новости»: http://localhost:8080/index.php?id=1
//
// Значение id из URL подставляется в текст SQL-запроса
// прямой склейкой -- это и есть уязвимость из урока.

require __DIR__ . '/db.php';

$id = $_GET['id'] ?? '';

$pdo = dbConnect();
$query = "SELECT id, header, body, author FROM news WHERE id = "
    . $id;

try {
    $rows = $pdo->query($query)->fetchAll();
} catch (PDOException $e) {
    $rows = [];
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Новости</title>
</head>
<body>
  <h1>Новости сайта</h1>
  <p><a href="login.php">Вход для своих</a></p>

<?php if (!empty($error)): ?>
  <p style="color: red">Ошибка запроса:
    <?= htmlspecialchars($error) ?></p>
<?php elseif (!$rows): ?>
  <p>Новость не найдена.</p>
<?php else: ?>
  <?php foreach ($rows as $row): ?>
    <h2><?= htmlspecialchars($row['header']) ?></h2>
    <p><?= htmlspecialchars($row['body']) ?></p>
    <p><i>Автор: <?= htmlspecialchars($row['author']) ?></i></p>
  <?php endforeach ?>
<?php endif ?>

  <hr>
  <p><small>Выполнен запрос:
    <code><?= htmlspecialchars($query) ?></code></small></p>
</body>
</html>
