<?php
// Демонстрация флага HttpOnly (урок 7).
// Страница ставит две куки: обычную и с HttpOnly,
// а JavaScript пытается прочитать их через document.cookie.

if (isset($_GET['reset'])) {
    setcookie('visible_token', '',
        ['expires' => time() - 3600]);
    setcookie('hidden_token', '',
        ['expires' => time() - 3600, 'httponly' => true]);
    header('Location: index.php');
    exit;
}

// куки появляются в браузере только со следующего запроса,
// поэтому после установки делаем редирект (как в уроке 6)
if (!isset($_COOKIE['visible_token'])) {
    // обычная кука -- JavaScript её видит
    setcookie('visible_token', 'ya-vidim-iz-js');

    // кука с флагом HttpOnly -- JavaScript её НЕ видит
    setcookie('hidden_token', 'ya-skryt-ot-js',
        ['httponly' => true]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Куки и HttpOnly</title>
</head>
<body>
  <h1>Куки и HttpOnly</h1>

  <p>Эта страница поставила две куки:
    <code>visible_token</code> (обычную) и
    <code>hidden_token</code> (с флагом HttpOnly).</p>

  <h2>Что видит JavaScript</h2>

  <pre id="js-view">...</pre>

  <script>
    // document.cookie показывает только куки без HttpOnly
    document.getElementById('js-view').textContent =
      'document.cookie = ' + document.cookie;
  </script>

  <h2>Что видит сервер</h2>

  <pre><?= htmlspecialchars(var_export($_COOKIE, true)) ?></pre>

  <p><small>Откройте DevTools браузера (F12) -&gt;
    Application -&gt; Cookies: там видны ОБЕ куки. HttpOnly
    скрывает куку от скриптов, но не от владельца браузера.</small></p>

  <p><a href="?reset">поставить куки заново</a></p>
</body>
</html>
