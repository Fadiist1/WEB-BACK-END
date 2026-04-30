<?php
/**
 * Задание 2. Форма авторизации
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        input { margin: 5px 0; padding: 5px; }
        button { margin-top: 10px; padding: 5px 15px; }
    </style>
</head>
<body>
    <h2>Форма авторизации</h2>
    <form method="POST" action="auth.php">
        <label>Логин:</label><br>
        <input type="text" name="username" required><br>

        <label>Пароль:</label><br>
        <input type="password" name="userpass" required><br>

        <button type="submit">Войти</button>
    </form>
</body>
</html>