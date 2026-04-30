<?php
/**
 * Задание 3. Форма регистрации с валидацией
 */

$errors = []; // массив для ошибок
$formData = ['name' => '', 'email' => '']; // для сохранения введённых данных

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Сохраняем для повторного заполнения
    $formData = ['name' => $name, 'email' => $email];

    // Валидация
    if (empty($name)) {
        $errors[] = "Имя обязательно для заполнения.";
    }

    if (empty($email)) {
        $errors[] = "Email обязателен для заполнения.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введите корректный email адрес.";
    }

    if (empty($password)) {
        $errors[] = "Пароль обязателен для заполнения.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Пароль должен быть не менее 6 символов.";
    }

    if (empty($confirmPassword)) {
        $errors[] = "Подтверждение пароля обязательно.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Пароль и подтверждение не совпадают.";
    }

    // Если ошибок нет — успешная регистрация
    if (empty($errors)) {
        $safeName = htmlspecialchars($name);
        $safeEmail = htmlspecialchars($email);
        echo "<h2>Регистрация успешна!</h2>";
        echo "<p>Имя: $safeName</p>";
        echo "<p>Email: $safeEmail</p>";
        echo '<a href="register.php">Зарегистрировать нового пользователя</a>';
        exit; // останавливаем выполнение, чтобы не показывать форму снова
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .error { color: red; }
        input { margin: 5px 0; padding: 5px; display: block; }
        button { margin-top: 10px; padding: 5px 15px; }
    </style>
</head>
<body>
    <h2>Форма регистрации</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <strong>Ошибки:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Имя:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>

        <label>Пароль (мин. 6 символов):</label>
        <input type="password" name="password" required>

        <label>Подтверждение пароля:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Зарегистрироваться</button>
    </form>
     <a href="/">Вернуться на главную</a>
</body>
</html>