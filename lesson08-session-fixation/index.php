<?php
// УЯЗВИМАЯ версия: приложение принимает id сессии из ссылки
// и НЕ меняет его при входе -- демонстрация фиксации сессии
// (урок 8). Сравните с fixed.php.

// "разрешаем" id сессии из URL (так делали старые приложения)
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}

session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    // фейковая проверка пароля: admin / 123
    if ($login === 'admin' && $password === '123') {
        $_SESSION['user'] = 'admin';

        // УЯЗВИМОСТЬ: id сессии не меняется -- если его
        // подсадили через ссылку, "зафиксированная" сессия
        // становится залогиненной
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Вход (уязвимая версия)</title>
</head>
<body>
  <h1>Вход на сайт</h1>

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
  <p><a href="fixed.php">Исправленная версия (с ротацией id)</a></p>
</body>
</html>
