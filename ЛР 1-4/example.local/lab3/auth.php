<?php
/**
 * Задание 2. Обработчик авторизации
 */

// Проверяем, были ли отправлены данные методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Защита от XSS-атак через htmlentities
    $username = htmlentities($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $password = $_POST['userpass'] ?? ''; // пароль не выводим, только проверяем наличие

    if (!empty($username) && !empty($password)) {
        echo "<h2>Добро пожаловать, $username!</h2>";
        echo "<p>Вы успешно авторизовались.</p>";
    } else {
        echo "<h2>Ошибка</h2>";
        echo "<p>Логин и пароль не могут быть пустыми.</p>";
        echo '<a href="login_form.php">Вернуться к форме</a>';
    }
} else {
    echo "<h2>Ошибка</h2>";
    echo "<p>Доступ только через POST-запрос.</p>";
}
echo '<hr>';
echo '<a href="/">Вернуться на главную</a>';
?>