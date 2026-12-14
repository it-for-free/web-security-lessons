<?php
// ИСПРАВЛЕННАЯ версия: id сессии тоже можно передать ссылкой,
// но при входе он заменяется новым -- подсаженный id
// перестаёт работать (урок 8).

if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}

session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: fixed.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($login === 'admin' && $password === '123') {
        // ЗАЩИТА: меняем id сразу после входа
        session_regenerate_id(true);
        $_SESSION['user'] = 'admin';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Вход (исправленная версия)</title>
</head>
<body>
  <h1>Вход на сайт — исправленная версия</h1>

  <p>Ваш id сессии: <b><?= session_id() ?></b></p>

<?php if (isset($_SESSION['user'])): ?>
  <p>Вы вошли как: <b><?= htmlspecialchars($_SESSION['user']) ?></b></p>
  <p><a href="?logout">Выйти</a></p>
<?php else: ?>
  <form method="post">
    <p>Логин: <input type="text" name="login" value="admin"></p>
    <p>Пароль: <input type="text" name="password" value="123"></p>
    <p><button type="submit">Войти</button></p>
  </form>
<?php endif ?>

  <hr>
  <p><small>Логин/пароль для демо: admin / 123.</small></p>
  <p><a href="index.php">К уязвимой версии</a></p>
</body>
</html>
