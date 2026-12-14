<?php
// Страница «новости»: http://localhost:8090/index.php?id=1
//
// Защита из урока 4: числовой id проверяется is_numeric,
// а запрос выполняется подготовленным (prepare + execute) --
// значение уходит в базу отдельно от текста запроса.

require __DIR__ . '/db.php';

$id = $_GET['id'] ?? '';

if (!is_numeric($id)) {
    http_response_code(404);
    exit('Новость не найдена');
}

$pdo = dbConnect();
$query = 'SELECT id, header, body, author FROM news
    WHERE id = :id';

$stmt = $pdo->prepare($query);
$stmt->execute(['id' => (int) $id]);
$rows = $stmt->fetchAll();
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

<?php if (!$rows): ?>
  <p>Новость не найдена.</p>
<?php else: ?>
  <?php foreach ($rows as $row): ?>
    <h2><?= htmlspecialchars($row['header']) ?></h2>
    <p><?= htmlspecialchars($row['body']) ?></p>
    <p><i>Автор: <?= htmlspecialchars($row['author']) ?></i></p>
  <?php endforeach ?>
<?php endif ?>

  <hr>
  <p><small>Шаблон запроса:
    <code><?= htmlspecialchars($query) ?></code><br>
    Параметры: id = <?= htmlspecialchars((string) $id) ?></small></p>
</body>
</html>
