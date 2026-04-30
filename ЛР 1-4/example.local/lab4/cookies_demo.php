<?php


$cookie_name = "username";
$cookie_value = "";
$message = "";

// Если форма отправлена
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['username'])) {
        $username = htmlspecialchars($_POST['username']);
        // Устанавливаем cookie на 30 дней
        setcookie($cookie_name, $username, time() + (86400 * 30), "/");
        $cookie_value = $username;
        $message = "Cookie установлено. Имя сохранено на 30 дней.";
    } else {
        $message = "Введите имя!";
    }
}

// Если нужно удалить cookie
if (isset($_GET['delete_cookie'])) {
    setcookie($cookie_name, "", time() - 3600, "/");
    $cookie_value = "";
    $message = "Cookie удалено.";
}

// Читаем текущее значение cookie
if (isset($_COOKIE[$cookie_name])) {
    $cookie_value = htmlspecialchars($_COOKIE[$cookie_name]);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Демонстрация Cookies</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Работа с Cookies</h1>

    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    <p>Текущее значение cookie <strong><?php echo $cookie_name; ?></strong>:
        <?php echo $cookie_value ?: "(не установлено)"; ?>
    </p>

    <form method="post">
        <label>Ваше имя: <input type="text" name="username"></label>
        <button type="submit">Сохранить в cookie</button>
    </form>

    <p><a href="?delete_cookie=1">Удалить cookie</a></p>
</body>
</html>