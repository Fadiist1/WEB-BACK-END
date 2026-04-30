<?php

session_start();

// Увеличиваем счётчик просмотров
if (!isset($_SESSION['page_views'])) {
    $_SESSION['page_views'] = 1;
} else {
    $_SESSION['page_views']++;
}

// Уничтожение сессии по желанию (например, если передан GET-параметр reset)
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: session_demo.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Демонстрация сессий</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Работа с сессиями</h1>
    <p>Вы посетили эту страницу <strong><?php echo $_SESSION['page_views']; ?></strong> раз(а) за текущую сессию.</p>
    <p><a href="?reset=1">Сбросить сессию</a></p>
    <p><a href="session_demo.php">Обновить страницу</a></p>
</body>
</html>