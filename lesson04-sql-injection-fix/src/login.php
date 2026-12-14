<?php
// Форма входа -- защищённая версия из урока 4:
// логин и пароль уходят в базу как значения подготовленного
// запроса, а не как части текста SQL.

session_start();
require __DIR__ . '/db.php';

$message = '';
$query = null;

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    $pdo = dbConnect();
    $query = 'SELECT id, login, name FROM users
        WHERE login = :login AND password = :password';

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'login' => $login,
        'password' => $password,
    ]);
    $rows = $stmt->fetchAll();

    if (!empty($rows)) {
        // нашли совпадение -- считаем, что человек вошёл
        $_SESSION['user'] = $rows[0];
    } else {
        $message = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Вход</title>
</head>
<body>
  <h1>Вход на сайт</h1>

<?php if (isset($_SESSION['user'])): ?>
  <p>Вы вошли как: <b><?= htmlspecialchars($_SESSION['user']['name']) ?></b>
    (логин: <?= htmlspecialchars($_SESSION['user']['login']) ?>)</p>
  <p><a href="?logout">Выйти</a></p>
<?php else: ?>
  <?php if ($message): ?>
    <p style="color: red"><?= htmlspecialchars($message) ?></p>
  <?php endif ?>
  <form method="post">
    <p>Логин: <input type="text" name="login"></p>
    <p>Пароль: <input type="text" name="password"></p>
    <p><button type="submit">Войти</button></p>
  </form>
<?php endif ?>

  <hr>
  <p><a href="index.php?id=1">К новостям</a></p>

<?php if ($query !== null): ?>
  <p><small>Шаблон запроса:
    <code><?= htmlspecialchars($query) ?></code><br>
    Параметры: login и password переданы отдельно
    от текста запроса</small></p>
<?php endif ?>
</body>
</html>
