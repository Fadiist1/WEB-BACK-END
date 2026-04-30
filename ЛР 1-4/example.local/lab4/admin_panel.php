<?php
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админ-панель</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Блок администратора</h1>
    <p>Добро пожаловать в защищенную зону сайта!</p>
    
    <h3>Управление сайтом:</h3>
    <ul>
        <li>Просмотр статистики</li>
        <li>Управление контентом</li>
        <li>Настройки сайта</li>
    </ul>
    
    <p><a href="../index.php">На главную</a> | <a href="logout.php">Выйти</a></p>
</body>
</html>