<?php
session_start();

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header("Location: admin_panel.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST['password'] ?? '';
    
    if ($password === "admin123") {
        $_SESSION['admin_logged'] = true;
        header("Location: admin_panel.php");
        exit;
    } else {
        $error = "Неверный пароль!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вход в админку</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Авторизация администратора</h1>
    
    <?php if($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="post">
        <label>Введите пароль: <input type="password" name="password" required></label>
        <button type="submit">Войти</button>
    </form>
    
    <p><a href="../index.php">На главную</a></p>
</body>
</html>